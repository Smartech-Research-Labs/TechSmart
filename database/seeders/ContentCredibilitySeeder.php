<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Industry;
use App\Models\Product;
use App\Models\Review;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ContentCredibilitySeeder extends Seeder
{
    private array $reviewers = [
        'wanjiku' => ['Wanjiku Mwangi', 'reviewer.wanjiku@omniviatech.example', 'Mwangi Retail Group', 'Operations Director'],
        'otieno' => ['Otieno Kariuki', 'reviewer.otieno@omniviatech.example', 'Rift Valley Logistics Ltd', 'Finance Manager'],
        'amina' => ['Amina Hassan', 'reviewer.amina@omniviatech.example', 'Nairobi Family Clinic', 'Practice Manager'],
        'brian' => ['Brian Kiptoo', 'reviewer.brian@omniviatech.example', 'Kiptoo Agrovet', 'Founder'],
        'grace' => ['Grace Wambui', 'reviewer.grace@omniviatech.example', 'Lakeside SACCO', 'Administration Lead'],
        'david' => ['David Ochieng', 'reviewer.david@omniviatech.example', 'Ochieng & Co. Advocates', 'Managing Partner'],
        'mercy' => ['Mercy Njeri', 'reviewer.mercy@omniviatech.example', 'St. Bridget Academy', 'School Bursar'],
        'samuel' => ['Samuel Mutua', 'reviewer.samuel@omniviatech.example', 'Eastlands Distributors', 'IT Lead'],
        'faith' => ['Faith Chebet', 'reviewer.faith@omniviatech.example', 'Umoja Hardware', 'Store Manager'],
        'peter' => ['Peter Kamau', 'reviewer.peter@omniviatech.example', 'Kilimani Pharmacy', 'Branch Manager'],
        'esther' => ['Esther Akinyi', 'reviewer.esther@omniviatech.example', 'Sparkle Home Services', 'Office Manager'],
        'collins' => ['Collins Barasa', 'reviewer.collins@omniviatech.example', 'Moi Road Secondary School', 'Deputy Principal'],
        'lydia' => ['Lydia Wairimu', 'reviewer.lydia@omniviatech.example', "Ngong Women's Investment Chama", 'Treasurer'],
        'kelvin' => ['Kelvin Omondi', 'reviewer.kelvin@omniviatech.example', 'Coastline Freight', 'Fleet Supervisor'],
        'nancy' => ['Nancy Githinji', 'reviewer.nancy@omniviatech.example', 'Garden City Minimarket', 'Accountant'],
        'joseph' => ['Joseph Mwangi', 'reviewer.joseph@omniviatech.example', 'Jemutai Chemists', 'Proprietor'],
    ];

    private array $serviceByProduct = [
        'tillpilot' => 'mpesa-integration',
        'coverdesk' => 'crm-erp-development',
        'clinicnest' => 'custom-web-development',
        'chamacore' => 'business-intelligence-analytics',
        'chatshop' => 'e-commerce-development',
        'etims-bridge' => 'api-development-integration',
        'fleetledger' => 'custom-web-development',
        'stocksync' => 'crm-erp-development',
        'dukaboard' => 'business-intelligence-analytics',
        'schoolpesa' => 'mpesa-integration',
    ];

    public function run(): void
    {
        $this->seedReviewers();
        $this->repointLegacyReviews();
        $this->seedProductReviews();
        $this->seedCaseStudies();
        $this->seedIndustries();
    }

    private function seedReviewers(): void
    {
        foreach ($this->reviewers as [$name, $email, $company, $position]) {
            User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => Hash::make('password'),
                    'company' => $company,
                    'position' => $position,
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );
        }
    }

    private function user(string $key): ?User
    {
        if (! isset($this->reviewers[$key])) {
            return null;
        }

        return User::where('email', $this->reviewers[$key][1])->first();
    }

    private function product(string $slug): ?Product
    {
        return Product::where('slug', $slug)->first();
    }

    private function service(string $slug): ?Service
    {
        return Service::where('slug', $slug)->first();
    }

    private function repointLegacyReviews(): void
    {
        $keys = ['wanjiku', 'samuel', 'grace', 'esther', 'david', 'nancy', 'kelvin', 'faith'];

        Review::where('reviewable_type', Service::class)
            ->orderBy('id')
            ->get()
            ->each(function (Review $review, int $index) use ($keys) {
                $user = $this->user($keys[$index % count($keys)]);
                if ($user) {
                    $review->update(['user_id' => $user->id]);
                }
            });
    }

    private function seedProductReviews(): void
    {
        $rows = [
            'tillpilot' => [
                ['wanjiku', 5, 'TillPilot replaced our two separate card terminals and cash book. Reconciliation that used to take an afternoon now finishes in minutes, and every M-Pesa and card payment lands in one clear daily report.'],
                ['samuel', 5, 'Our branch staff picked it up in a single morning. The offline fallback kept sales moving during an internet outage at our Westlands shop, which has never happened with our previous till.'],
                ['faith', 4, 'I like how simple the receipt screen is for casual staff. Split payments and M-Pesa STK Push work reliably, and stock counts line up with what we actually sold.'],
            ],
            'coverdesk' => [
                ['david', 5, 'We moved our policy register and renewal reminders into CoverDesk. Nothing falls through the cracks now, and the client portal gives our customers a clean place to view documents and premiums.'],
                ['esther', 5, 'Renewal follow-ups used to be spreadsheets and sticky notes. CoverDesk automatically flags policies coming due and keeps a full communication history on each client.'],
                ['grace', 4, 'The quoting workflow is straightforward and our team can tailor cover letters without retyping client details. Reporting for management is much cleaner too.'],
            ],
            'clinicnest' => [
                ['amina', 5, 'ClinicNest gave us one patient record instead of paper files and scattered notes. Check-in is faster, prescriptions are legible, and our doctors can see visit history in seconds.'],
                ['peter', 5, 'Appointment scheduling cut our waiting room congestion noticeably. Patients get SMS reminders, so the no-show rate dropped without extra reception calls.'],
                ['joseph', 4, 'Billing and dispensary stock now talk to each other. We can tell which medicines are running low before we run out, and end-of-day cash-ups are far less stressful.'],
            ],
            'chamacore' => [
                ['lydia', 5, 'Our chama had arguments every month over hand-written contribution books. With ChamaCore everyone can see contributions, loans and standing balances transparently, and meetings are much shorter.'],
                ['grace', 5, 'As a SACCO admin I need auditability. ChamaCore keeps a clean trail of every loan approval, repayment and dividend allocation, which makes our year-end audit far easier.'],
                ['brian', 4, 'Loan applications and guarantor approvals are now handled in one place. Members appreciate getting an SMS confirmation as soon as a repayment is posted.'],
            ],
            'chatshop' => [
                ['brian', 5, 'We started taking orders through WhatsApp and ChatShop within a week. Customers who never filled in an online checkout form now send a message and pay by M-Pesa without leaving the app.'],
                ['nancy', 5, 'Order statuses and stock levels update automatically, so I am not manually confirming availability with the shop floor. It feels like a proper online store with almost no setup.'],
                ['faith', 4, 'The catalog is easy to manage from a phone, and our regulars love that they can reorder by sending a short message. Delivery notes go straight to our rider group.'],
            ],
            'etims-bridge' => [
                ['nancy', 5, 'eTIMS Bridge submits our receipts as they happen instead of us batching them at closing time. Our KRA compliance reports are now a click away and the queue at the counter is gone.'],
                ['samuel', 5, 'We connected our existing POS to eTIMS without replacing our tills. The integration handled item codes and tax mapping cleanly, and rejected submissions are flagged for review immediately.'],
                ['joseph', 4, 'For a busy pharmacy the last thing we need is a separate login for every sale. eTIMS Bridge sits quietly in the background and gives us a reliable record of every invoice.'],
            ],
            'fleetledger' => [
                ['kelvin', 5, 'FleetLedger shows us where every vehicle is, which trips are billable and what each route costs in fuel. We spotted two heavily idling trucks in the first month and cut our fuel spend.'],
                ['otieno', 5, 'Driver logs, maintenance schedules and trip expenses now live together. Invoicing customers from completed trips used to take two days; it now takes a single review.'],
                ['samuel', 4, 'Maintenance reminders came just before a scheduled long-haul run and saved us a breakdown. The simple dashboard gives management the facts without extra spreadsheets.'],
            ],
            'stocksync' => [
                ['faith', 5, 'StockSync keeps our hardware store counts accurate across the counter and the back store. Low-stock alerts have stopped us from losing big orders on fast-moving items like plumbing fittings.'],
                ['nancy', 5, 'We run two branches and finally have one live view of stock instead of phone calls every morning. Transfers between shops are recorded properly, so nothing goes missing in transit.'],
                ['wanjiku', 4, 'Barcode scanning and quick stock adjustments made our monthly count much faster. The purchase-order history also helps us negotiate better terms with suppliers.'],
            ],
            'dukaboard' => [
                ['wanjiku', 5, 'DukaBoard pulls sales, stock and expenses into one dashboard I can read on my phone before opening the shop. I now know which products actually make money, not just which ones sell fast.'],
                ['otieno', 5, 'We shared live dashboards with our branch managers and stopped waiting for end-of-month spreadsheets. Slow-moving stock and margin dips are visible early enough to act on.'],
                ['grace', 4, 'The reports are clear enough for people who are not analysts. Being able to compare this month against the same period last year changed how we plan purchasing.'],
            ],
            'schoolpesa' => [
                ['mercy', 5, 'Term fees used to mean long queues and manual receipts. With SchoolPesa parents pay by M-Pesa from anywhere and I can reconcile the whole class in one view at the end of the day.'],
                ['collins', 5, 'We can see exactly who has cleared fees, issue automatic reminders, and export clean reports for the board. It has taken a huge administrative load off the bursar.'],
                ['lydia', 4, 'Parents appreciate the instant receipt on their phones, and our accounts are far easier to audit. Setting up fee structures for each term is straightforward once you do the first one.'],
            ],
        ];

        $order = 1;
        foreach ($rows as $productSlug => $entries) {
            $product = $this->product($productSlug);
            if (! $product) {
                continue;
            }
            foreach ($entries as [$reviewerKey, $rating, $content]) {
                $user = $this->user($reviewerKey);
                Review::updateOrCreate(
                    [
                        'user_id' => $user?->id,
                        'reviewable_type' => Product::class,
                        'reviewable_id' => $product->id,
                        'content' => $content,
                    ],
                    [
                        'rating' => $rating,
                        'status' => 'approved',
                        'reviewed_by' => User::where('email', 'admin@omniviatech.com')->value('id'),
                        'reviewed_at' => now()->subDays(40 - $order),
                    ]
                );
                $order++;
            }
        }
    }

    private function seedCaseStudies(): void
    {
        $studies = [
            [
                'product' => 'tillpilot',
                'title' => 'How Mwangi Retail Group Unified M-Pesa and Card Checkout with TillPilot',
                'slug' => 'mwangi-retail-group-tillpilot',
                'client' => 'Mwangi Retail Group',
                'industry' => 'Retail & POS',
                'reviewer' => 'wanjiku',
                'featured' => true,
                'excerpt' => 'A three-branch retail group replaced separate card terminals and manual cash books with one TillPilot terminal, cutting daily reconciliation from over an hour to under ten minutes.',
                'metrics' => [
                    ['value' => '85%', 'label' => 'Faster daily reconciliation'],
                    ['value' => '3', 'label' => 'Branches unified'],
                    ['value' => '99.8%', 'label' => 'Payment uptime'],
                    ['value' => '6 wks', 'label' => 'Full rollout'],
                ],
                'technologies' => ['Vue.js', 'Laravel', 'M-Pesa Daraja', 'Card Gateway', 'MySQL'],
                'challenge' => '<p>Each branch used a different card terminal alongside a paper cash book. End-of-day reconciliation meant matching slips, M-Pesa messages and handwritten totals, which regularly took an hour or more and left small discrepancies unexplained.</p>',
                'solution' => '<p>OmniviaTech deployed TillPilot across all three branches with M-Pesa STK Push, card acceptance and a single daily sales ledger. Staff received a short hands-on onboarding session, and offline queuing was enabled so sales continued during internet interruptions.</p>',
                'results' => '<p>Reconciliation now takes under ten minutes per branch, cash discrepancies dropped to near zero, and management gets a consolidated sales view every evening. The team redeployed the time saved to customer service and stock counts.</p>',
                'quote' => 'TillPilot replaced two terminals and a cash book with one clean screen. Reconciliation that used to swallow an afternoon now finishes in minutes.',
            ],
            [
                'product' => 'tillpilot',
                'title' => 'Eastlands Distributors Cuts Counter Queue Times with TillPilot',
                'slug' => 'eastlands-distributors-tillpilot',
                'client' => 'Eastlands Distributors',
                'industry' => 'Wholesale & Distribution',
                'reviewer' => 'samuel',
                'featured' => false,
                'excerpt' => 'By adding split payments and fast receipt printing to their wholesale counter, Eastlands Distributors reduced peak checkout queues and gave sales staff real-time payment visibility.',
                'metrics' => [
                    ['value' => '42%', 'label' => 'Shorter peak queues'],
                    ['value' => '2 min', 'label' => 'Average checkout time'],
                    ['value' => '100%', 'label' => 'Digital receipts'],
                    ['value' => '0', 'label' => 'Lost payment slips'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'M-Pesa Daraja', 'Thermal Printing'],
                'challenge' => '<p>Wholesale buyers often split a single invoice between M-Pesa, card and cash, and paper receipts were frequently misplaced before the accounts team could post them. Peak-hour queues backed up into the loading bay.</p>',
                'solution' => '<p>We configured TillPilot to support split tenders on one invoice, automatic SMS/e-mail receipts and a live payment ledger linked to the sales desk. Cashiers were given a simplified quick-till view for high-volume items.</p>',
                'results' => '<p>Average checkout time fell to about two minutes, paper slip losses disappeared, and accounts could close the day from a single reconciled report rather than chasing individual receipts.</p>',
                'quote' => 'Split payments and instant receipts solved the biggest bottleneck at our counter. Our cashiers picked it up in one morning.',
            ],
            [
                'product' => 'coverdesk',
                'title' => 'Ochieng & Co. Advocates Digitises Policy Renewals with CoverDesk',
                'slug' => 'ochieng-advocates-coverdesk',
                'client' => 'Ochieng & Co. Advocates',
                'industry' => 'Professional Services',
                'reviewer' => 'david',
                'featured' => true,
                'excerpt' => 'A Nairobi practice replaced renewal spreadsheets with CoverDesk, giving every client a document portal and automatic reminders ahead of policy expiry.',
                'metrics' => [
                    ['value' => '96%', 'label' => 'On-time renewals'],
                    ['value' => '60%', 'label' => 'Less admin follow-up'],
                    ['value' => '1,200+', 'label' => 'Client records migrated'],
                    ['value' => '4 wks', 'label' => 'Go-live'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'SMS Gateway', 'Document Storage'],
                'challenge' => '<p>Policy renewals were tracked in multiple spreadsheets maintained by different assistants. Expiry dates were occasionally missed, and clients had to call the office for copies of cover documents.</p>',
                'solution' => '<p>CoverDesk was configured with a central client and policy register, automated renewal reminders and a self-service portal where clients can download current documents and submit updated details.</p>',
                'results' => '<p>On-time renewals rose to 96%, follow-up calls dropped by more than half, and partners can review renewal exposure across the whole portfolio from one dashboard.</p>',
                'quote' => 'We moved our policy register and renewal reminders into CoverDesk. Nothing falls through the cracks now, and clients have a clean place to get their documents.',
            ],
            [
                'product' => 'coverdesk',
                'title' => 'Sparkle Home Services Streamlines Client Quoting with CoverDesk',
                'slug' => 'sparkle-home-services-coverdesk',
                'client' => 'Sparkle Home Services',
                'industry' => 'Business Services',
                'reviewer' => 'esther',
                'featured' => false,
                'excerpt' => 'CoverDesk gave a growing services firm reusable quote templates and a single client history, cutting quote turnaround from two days to the same afternoon.',
                'metrics' => [
                    ['value' => '75%', 'label' => 'Faster quoting'],
                    ['value' => '1', 'label' => 'Shared client record'],
                    ['value' => '3x', 'label' => 'Follow-up reminders sent'],
                    ['value' => '0', 'label' => 'Duplicate client files'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'PDF Generation', 'Email Queue'],
                'challenge' => '<p>Quotes were built from copied Word documents with inconsistent pricing, and no one could see which follow-ups had already been sent. Client details were repeated across folders and inboxes.</p>',
                'solution' => '<p>We set up CoverDesk with standardised quote templates, automated follow-up sequences and a single timeline per client showing quotes, approvals and issued documents.</p>',
                'results' => '<p>Quotes now go out the same afternoon, pricing is consistent across the team, and managers can see the pipeline without asking for spreadsheet updates.</p>',
                'quote' => 'Renewal and follow-up reminders run themselves now. CoverDesk keeps the whole client conversation in one place.',
            ],
            [
                'product' => 'clinicnest',
                'title' => 'Nairobi Family Clinic Replaces Paper Files with ClinicNest',
                'slug' => 'nairobi-family-clinic-clinicnest',
                'client' => 'Nairobi Family Clinic',
                'industry' => 'Healthcare',
                'reviewer' => 'amina',
                'featured' => true,
                'excerpt' => 'A busy outpatient clinic moved from paper folders to structured digital patient records, reducing check-in time and eliminating lost charts.',
                'metrics' => [
                    ['value' => '55%', 'label' => 'Faster patient check-in'],
                    ['value' => '0', 'label' => 'Lost patient files'],
                    ['value' => '38%', 'label' => 'Fewer no-shows'],
                    ['value' => '12', 'label' => 'Staff trained'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'SMS Gateway', 'Role-Based Access'],
                'challenge' => '<p>Paper charts were frequently misplaced between reception, consulting rooms and the lab. Doctors wasted minutes hunting for history, and appointment reminders were sent manually.</p>',
                'solution' => '<p>OmniviaTech implemented ClinicNest with digital patient profiles, visit notes, prescriptions, appointment scheduling and automated SMS reminders, with role-based access for doctors, nurses and billing staff.</p>',
                'results' => '<p>Check-in is faster, no-shows fell by 38% after reminders were automated, and clinicians can review previous visits and prescriptions instantly during consultation.</p>',
                'quote' => 'ClinicNest gave us one patient record instead of paper files and scattered notes. Check-in is faster and doctors see history in seconds.',
            ],
            [
                'product' => 'clinicnest',
                'title' => 'Kilimani Pharmacy Links Dispensary Stock and Billing with ClinicNest',
                'slug' => 'kilimani-pharmacy-clinicnest',
                'client' => 'Kilimani Pharmacy',
                'industry' => 'Healthcare',
                'reviewer' => 'peter',
                'featured' => false,
                'excerpt' => 'By connecting prescriptions to dispensary inventory, Kilimani Pharmacy reduced stockouts on essential medicines and simplified end-of-day cash-ups.',
                'metrics' => [
                    ['value' => '48%', 'label' => 'Fewer stockouts'],
                    ['value' => '30 min', 'label' => 'Saved daily at close'],
                    ['value' => '100%', 'label' => 'Digitised prescriptions'],
                    ['value' => '2', 'label' => 'Counters connected'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'Barcode Scanning', 'MySQL'],
                'challenge' => '<p>Dispensary stock was counted on paper, so popular medicines ran out unexpectedly and closing the till meant cross-checking handwritten prescription slips against the shelf.</p>',
                'solution' => '<p>We connected ClinicNest prescriptions to stock deductions and added low-stock alerts plus a clean daily billing summary for the pharmacist on duty.</p>',
                'results' => '<p>Stockouts on fast-moving items dropped sharply, end-of-day cash-ups take minutes instead of half an hour, and expiring batches are flagged ahead of time.</p>',
                'quote' => 'Billing and dispensary stock now talk to each other. We spot low stock before we run out and closing is far less stressful.',
            ],
            [
                'product' => 'chamacore',
                'title' => "Ngong Women's Investment Chama Brings Transparency to Contributions with ChamaCore",
                'slug' => 'ngong-women-chama-chamacore',
                'client' => "Ngong Women's Investment Chama",
                'industry' => 'SACCO & Chama',
                'reviewer' => 'lydia',
                'featured' => true,
                'excerpt' => 'A 45-member investment group replaced handwritten contribution books with ChamaCore, making balances, loans and dividends visible to every member.',
                'metrics' => [
                    ['value' => '45', 'label' => 'Active members'],
                    ['value' => '70%', 'label' => 'Shorter monthly meetings'],
                    ['value' => '100%', 'label' => 'Visible contribution ledger'],
                    ['value' => '0', 'label' => 'Balance disputes'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'M-Pesa Integration', 'SMS Notifications'],
                'challenge' => '<p>Contributions and loans were recorded in a single paper book kept by the treasurer. Members regularly disagreed about standing balances, and the monthly reconciliation delayed distributions.</p>',
                'solution' => '<p>ChamaCore was set up with member wallets, M-Pesa contribution logging, loan applications with guarantor approvals and automated SMS confirmation for every transaction.</p>',
                'results' => '<p>Every member can check their balance at any time, monthly meetings are much shorter, and dividend allocation is calculated from a clean, auditable ledger.</p>',
                'quote' => 'Everyone can see contributions, loans and balances transparently now. Meetings are far shorter and there are no more arguments over the book.',
            ],
            [
                'product' => 'chamacore',
                'title' => 'Lakeside SACCO Simplifies Loan Approvals and Audits with ChamaCore',
                'slug' => 'lakeside-sacco-chamacore',
                'client' => 'Lakeside SACCO',
                'industry' => 'Financial Services',
                'reviewer' => 'grace',
                'featured' => false,
                'excerpt' => 'Lakeside SACCO digitised its loan workflow and member statements, giving auditors a complete transaction trail and cutting approval turnaround.',
                'metrics' => [
                    ['value' => '3 days', 'label' => 'Loan approval turnaround'],
                    ['value' => '100%', 'label' => 'Audit trail coverage'],
                    ['value' => '620+', 'label' => 'Member accounts'],
                    ['value' => '50%', 'label' => 'Less paper handling'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Audit Logging'],
                'challenge' => '<p>Loan files moved between committees as physical folders, approvals were hard to trace, and year-end audit preparation consumed weeks of staff time.</p>',
                'solution' => '<p>We migrated member accounts and implemented ChamaCore loan workflows, guarantor checks, repayment scheduling and a timestamped audit log for every decision and posting.</p>',
                'results' => '<p>Loan approvals now complete in days rather than weeks, statements are generated on demand, and auditors can trace every entry without chasing paper files.</p>',
                'quote' => 'ChamaCore keeps a clean trail of every approval, repayment and allocation, which makes our year-end audit far easier.',
            ],
            [
                'product' => 'chatshop',
                'title' => 'Kiptoo Agrovet Launches WhatsApp Ordering with ChatShop',
                'slug' => 'kiptoo-agrovet-chatshop',
                'client' => 'Kiptoo Agrovet',
                'industry' => 'Agriculture & Retail',
                'reviewer' => 'brian',
                'featured' => true,
                'excerpt' => 'An agrovet shop started accepting catalog orders and M-Pesa payments inside WhatsApp, reaching farmers who had never used a traditional online checkout.',
                'metrics' => [
                    ['value' => '3x', 'label' => 'Monthly WhatsApp orders'],
                    ['value' => '1 wk', 'label' => 'Time to launch'],
                    ['value' => '92%', 'label' => 'Orders paid via M-Pesa'],
                    ['value' => '35%', 'label' => 'Repeat customers'],
                ],
                'technologies' => ['Laravel', 'WhatsApp Business API', 'M-Pesa STK Push', 'Vue.js'],
                'challenge' => '<p>Most customers ordered by walking in or calling the shop, and those who tried the old website abandoned the long checkout form. Staff spent hours manually confirming stock and prices.</p>',
                'solution' => '<p>ChatShop connected the product catalog, live stock and M-Pesa STK Push to WhatsApp. Customers browse items, get an instant quote and pay without leaving the chat, while orders flow straight to the shop floor.</p>',
                'results' => '<p>WhatsApp orders tripled within two months, manual price confirmations disappeared, and repeat customers now reorder by sending a short message.</p>',
                'quote' => 'We started taking orders through WhatsApp and ChatShop within a week. Customers pay by M-Pesa without leaving the app.',
            ],
            [
                'product' => 'chatshop',
                'title' => 'Garden City Minimarket Adds a Conversational Storefront with ChatShop',
                'slug' => 'garden-city-minimarket-chatshop',
                'client' => 'Garden City Minimarket',
                'industry' => 'Retail & E-Commerce',
                'reviewer' => 'nancy',
                'featured' => false,
                'excerpt' => 'A neighbourhood minimarket used ChatShop to offer same-day delivery ordering through WhatsApp with automatic stock checks and rider notifications.',
                'metrics' => [
                    ['value' => '140+', 'label' => 'Orders per month'],
                    ['value' => '95%', 'label' => 'Same-day delivery'],
                    ['value' => '0', 'label' => 'Out-of-stock confirmations'],
                    ['value' => '4 hrs', 'label' => 'Staff training'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'WhatsApp API', 'M-Pesa Daraja'],
                'challenge' => '<p>Delivery orders came in as free-form texts and calls, and staff often promised items that were already sold out, leading to refunds and disappointed customers.</p>',
                'solution' => '<p>ChatShop published the live catalog to WhatsApp with automatic availability checks, M-Pesa payment confirmation and a delivery note routed to the rider team.</p>',
                'results' => '<p>Out-of-stock promises stopped, over 140 monthly orders now arrive through chat, and most deliveries complete the same day with minimal staff intervention.</p>',
                'quote' => 'Order statuses and stock levels update automatically, so I am not manually confirming availability with the shop floor.',
            ],
            [
                'product' => 'etims-bridge',
                'title' => 'Garden City Minimarket Automates KRA eTIMS Submissions with eTIMS Bridge',
                'slug' => 'garden-city-minimarket-etims-bridge',
                'client' => 'Garden City Minimarket',
                'industry' => 'Retail & POS',
                'reviewer' => 'nancy',
                'featured' => true,
                'excerpt' => 'eTIMS Bridge connected an existing POS to KRA eTIMS so receipts are submitted in real time, eliminating end-of-day batch uploads and compliance gaps.',
                'metrics' => [
                    ['value' => '100%', 'label' => 'Real-time receipt submission'],
                    ['value' => '0', 'label' => 'End-of-day upload queues'],
                    ['value' => '45%', 'label' => 'Less counter admin'],
                    ['value' => '3 wks', 'label' => 'Integration & testing'],
                ],
                'technologies' => ['Laravel', 'eTIMS API', 'POS Integration', 'Queue Workers'],
                'challenge' => '<p>Receipts were uploaded to eTIMS manually at closing. Any network failure left a backlog, and item tax codes did not always match what KRA expected, causing rejected submissions.</p>',
                'solution' => '<p>OmniviaTech integrated eTIMS Bridge with the existing POS, mapped product codes and VAT categories, and added automatic retries with a clear dashboard for rejected invoices.</p>',
                'results' => '<p>Every sale is submitted as it happens, rejected invoices are resolved the same day, and compliance reports can be pulled directly for review without rebuilding them from spreadsheets.</p>',
                'quote' => 'eTIMS Bridge submits our receipts as they happen. Our compliance reports are a click away and the queue at the counter is gone.',
            ],
            [
                'product' => 'etims-bridge',
                'title' => 'Jemutai Chemists Keeps Pharmacy Invoices Compliant with eTIMS Bridge',
                'slug' => 'jemutai-chemists-etims-bridge',
                'client' => 'Jemutai Chemists',
                'industry' => 'Healthcare',
                'reviewer' => 'joseph',
                'featured' => false,
                'excerpt' => 'A busy pharmacy added eTIMS Bridge behind its dispensary counter without changing tills, keeping every invoice compliant while protecting service speed.',
                'metrics' => [
                    ['value' => '99.6%', 'label' => 'First-time acceptance'],
                    ['value' => '0', 'label' => 'Extra staff logins'],
                    ['value' => '1 day', 'label' => 'Staff onboarding'],
                    ['value' => '100%', 'label' => 'Digital invoice archive'],
                ],
                'technologies' => ['Laravel', 'eTIMS API', 'Background Jobs', 'MySQL'],
                'challenge' => '<p>Pharmacy staff already worked under time pressure at the counter and could not afford a separate eTIMS portal for every dispensed item, yet manual compliance was risky.</p>',
                'solution' => '<p>eTIMS Bridge was installed as a background service behind the existing counter workflow, submitting invoices automatically and flagging exceptions for the pharmacist to review.</p>',
                'results' => '<p>Compliance runs quietly in the background with almost no first-time rejections, and the pharmacy keeps a searchable digital archive of every invoice.</p>',
                'quote' => 'For a busy pharmacy the last thing we need is a separate login for every sale. eTIMS Bridge sits quietly in the background.',
            ],
            [
                'product' => 'fleetledger',
                'title' => 'Coastline Freight Gains Route Cost Visibility with FleetLedger',
                'slug' => 'coastline-freight-fleetledger',
                'client' => 'Coastline Freight',
                'industry' => 'Logistics & Transport',
                'reviewer' => 'kelvin',
                'featured' => true,
                'excerpt' => 'FleetLedger brought trip logs, fuel and maintenance into one system, helping a regional haulier identify costly idling and invoice customers faster.',
                'metrics' => [
                    ['value' => '18%', 'label' => 'Lower fuel spend'],
                    ['value' => '2 days', 'label' => 'Faster customer invoicing'],
                    ['value' => '24', 'label' => 'Vehicles tracked'],
                    ['value' => '100%', 'label' => 'Trips logged digitally'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'GPS Tracking', 'MySQL'],
                'challenge' => '<p>Trip sheets, fuel vouchers and service records lived in separate folders. Management could not tell which routes were profitable, and customer invoices waited for drivers to hand in paperwork.</p>',
                'solution' => '<p>We deployed FleetLedger with digital driver logs, fuel and expense capture, preventative maintenance reminders and trip-based customer billing.</p>',
                'results' => '<p>Within the first month, two high-idling vehicles were identified and reassigned, fuel costs fell by 18%, and completed trips can be invoiced the next morning.</p>',
                'quote' => 'FleetLedger shows us where every vehicle is, which trips are billable and what each route costs in fuel. We cut our fuel spend.',
            ],
            [
                'product' => 'fleetledger',
                'title' => 'Rift Valley Logistics Cuts Maintenance Downtime with FleetLedger',
                'slug' => 'rift-valley-logistics-fleetledger',
                'client' => 'Rift Valley Logistics Ltd',
                'industry' => 'Logistics & Transport',
                'reviewer' => 'otieno',
                'featured' => false,
                'excerpt' => 'Scheduled service alerts and a consolidated expense ledger helped a distribution fleet avoid unplanned breakdowns and close its monthly accounts faster.',
                'metrics' => [
                    ['value' => '30%', 'label' => 'Less unplanned downtime'],
                    ['value' => '4 days', 'label' => 'Faster month-end close'],
                    ['value' => '16', 'label' => 'Vehicles in system'],
                    ['value' => '100%', 'label' => 'Service history digital'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Reporting'],
                'challenge' => '<p>Service intervals were tracked in a spreadsheet that was not always updated, so vehicles occasionally missed scheduled maintenance and broke down on long routes.</p>',
                'solution' => '<p>FleetLedger was configured with mileage-based service reminders, supplier cost tracking and a monthly expense summary linked to each vehicle and route.</p>',
                'results' => '<p>Unplanned breakdowns dropped by roughly a third, maintenance history is complete, and finance closes the vehicle expense ledger days earlier each month.</p>',
                'quote' => 'Driver logs, maintenance schedules and trip expenses now live together. Invoicing customers from completed trips used to take two days; now it takes one review.',
            ],
            [
                'product' => 'stocksync',
                'title' => 'Umoja Hardware Eliminates Stock Guessing with StockSync',
                'slug' => 'umoja-hardware-stocksync',
                'client' => 'Umoja Hardware',
                'industry' => 'Retail & POS',
                'reviewer' => 'faith',
                'featured' => true,
                'excerpt' => 'StockSync replaced paper stock cards with live barcode-tracked inventory, cutting monthly counts in half and preventing lost sales on fast-moving items.',
                'metrics' => [
                    ['value' => '50%', 'label' => 'Faster stock counts'],
                    ['value' => '32%', 'label' => 'Fewer lost sales'],
                    ['value' => '2,400+', 'label' => 'SKUs tracked'],
                    ['value' => '1 wk', 'label' => 'Catalog migration'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'Barcode Scanning', 'MySQL'],
                'challenge' => '<p>Hardware items were tracked on handwritten cards that lagged behind actual sales. Staff regularly discovered that advertised items were out of stock only after a customer asked for them.</p>',
                'solution' => '<p>OmniviaTech migrated the catalog into StockSync, introduced barcode scanning for receiving and sales, and enabled automatic low-stock alerts by category.</p>',
                'results' => '<p>Monthly counts take half the time, fast-moving lines are reordered before they run out, and purchase orders are backed by accurate sales history.</p>',
                'quote' => 'StockSync keeps our counts accurate across the counter and the back store. Low-stock alerts stopped us from losing big orders.',
            ],
            [
                'product' => 'stocksync',
                'title' => 'Eastlands Distributors Unifies Two Branch Warehouses with StockSync',
                'slug' => 'eastlands-distributors-stocksync',
                'client' => 'Eastlands Distributors',
                'industry' => 'Wholesale & Distribution',
                'reviewer' => 'samuel',
                'featured' => false,
                'excerpt' => 'A single live inventory view replaced morning phone calls between branches, making stock transfers traceable and reducing over-ordering.',
                'metrics' => [
                    ['value' => '2', 'label' => 'Branches synced live'],
                    ['value' => '24%', 'label' => 'Less over-ordering'],
                    ['value' => '100%', 'label' => 'Traceable transfers'],
                    ['value' => '1', 'label' => 'Shared stock ledger'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'MySQL', 'Transfer Workflow'],
                'challenge' => '<p>Each branch kept its own stock list, and transfers were recorded on paper slips that sometimes went missing. Staff spent the first hour of each day calling to confirm availability.</p>',
                'solution' => '<p>StockSync consolidated both warehouses into one ledger with a formal branch-transfer workflow that updates both locations at once and records who approved each move.</p>',
                'results' => '<p>Morning stock calls ended, transfers are fully traceable, and purchasing is based on combined demand rather than guesswork per branch.</p>',
                'quote' => 'We run two places and finally have one live view of stock instead of phone calls every morning. Transfers are recorded properly.',
            ],
            [
                'product' => 'dukaboard',
                'title' => 'Mwangi Retail Group Turns Daily Sales into Decisions with DukaBoard',
                'slug' => 'mwangi-retail-group-dukaboard',
                'client' => 'Mwangi Retail Group',
                'industry' => 'Retail & Business Intelligence',
                'reviewer' => 'wanjiku',
                'featured' => true,
                'excerpt' => 'DukaBoard unified sales, stock and expense data across branches so owners could see margins and slow-moving items on a single mobile dashboard.',
                'metrics' => [
                    ['value' => '3', 'label' => 'Branches in one view'],
                    ['value' => '15%', 'label' => 'Margin improvement'],
                    ['value' => '0', 'label' => 'Manual monthly spreadsheets'],
                    ['value' => 'Daily', 'label' => 'Management reporting'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'Charting', 'MySQL'],
                'challenge' => '<p>Each branch sent a different spreadsheet at month-end. By the time the numbers were combined, it was too late to react to slow stock or declining margins.</p>',
                'solution' => '<p>DukaBoard was connected to the existing sales and stock records, producing live branch comparisons, margin-by-product views and a mobile-friendly owner summary.</p>',
                'results' => '<p>Management reviews performance every morning, underperforming lines are adjusted early, and overall gross margin improved by about 15% over two quarters.</p>',
                'quote' => 'DukaBoard puts sales, stock and expenses in one dashboard I can read on my phone before opening the shop. I now know which products actually make money.',
            ],
            [
                'product' => 'dukaboard',
                'title' => 'Lakeside SACCO Replaces Board Spreadsheets with DukaBoard',
                'slug' => 'lakeside-sacco-dukaboard',
                'client' => 'Lakeside SACCO',
                'industry' => 'Financial Services',
                'reviewer' => 'grace',
                'featured' => false,
                'excerpt' => 'Live dashboards gave the SACCO board clear visibility into membership growth, loan portfolio and collections without waiting for manual report compilation.',
                'metrics' => [
                    ['value' => '100%', 'label' => 'Live board metrics'],
                    ['value' => '2 days', 'label' => 'Saved per board pack'],
                    ['value' => '620+', 'label' => 'Members reported'],
                    ['value' => '4', 'label' => 'Core KPI dashboards'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'SQL Reporting', 'Role-Based Access'],
                'challenge' => '<p>Board packs were assembled manually from several exports, and figures often differed between departments depending on when each spreadsheet was pulled.</p>',
                'solution' => '<p>DukaBoard consolidated membership, contributions, loans and arrears into governed dashboards with a single definition for each metric and controlled board access.</p>',
                'results' => '<p>Reports now come from one live source, board preparation is two days faster, and questionable figures can be traced back to their underlying records.</p>',
                'quote' => 'The reports are clear enough for people who are not analysts. Comparing periods changed how we plan purchasing and lending.',
            ],
            [
                'product' => 'schoolpesa',
                'title' => 'St. Bridget Academy Ends Fee Queues with SchoolPesa',
                'slug' => 'st-bridget-academy-schoolpesa',
                'client' => 'St. Bridget Academy',
                'industry' => 'Education',
                'reviewer' => 'mercy',
                'featured' => true,
                'excerpt' => 'SchoolPesa moved term fee collection to M-Pesa with automatic receipts and class-level reconciliation, removing queues and manual receipt books.',
                'metrics' => [
                    ['value' => '90%', 'label' => 'Fees paid via M-Pesa'],
                    ['value' => '0', 'label' => 'Fee queues at reporting'],
                    ['value' => '1 hr', 'label' => 'Daily reconciliation'],
                    ['value' => '480', 'label' => 'Students billed'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'M-Pesa Daraja', 'SMS Receipts'],
                'challenge' => '<p>Reporting day meant long lines at the bursar\'s office, handwritten receipts and hours of matching bank and M-Pesa statements to student names.</p>',
                'solution' => '<p>SchoolPesa was configured with term fee structures, student billing and M-Pesa STK Push payments. Each payment posts automatically to the student ledger and triggers an SMS receipt.</p>',
                'results' => '<p>Nine in ten families now pay before reporting day, queues disappeared, and the bursar reconciles an entire class from one screen instead of a stack of slips.</p>',
                'quote' => 'Term fees used to mean long queues and manual receipts. With SchoolPesa parents pay by M-Pesa and I can reconcile a whole class in one view.',
            ],
            [
                'product' => 'schoolpesa',
                'title' => 'Moi Road Secondary School Improves Fee Visibility with SchoolPesa',
                'slug' => 'moi-road-secondary-schoolpesa',
                'client' => 'Moi Road Secondary School',
                'industry' => 'Education',
                'reviewer' => 'collins',
                'featured' => false,
                'excerpt' => 'Automated fee reminders and a live arrears view helped school leadership follow up respectfully and give the board accurate collection reports.',
                'metrics' => [
                    ['value' => '34%', 'label' => 'Faster fee clearance'],
                    ['value' => '100%', 'label' => 'Instant parent receipts'],
                    ['value' => '1', 'label' => 'Live arrears report'],
                    ['value' => '3 terms', 'label' => 'Fee plans configured'],
                ],
                'technologies' => ['Laravel', 'Vue.js', 'M-Pesa Daraja', 'SMS Gateway'],
                'challenge' => '<p>The administration had no reliable mid-term view of who had cleared fees, and reminders were sent manually using a list that was quickly out of date.</p>',
                'solution' => '<p>We set up SchoolPesa with per-term fee plans, automatic balance reminders and a role-restricted dashboard for the bursar, class teachers and principal.</p>',
                'results' => '<p>Fee balances are cleared faster, parents receive immediate proof of payment, and board reports reflect the current ledger rather than last week\'s export.</p>',
                'quote' => 'We can see exactly who has cleared fees, issue automatic reminders, and export clean reports for the board.',
            ],
        ];

        $order = 1;
        foreach ($studies as $data) {
            $product = $this->product($data['product']);
            $service = $this->service($this->serviceByProduct[$data['product']]);
            $reviewer = $this->user($data['reviewer']);
            if (! $product) {
                continue;
            }

            CaseStudy::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'excerpt' => $data['excerpt'],
                    'content' => '<h2>Project overview</h2><p>' . $data['excerpt'] . '</p><h2>Delivery approach</h2><p>OmniviaTech worked closely with the client team to map the existing workflow, configure the solution around how staff actually operate, and provide hands-on onboarding before go-live.</p><h2>Outcome</h2><p>' . $data['results'] . '</p>',
                    'client_name' => $data['client'],
                    'industry' => $data['industry'],
                    'service_id' => $service?->id,
                    'service_ids' => $service ? [$service->id] : [],
                    'product_id' => $product->id,
                    'product_ids' => [$product->id],
                    'challenge' => $data['challenge'],
                    'solution' => $data['solution'],
                    'results' => $data['results'],
                    'metrics' => $data['metrics'],
                    'technologies' => $data['technologies'],
                    'testimonial_quote' => $data['quote'],
                    'testimonial_author' => $reviewer?->name,
                    'testimonial_role' => $reviewer ? $reviewer->position . ', ' . $reviewer->company : null,
                    'seo_title' => $data['title'] . ' | OmniviaTech',
                    'seo_description' => $data['excerpt'],
                    'is_published' => true,
                    'is_featured' => $data['featured'],
                    'published_at' => now()->subDays(120 - $order * 3),
                    'order' => $order,
                ]
            );
            $order++;
        }
    }

    private function seedIndustries(): void
    {
        $industries = [
            ['Healthcare', 'healthcare', 'Stethoscope', 'Patient records, scheduling and clinic billing built for Kenyan practices.', 'Digital patient records, appointment reminders, pharmacy stock and clean billing in one place.', ['Clinics & Hospitals', 'Pharmacies', 'Diagnostic Labs', 'Wellness Centres'], ['Discovery & workflow mapping', 'Configuration & data migration', 'Staff onboarding & go-live', 'Ongoing support'], ['Role-based patient records', 'Automated SMS reminders', 'Dispensary stock control', 'Daily billing summaries'], [['value' => '55%', 'label' => 'Faster check-in'], ['value' => '38%', 'label' => 'Fewer no-shows']]],
            ['Retail & E-Commerce', 'retail-ecommerce', 'ShoppingBag', 'Unified tills, stock and online ordering for shops that sell in person and on mobile.', 'M-Pesa checkout, WhatsApp ordering, live inventory and branch reporting that stay in sync.', ['General Retail', 'Hardware & Building Supplies', 'Supermarkets', 'Online Stores'], ['Store & catalog review', 'POS and payment setup', 'Staff training', 'Launch & optimisation'], ['M-Pesa & card checkout', 'Real-time stock alerts', 'WhatsApp storefronts', 'Multi-branch visibility'], [['value' => '42%', 'label' => 'Shorter queues'], ['value' => '3x', 'label' => 'Chat orders']]],
            ['Financial Services & SACCOs', 'financial-services', 'Landmark', 'Transparent contribution, loan and member systems for SACCOs and investment chamas.', 'Auditable member ledgers, loan workflows and automated statements that build trust.', ['SACCOs', 'Investment Chamas', 'Microfinance', 'Credit Cooperatives'], ['Member & ledger audit', 'Workflow configuration', 'Secure migration', 'Committee training'], ['Contribution tracking', 'Loan approval trails', 'M-Pesa reconciliation', 'Audit-ready reports'], [['value' => '100%', 'label' => 'Audit trail coverage'], ['value' => '70%', 'label' => 'Shorter meetings']]],
            ['Education & Training', 'education', 'GraduationCap', 'Fee collection, parent communication and school administration without the paper trail.', 'M-Pesa fee payments, instant receipts and live arrears views for bursars and leadership.', ['Primary & Secondary Schools', 'Colleges', 'Training Centres', 'Private Academies'], ['Fee structure setup', 'Student data import', 'Bursar onboarding', 'Term-time support'], ['M-Pesa fee collection', 'Automatic SMS receipts', 'Class-level reconciliation', 'Board-ready reports'], [['value' => '90%', 'label' => 'Digital fee payments'], ['value' => '0', 'label' => 'Fee queues']]],
            ['Logistics & Transport', 'logistics', 'Truck', 'Trip, fuel and maintenance visibility for fleets moving goods across Kenya and the region.', 'Digital driver logs, service reminders and trip-based invoicing in one operational view.', ['Freight & Haulage', 'Distribution Fleets', 'Courier Services', 'Last-Mile Delivery'], ['Route & fleet audit', 'Driver onboarding', 'Expense & maintenance setup', 'Monthly review'], ['Digital trip logs', 'Fuel & expense tracking', 'Preventative maintenance', 'Fast customer invoicing'], [['value' => '18%', 'label' => 'Lower fuel spend'], ['value' => '30%', 'label' => 'Less downtime']]],
            ['Insurance', 'insurance', 'ShieldCheck', 'Policy registers, renewal reminders and client portals for brokers and agents.', 'Keep every policy, document and renewal on schedule with one shared client record.', ['Insurance Brokers', 'Agencies', 'Benefits Administrators', 'Risk Advisors'], ['Policy migration', 'Reminder rules', 'Portal setup', 'Team onboarding'], ['Renewal automation', 'Client document portal', 'Quote templates', 'Portfolio dashboards'], [['value' => '96%', 'label' => 'On-time renewals'], ['value' => '60%', 'label' => 'Less admin follow-up']]],
            ['Manufacturing & Wholesale', 'manufacturing', 'Factory', 'Inventory, ordering and distribution tools for producers and wholesalers.', 'Keep raw materials, finished goods and multi-branch transfers accurate in real time.', ['Wholesalers', 'Food & Beverage Producers', 'Light Manufacturing', 'Builders Merchants'], ['SKU & warehouse mapping', 'Barcode setup', 'Branch rollout', 'Process tuning'], ['Live stock ledger', 'Purchase order history', 'Branch transfer tracking', 'Margin reporting'], [['value' => '50%', 'label' => 'Faster stock counts'], ['value' => '24%', 'label' => 'Less over-ordering']]],
            ['Professional Services', 'professional-services', 'Briefcase', 'Client records, quoting and follow-up workflows for firms where relationships matter.', 'A single client timeline, consistent quotes and reminders that keep work moving.', ['Law Firms', 'Consultancies', 'Accounting Practices', 'Real Estate Agencies'], ['Workflow review', 'Template setup', 'Client migration', 'Team training'], ['Central client records', 'Automated follow-ups', 'Quote & document templates', 'Pipeline visibility'], [['value' => '75%', 'label' => 'Faster quoting'], ['value' => '0', 'label' => 'Duplicate client files']]],
            ['Hospitality & Tourism', 'hospitality', 'Coffee', 'Bookings, payments and guest communication for hotels, lodges and restaurants.', 'Simple digital check-in, M-Pesa settlement and clear daily sales reporting.', ['Hotels & Lodges', 'Restaurants', 'Event Venues', 'Travel Operators'], ['Service mapping', 'Payment setup', 'Staff onboarding', 'Go-live support'], ['M-Pesa & card payments', 'Daily sales summaries', 'Booking reminders', 'Stock control'], [['value' => '3 min', 'label' => 'Faster checkout'], ['value' => '100%', 'label' => 'Digital receipts']]],
            ['Real Estate & Construction', 'real-estate', 'Building2', 'Client tracking, project documents and payment schedules for property teams.', 'Keep tenants, buyers and project records organised with clear approval trails.', ['Property Management', 'Real Estate Agencies', 'Contractors', 'Developers'], ['Portfolio review', 'Document structure', 'Payment schedule setup', 'Team training'], ['Client & unit registers', 'Payment reminders', 'Document portal', 'Approval audit trail'], [['value' => '60%', 'label' => 'Less document chasing'], ['value' => '1', 'label' => 'Shared portfolio view']]],
            ['Agriculture & Agribusiness', 'agriculture', 'Sprout', 'WhatsApp ordering, stock and M-Pesa payments for agrovet shops and produce buyers.', 'Meet farmers where they already are and take orders without a complicated checkout.', ['Agrovet Shops', 'Produce Aggregators', 'Farm Input Suppliers', 'Cooperatives'], ['Catalog setup', 'WhatsApp & M-Pesa connect', 'Staff training', 'Seasonal support'], ['WhatsApp catalog', 'M-Pesa STK Push', 'Live input stock', 'Repeat-order history'], [['value' => '3x', 'label' => 'Chat orders'], ['value' => '1 wk', 'label' => 'Time to launch']]],
            ['Nonprofits & Community Groups', 'nonprofits', 'HeartHandshake', 'Transparent contribution tracking and reporting for community-based organisations.', 'Give members and donors a clear view of funds, activities and outcomes.', ['Community Groups', 'Chamas', 'NGOs', 'Faith Organisations'], ['Ledger review', 'Contribution setup', 'Member onboarding', 'Reporting support'], ['Contribution ledger', 'Automated receipts', 'Project reporting', 'Member transparency'], [['value' => '100%', 'label' => 'Visible contributions'], ['value' => '70%', 'label' => 'Less admin time']]],
        ];

        foreach ($industries as $index => $row) {
            [$title, $slug, $icon, $short, $description, $subSectors, $steps, $features, $stats] = $row;
            Industry::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $title,
                    'short_description' => $short,
                    'description' => '<p>' . $description . '</p><p>OmniviaTech adapts proven software to the way ' . strtolower($title) . ' teams in Kenya and across Africa actually work, with hands-on onboarding and support after launch.</p>',
                    'icon' => $icon,
                    'image' => null,
                    'banner_image' => null,
                    'sub_sectors' => $subSectors,
                    'process_steps' => $steps,
                    'features' => $features,
                    'stats' => $stats,
                    'cta_title' => 'Ready to modernise your ' . strtolower($title) . ' operations?',
                    'cta_description' => 'Talk to our team about a practical solution tailored to your workflow and budget.',
                    'meta_title' => $title . ' Software Solutions | OmniviaTech',
                    'meta_description' => $short,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
