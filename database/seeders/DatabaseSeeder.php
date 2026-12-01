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
                'phone' => '(303) 555-4603',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farlinkdistance.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-4603',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'maildesk@farlinkdistance.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-4603',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Farlink Distance University',
            'company_phone' => '(303) 555-4603',
            'company_email' => 'hello@farlinkdistance.example',
            'whatsapp' => '13035554603',
            'service_area' => 'Denver, Aurora, Boulder, Lakewood & Front Range',
            'tax_rate' => '0.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Distance Module Pack (mailed)', 'sku' => 'FDU-MOD-ML', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 1320, 'stock_qty' => 999],
            ['name' => 'Regional Center Term Pass', 'sku' => 'FDU-CTR', 'category' => 'service', 'unit_cost' => 95, 'unit_price' => 240, 'stock_qty' => 999],
            ['name' => 'Distance Admissions Kit Fee', 'sku' => 'FDU-ADM', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Proctored Exam Session', 'sku' => 'FDU-EXM', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 110, 'stock_qty' => 999],
            ['name' => 'Distance Advising Block (4 sessions)', 'sku' => 'FDU-ADV', 'category' => 'service', 'unit_cost' => 50, 'unit_price' => 380, 'stock_qty' => 999],
            ['name' => 'Workforce Pathway Certificate', 'sku' => 'FDU-WF', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 790, 'stock_qty' => 999],
            ['name' => 'Return Envelope & Scan Bundle', 'sku' => 'FDU-ENV', 'category' => 'supplies', 'unit_cost' => 400, 'unit_price' => 0, 'stock_qty' => 22],
            ['name' => 'Module USB & Reader Pack', 'sku' => 'FDU-USB', 'category' => 'supplies', 'unit_cost' => 90, 'unit_price' => 0, 'stock_qty' => 35],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Riley Chan', 'email' => 'riley.chan@example.com', 'phone' => '(303) 555-4731', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1800 Blake St'],
            ['name' => 'Front Range Mail Co-op', 'email' => 'mail@frmailcoop.example', 'phone' => '(303) 555-4740', 'company' => 'Front Range Mail Co-op', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '800 Havana St'],
            ['name' => 'Samira Holt', 'email' => 'samira.holt@example.com', 'phone' => '(303) 555-4719', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '44 Ridge Trail'],
            ['name' => 'Rocky Mountain Employers Forum', 'email' => 'employers@rmeforum.example', 'phone' => '(303) 555-4708', 'company' => 'Rocky Mountain Employers Forum', 'city' => 'Lakewood', 'state' => 'CO', 'zip' => '80226', 'address' => '90 Corporate Cir'],
            ['name' => 'Colorado Workforce Corridor', 'email' => 'workforce@coworkcorridor.example', 'phone' => '(303) 555-4697', 'company' => 'Colorado Workforce Corridor', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80204', 'address' => '500 Federal Blvd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Admissions kit — Chan', 'service_type' => 'admissions', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 95],
            ['customer' => 1, 'title' => 'Mailed modules — Mail Co-op', 'service_type' => 'undergraduate', 'status' => 'in_progress', 'sq_ft' => 16, 'quoted_amount' => 21120],
            ['customer' => 2, 'title' => 'Regional center term — Holt', 'service_type' => 'graduate', 'status' => 'quoted', 'sq_ft' => 2, 'quoted_amount' => 480],
            ['customer' => 3, 'title' => 'Proctored exam block — Employers Forum', 'service_type' => 'student_services', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 660, 'final_amount' => 660],
            ['customer' => 4, 'title' => 'Workforce pathway — Workforce Corridor', 'service_type' => 'continuing', 'status' => 'invoiced', 'sq_ft' => 22, 'quoted_amount' => 17380, 'final_amount' => 17380],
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
                    'notes' => 'Seeded demo job for Farlink ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (0.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+0.00/100), 2) : 0,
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
            ['title' => 'Distance admissions call — Riley Chan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'admissions',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Proctored exam — Samira Holt'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[3]->id,
                'type' => 'student_services',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Tracked Kits Beat Mystery Mailboxes',
                'excerpt' => 'Learners need shipment visibility before assignments.',
                'cover' => 'https://images.unsplash.com/photo-1577896854776-1c14d1b15f0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "Farlink posts kit tracking on the learner portal the day labels print.",
            ],
            [
                'title' => 'Regional Centers Should Mirror Distance Advising',
                'excerpt' => 'Tutors and advisers must read the same map.',
                'cover' => 'https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=1200&q=80',
                'body' => "ERP center rosters sync pacing notes distance advisers both trust.",
            ],
            [
                'title' => 'Exam Windows Belong on the Credential Timeline',
                'excerpt' => 'Learners deserve one status screen.',
                'cover' => 'https://images.unsplash.com/photo-1517486807200-07955b1abb9f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Proctor results and module holds merge on a single ERP dashboard.",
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
            ['category' => 'issues', 'title' => 'Learner kit lost in transit', 'body' => "1. Confirm tracking scan.
2. Reissue kit SKU.
3. Extend due date.
4. Log mail desk note."],
            ['category' => 'issues', 'title' => 'Proctor accommodation missing on exam row', 'body' => "Update accommodation flag; reschedule window; notify regional center lead."],
            ['category' => 'guides', 'title' => 'First module after admissions kit', 'body' => "1. Confirm kit delivery.
2. Complete module zero.
3. Book regional center.
4. Schedule proctor.
5. Save advising slot."],
            ['category' => 'guides', 'title' => 'From workforce pathway to degree map', 'body' => "Finish pathway certificate.
Apply for degree track.
Transfer ERP profile.
Meet distance adviser."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add learners and modules.
2. Create shipments and exam jobs.
3. Schedule advising calls.
4. Track envelopes and USB packs.
5. Invoice modules.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: modules, centers, exams, invoices.
Staff: mail desk and appointment updates."],
            ['category' => 'issues', 'title' => 'Return envelope bundle below reorder point', 'body' => "Pause assignments; reorder vendor; notify affected learners."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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
    }
}
