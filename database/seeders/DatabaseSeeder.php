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
                'phone' => '(617) 555-0264',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clearversetranslations.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0264',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'projects@clearversetranslations.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0264',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clearverse Translations',
            'company_phone' => '(617) 555-0264',
            'company_email' => 'hello@clearversetranslations.example',
            'whatsapp' => '16175550264',
            'service_area' => 'Boston, Cambridge, Somerville & remote US clients',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Certified Doc Pack', 'sku' => 'TR-CERT', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Localization — Per 1k Words', 'sku' => 'TR-LOC', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 180, 'stock_qty' => 999],
            ['name' => 'Interpreting — Per Hour', 'sku' => 'TR-INT', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'Technical Manual Block', 'sku' => 'TR-TECH', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Marketing Copy Round', 'sku' => 'TR-MKT', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 210, 'stock_qty' => 999],
            ['name' => 'Rush Surcharge', 'sku' => 'TR-RUSH', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 150, 'stock_qty' => 999],
            ['name' => 'Notary Stamp Supplies', 'sku' => 'SUP-NOT', 'category' => 'supplies', 'unit_cost' => 25, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Glossary Print Pack', 'sku' => 'SUP-GLO', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 50],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Elena Vasquez', 'email' => 'elena@example.com', 'phone' => '(617) 555-3701', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
            ['name' => 'David Park', 'email' => 'david@cambridgebio.example', 'phone' => '(617) 555-3710', 'company' => 'Cambridge Bio Labs', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '1 Kendall Square'],
            ['name' => 'Aisha Rahman', 'email' => 'ops@somervillecity.org', 'phone' => '(617) 555-3799', 'company' => 'Somerville City Services', 'city' => 'Somerville', 'state' => 'MA', 'zip' => '02143', 'address' => '93 Highland Ave'],
            ['name' => 'Chris Nolan', 'email' => 'chris.nolan@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02110', 'address' => '100 Federal St'],
            ['name' => 'Mei Chen', 'email' => 'mei@harborfin.example', 'phone' => '(617) 555-3177', 'company' => 'Harbor Fintech', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02210', 'address' => '1 Seaport Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Certified academic pack — Elena Vasquez', 'service_type' => 'certified', 'status' => 'scheduled', 'sq_ft' => 3200, 'quoted_amount' => 120],
            ['customer' => 1, 'title' => 'Localization sprint — Cambridge Bio', 'service_type' => 'localization', 'status' => 'in_progress', 'sq_ft' => 18000, 'quoted_amount' => 3240],
            ['customer' => 2, 'title' => 'Interpreting block — Somerville City', 'service_type' => 'interpreting', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 810],
            ['customer' => 3, 'title' => 'Technical manual — Chris Nolan', 'service_type' => 'technical', 'status' => 'completed', 'sq_ft' => 12000, 'quoted_amount' => 2400, 'final_amount' => 2400],
            ['customer' => 4, 'title' => 'Marketing rush — Harbor Fintech', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 4500, 'quoted_amount' => 960, 'final_amount' => 960],
        ];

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
                    'notes' => 'Seeded demo job for Clearverse ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.25/100), 2) : 0,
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
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Intake — Elena Vasquez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Interpreting — Somerville City'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'interpreting',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Glossaries Before Word Count Sprints',
                'excerpt' => 'Consistency dies without a termbase.',
                'cover' => 'https://images.unsplash.com/photo-1456513080880-7d93aaa172bb?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clearverse locks client terms on the job so Boston localization does not reinvent product names mid-file.",
            ],
            [
                'title' => 'Certified Packets With Custody Notes',
                'excerpt' => 'Who held the stamp matters.',
                'cover' => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?auto=format&fit=crop&w=1200&q=80',
                'body' => "Certification jobs log copies, notary steps, and delivery method.",
            ],
            [
                'title' => 'Rush Work Without Silent Misses',
                'excerpt' => 'Priority needs a clock, not hope.',
                'cover' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rush flags reserve linguists and push ETA updates to the client record.",
            ],
        ];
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

        $articles = [
            ['category' => 'issues', 'title' => 'Source file missing pages', 'body' => "1. Pause the job.
2. Request complete source.
3. Adjust word count and ETA.
4. Note the gap on the delivery log."],
            ['category' => 'issues', 'title' => 'Glossary conflict mid-project', 'body' => "Escalate preferred terms to the client contact, update the termbase, and re-QA affected segments."],
            ['category' => 'guides', 'title' => 'First certified packet with Clearverse', 'body' => "1. Upload sources.
2. Confirm language pair and certification type.
3. Approve quote.
4. Track delivery."],
            ['category' => 'guides', 'title' => 'From website export to localized launch', 'body' => "String export.
Glossary lock.
Translate.
QA.
Import.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create translation jobs.
3. Schedule interpreting.
4. Track notary and glossary supplies.
5. Invoice deliveries.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: jobs, inventory, invoices, scheduling.
Staff: intake and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Word count mismatch on invoice', 'body' => "Re-run count on the final source, update the job quantity, and reissue the invoice line."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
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
