<?php

use App\Http\Controllers\SpaController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Public pages are the same Vue app shell for every visitor, and the app signs in with API
// tokens, so they skip the session (a database write on every page view), CSRF and cookies.
// This keeps the first response fast.
$statelessPage = [
    \Illuminate\Session\Middleware\StartSession::class,
    \Illuminate\View\Middleware\ShareErrorsFromSession::class,
    \Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
    \App\Http\Middleware\HandleInertiaRequests::class,
];

// Common URL aliases that often appear as 4xx in crawlers.
Route::redirect('/home', '/', 301);
Route::redirect('/index.html', '/', 301);
Route::redirect('/index.php', '/', 301);
Route::redirect('/case-study', '/case-studies', 301);
Route::get('/case-study/{slug}', fn (string $slug) => redirect('/case-studies/' . $slug, 301))->withoutMiddleware($statelessPage);

// Renamed blog posts: 301 old URLs to the new slug (once the post carries the new slug)
Route::get('/blog/{slug}', function (Request $request, string $slug) {
    $new = config('redirects.blog_slugs')[$slug] ?? null;
    if ($new && \App\Models\Blog::published()->where('slug', $new)->exists()) {
        return redirect('/blog/' . $new, 301);
    }

    return app()->call(SpaController::class, ['request' => $request]);
})->withoutMiddleware($statelessPage);

// Serve uploaded files when the public/storage link is missing on the server.
// If the link exists, the web server returns the file directly and this never runs.
Route::get('/storage/{path}', function (string $path) {
    $disk = Storage::disk('public');
    abort_if(preg_match('#(^|/)\.#', $path) || !$disk->fileExists($path), 404);

    return $disk->response($path, null, [
        'Cache-Control' => 'public, max-age=604800',
        'X-Content-Type-Options' => 'nosniff',
    ]);
})->where('path', '.*')->withoutMiddleware('web');

// Search engine files
Route::get('/sitemap.xml', [SpaController::class, 'sitemap']);
Route::get('/indexnow.txt', [SpaController::class, 'indexNowKey']);

// SPA catch-all route - serve Vue app for all non-API routes
Route::get('/{any}', SpaController::class)->where('any', '.*')->withoutMiddleware($statelessPage);

