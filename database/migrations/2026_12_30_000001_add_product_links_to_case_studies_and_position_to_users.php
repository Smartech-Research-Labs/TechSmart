<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('case_studies', 'product_id')) {
            Schema::table('case_studies', function (Blueprint $table) {
                $table->foreignId('product_id')->nullable()->after('service_id')->constrained()->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('case_studies', 'product_ids')) {
            Schema::table('case_studies', function (Blueprint $table) {
                $table->json('product_ids')->nullable()->after('product_id');
            });
        }

        if (! Schema::hasColumn('users', 'position')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('position', 150)->nullable()->after('company');
            });
        }
    }

    public function down(): void
    {
        Schema::table('case_studies', function (Blueprint $table) {
            if (Schema::hasColumn('case_studies', 'product_id')) {
                $table->dropConstrainedForeignId('product_id');
            }
            if (Schema::hasColumn('case_studies', 'product_ids')) {
                $table->dropColumn('product_ids');
            }
        });

        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'position')) {
                $table->dropColumn('position');
            }
        });
    }
};
