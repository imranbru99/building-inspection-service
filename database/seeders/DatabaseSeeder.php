<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(206) 555-0143',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@aperturehomeinspect.com'],
            [
                'name' => 'Nora Ellison',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0143',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'field@aperturehomeinspect.com'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0144',
            ]
        )->syncRoles(['staff']);

        $settings = array (
  'company_name' => 'Aperture Home Inspect',
  'company_phone' => '(206) 555-0142',
  'company_email' => 'hello@aperturehomeinspect.com',
  'whatsapp' => '12065550142',
  'service_area' => 'Seattle, Bellevue, Tacoma, Everett & Puget Sound',
  'tax_rate' => '10.35',
);
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = array (
  0 => 
  array (
    'name' => 'Infrared Camera Kit',
    'sku' => 'TOOL-IR-01',
    'category' => 'tools',
    'unit_cost' => 420,
    'unit_price' => 0,
    'stock_qty' => 4,
    'unit' => 'kit',
  ),
  1 => 
  array (
    'name' => 'Sewer Camera Reel',
    'sku' => 'TOOL-SEW-1',
    'category' => 'tools',
    'unit_cost' => 890,
    'unit_price' => 0,
    'stock_qty' => 2,
    'unit' => 'kit',
  ),
  2 => 
  array (
    'name' => 'Moisture Meter Pack',
    'sku' => 'TOOL-MOI-3',
    'category' => 'tools',
    'unit_cost' => 95,
    'unit_price' => 0,
    'stock_qty' => 8,
    'unit' => 'each',
  ),
  3 => 
  array (
    'name' => 'Radon Short-Term Kit',
    'sku' => 'RAD-ST-10',
    'category' => 'supplies',
    'unit_cost' => 12,
    'unit_price' => 45,
    'stock_qty' => 60,
    'unit' => 'kit',
  ),
  4 => 
  array (
    'name' => 'Pre-Purchase Inspection',
    'sku' => 'SVC-PRE-1',
    'category' => 'service',
    'unit_cost' => 80,
    'unit_price' => 525,
    'stock_qty' => 999,
    'unit' => 'job',
  ),
  5 => 
  array (
    'name' => 'Thermal Add-On',
    'sku' => 'SVC-THM-1',
    'category' => 'service',
    'unit_cost' => 20,
    'unit_price' => 175,
    'stock_qty' => 999,
    'unit' => 'job',
  ),
  6 => 
  array (
    'name' => 'Sewer Scope Service',
    'sku' => 'SVC-SEW-1',
    'category' => 'service',
    'unit_cost' => 35,
    'unit_price' => 225,
    'stock_qty' => 999,
    'unit' => 'job',
  ),
  7 => 
  array (
    'name' => 'New Construction Phase',
    'sku' => 'SVC-NC-1',
    'category' => 'service',
    'unit_cost' => 90,
    'unit_price' => 650,
    'stock_qty' => 999,
    'unit' => 'visit',
  ),
);
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['is_active' => true]);
        }

        $customerRows = array (
  0 => 
  array (
    'name' => 'Lena Park',
    'email' => 'lena@soundsidebuyers.com',
    'phone' => '(206) 555-3301',
    'company' => 'Soundside Buyer Agency',
    'city' => 'Seattle',
    'state' => 'WA',
    'zip' => '98101',
    'address' => '1201 2nd Ave',
  ),
  1 => 
  array (
    'name' => 'Greg Anton',
    'email' => 'greg@eastsidecustom.com',
    'phone' => '(425) 555-3310',
    'company' => 'Eastside Custom Homes',
    'city' => 'Bellevue',
    'state' => 'WA',
    'zip' => '98004',
    'address' => '500 108th Ave NE',
  ),
  2 => 
  array (
    'name' => 'Priya Shah',
    'email' => 'priya@tideflatscap.com',
    'phone' => '(253) 555-3399',
    'company' => 'Tideflats Capital',
    'city' => 'Tacoma',
    'state' => 'WA',
    'zip' => '98402',
    'address' => '950 Pacific Ave',
  ),
  3 => 
  array (
    'name' => 'Owen Briggs',
    'email' => 'owen.briggs@example.com',
    'phone' => '(425) 555-3188',
    'company' => NULL,
    'city' => 'Everett',
    'state' => 'WA',
    'zip' => '98201',
    'address' => '2814 Colby Ave',
  ),
  4 => 
  array (
    'name' => 'Hannah Cho',
    'email' => 'hannah@cascadepm.com',
    'phone' => '(206) 555-3177',
    'company' => 'Cascade Property Mgmt',
    'city' => 'Seattle',
    'state' => 'WA',
    'zip' => '98115',
    'address' => '6800 Roosevelt Way NE',
  ),
);
        $customers = collect($customerRows)->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = array (
  0 => 
  array (
    'customer' => 0,
    'title' => 'Capitol Hill pre-purchase inspection',
    'service_type' => 'pre_purchase',
    'status' => 'scheduled',
    'sq_ft' => 2100,
    'quoted_amount' => 545,
  ),
  1 => 
  array (
    'customer' => 1,
    'title' => 'Bellevue pre-drywall phase walk',
    'service_type' => 'new_construction',
    'status' => 'in_progress',
    'sq_ft' => 4200,
    'quoted_amount' => 780,
  ),
  2 => 
  array (
    'customer' => 2,
    'title' => 'Tacoma retail bay PCA',
    'service_type' => 'commercial',
    'status' => 'quoted',
    'sq_ft' => 8500,
    'quoted_amount' => 2400,
  ),
  3 => 
  array (
    'customer' => 3,
    'title' => 'Everett home + sewer scope',
    'service_type' => 'sewer',
    'status' => 'completed',
    'sq_ft' => 1850,
    'quoted_amount' => 720,
    'final_amount' => 695,
  ),
  4 => 
  array (
    'customer' => 4,
    'title' => 'Roosevelt duplex thermal scan',
    'service_type' => 'thermal',
    'status' => 'invoiced',
    'sq_ft' => 3200,
    'quoted_amount' => 410,
    'final_amount' => 425,
  ),
);

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo inspection job for Aperture ERP. sq_ft stores inspected area.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * 0.1035, 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1 + 0.1035), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1 + 0.1035), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'ach',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        $appointments = array (
  0 => 
  array (
    'title' => 'Pre-purchase — Capitol Hill',
    'customer' => 0,
    'project' => 0,
    'type' => 'site_walk',
    'add_days' => 2,
    'start_h' => 9,
    'start_m' => 0,
    'end_h' => 12,
    'end_m' => 0,
    'status' => 'scheduled',
  ),
  1 => 
  array (
    'title' => 'Thermal follow-up — Roosevelt',
    'customer' => 4,
    'project' => 4,
    'type' => 'thermal',
    'add_days' => 5,
    'start_h' => 10,
    'start_m' => 0,
    'end_h' => 12,
    'end_m' => 0,
    'status' => 'confirmed',
  ),
);
        foreach ($appointments as $a) {
            Appointment::query()->updateOrCreate(
                ['title' => $a['title']],
                [
                    'customer_id' => $customers[$a['customer']]->id,
                    'project_id' => $projectModels[$a['project']]->id,
                    'type' => $a['type'],
                    'starts_at' => now()->addDays($a['add_days'])->setTime($a['start_h'], $a['start_m']),
                    'ends_at' => now()->addDays($a['add_days'])->setTime($a['end_h'], $a['end_m']),
                    'status' => $a['status'],
                    'location' => $customers[$a['customer']]->address,
                ]
            );
        }

        $posts = array (
  0 => 
  array (
    'title' => 'Rainy-Season Home Inspections in Seattle',
    'excerpt' => 'Wet weather changes what inspectors can see — and what buyers should prioritize before contingency clocks run out.',
    'cover' => 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?auto=format&fit=crop&w=1400&q=80',
    'body' => 'Seattle winters reveal roof and drainage issues faster than August showings. Aperture schedules exterior walks when weather allows and flags moisture clues for thermal follow-up.

Ask your agent to leave buffer days so re-inspections after repairs still fit the contingency window.',
  ),
  1 => 
  array (
    'title' => 'When a Sewer Scope Pays for Itself',
    'excerpt' => 'Older laterals and root-heavy clay lines are common across the Sound — video beats surprises after closing.',
    'cover' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1400&q=80',
    'body' => 'A camera inspection documents offsets, roots, and cleanout locations. Buyers use the footage in repair negotiations; sellers use it to pre-empt surprises.

Combine sewer scopes with a full home inspection when the house is pre-1970s or has mature trees near the lateral path.',
  ),
  2 => 
  array (
    'title' => 'Pre-Drywall Walks That Protect Custom Builds',
    'excerpt' => 'Catch insulation, nailing, and mechanical conflicts before drywall seals them away.',
    'cover' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&w=1400&q=80',
    'body' => 'Phase inspections are cheapest insurance on Eastside custom homes. Aperture coordinates with builders for access windows and delivers punch lists that trades can clear before the next milestone.',
  ),
);
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = array (
  0 => 
  array (
    'category' => 'issues',
    'title' => 'Report delayed past contingency deadline',
    'body' => '1. Notify the agent immediately with a revised ETA.
2. Prioritize critical safety findings in a same-day summary email.
3. Deliver the full photo report as soon as compiled.
4. Log the delay reason on the job record for QA.',
  ),
  1 => 
  array (
    'category' => 'issues',
    'title' => 'Locked attic or crawl access on arrival',
    'body' => 'Do not force access. Document the limitation with photos. Contact the listing agent for keys or return visit. Note incomplete areas clearly in the report so buyers understand residual risk.',
  ),
  2 => 
  array (
    'category' => 'guides',
    'title' => 'How to prepare a home for inspection day',
    'body' => 'Clear access to attic, crawl, electrical panel, and water heater. Secure pets. Leave utilities on. Share disclosure packets and known repairs with Aperture before arrival.',
  ),
  3 => 
  array (
    'category' => 'guides',
    'title' => 'Inspection timeline from booking to report',
    'body' => 'Day 0: Quote and schedule.
Day 1: On-site inspection (2–4 hours typical).
Within 24–48h: Written photo report.
Optional: Re-inspect after repairs before closing.',
  ),
  4 => 
  array (
    'category' => 'admin',
    'title' => 'Admin ERP quick start',
    'body' => 'Login at /admin with admin@example.com / password.
1. Add customers in CRM.
2. Create a Job/Project with service type and quote.
3. Schedule inspection appointments.
4. Convert completed jobs to invoices and record payments.
5. Use AI Studio for blog drafts and troubleshooting.
6. Update company Settings for phone, WhatsApp, and tax rate.',
  ),
  5 => 
  array (
    'category' => 'admin',
    'title' => 'Roles: Admin, Manager, Staff',
    'body' => 'Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: field-facing records and appointment updates.
Assign roles on the Users resource.',
  ),
  6 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'Thermal camera battery failed on site',
    'body' => 'Swap to a charged spare from the tool kit. Log the failure on the appointment notes. Recharge and test both packs before the next job. Do not invent thermal findings without captured imagery.',
  ),
  7 => 
  array (
    'category' => 'troubleshoot',
    'title' => 'Chatbot giving demo answers only',
    'body' => 'Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache. The public chatbot and AI Studio will prefer live models when keys are present.',
  ),
);
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }

        $this->call(BusinessOpsSeeder::class);
    }
}
