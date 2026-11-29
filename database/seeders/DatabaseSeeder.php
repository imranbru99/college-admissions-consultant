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
                'phone' => '(617) 555-0191',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northquilladmissions.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(617) 555-0191',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'advisors@northquilladmissions.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(617) 555-0191',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northquill Admissions',
            'company_phone' => '(617) 555-0191',
            'company_email' => 'hello@northquilladmissions.example',
            'whatsapp' => '16175550191',
            'service_area' => 'Boston, Cambridge, Brookline, Newton & Greater Boston',
            'tax_rate' => '6.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Admissions Coaching Hour', 'sku' => 'CA-HOUR', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Essay Clinic Block', 'sku' => 'CA-ESSAY', 'category' => 'service', 'unit_cost' => 110, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Full Application Package', 'sku' => 'CA-PKG', 'category' => 'service', 'unit_cost' => 1200, 'unit_price' => 4800, 'stock_qty' => 999],
            ['name' => 'Brag Sheet Template Pack', 'sku' => 'DOC-BRAG', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 0, 'stock_qty' => 200],
            ['name' => 'Deadline Board Kit', 'sku' => 'SUP-BOARD', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 42, 'stock_qty' => 35],
            ['name' => 'Interview Prep Packet', 'sku' => 'DOC-INT', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 150],
            ['name' => 'Activity Resume Review', 'sku' => 'CA-ACT', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 160, 'stock_qty' => 999],
            ['name' => 'College Visit Journal', 'sku' => 'SUP-VISIT', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 28, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Amelia Hart', 'email' => 'amelia@example.com', 'phone' => '(617) 555-3301', 'company' => null, 'city' => 'Boston', 'state' => 'MA', 'zip' => '02110', 'address' => '100 Federal St'],
            ['name' => 'Daniel Cho', 'email' => 'daniel@cambridgeprep.org', 'phone' => '(617) 555-3310', 'company' => 'Cambridge Prep Families', 'city' => 'Cambridge', 'state' => 'MA', 'zip' => '02139', 'address' => '50 Church St'],
            ['name' => 'Sofia Mendes', 'email' => 'ops@brooklineparents.org', 'phone' => '(617) 555-3399', 'company' => 'Brookline Parents Circle', 'city' => 'Brookline', 'state' => 'MA', 'zip' => '02445', 'address' => '333 Washington St'],
            ['name' => 'Ethan Walsh', 'email' => 'ethan.walsh@example.com', 'phone' => '(617) 555-3188', 'company' => null, 'city' => 'Newton', 'state' => 'MA', 'zip' => '02458', 'address' => '100 Walnut St'],
            ['name' => 'Priya Kapoor', 'email' => 'priya@greaterbostoncollege.org', 'phone' => '(617) 555-3177', 'company' => 'Greater Boston College Access', 'city' => 'Boston', 'state' => 'MA', 'zip' => '02116', 'address' => '200 Boylston St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'List strategy — Hart senior', 'service_type' => 'list', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 880],
            ['customer' => 1, 'title' => 'Essay coaching — Cambridge Prep', 'service_type' => 'essay', 'status' => 'in_progress', 'sq_ft' => 10, 'quoted_amount' => 2200],
            ['customer' => 2, 'title' => 'App PM — Brookline senior', 'service_type' => 'app', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 3600],
            ['customer' => 3, 'title' => 'Interview prep — Walsh', 'service_type' => 'interview', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 660, 'final_amount' => 640],
            ['customer' => 4, 'title' => 'ED readiness — Kapoor case', 'service_type' => 'ed', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 480, 'final_amount' => 480],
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
                    'notes' => 'Seeded demo job for Northquill ERP.',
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
            ['title' => 'Consult — Amelia Hart list'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Essay clinic — Cambridge Prep'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(17, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Building a List Students Can Finish Well',
                'excerpt' => 'Capacity is a strategy input.',
                'cover' => 'https://images.unsplash.com/photo-1523050854058-8df90110c9f1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northquill balances ambition with completion reality so November is not a fire drill.",
            ],
            [
                'title' => 'Essay Coaching Without Ghostwriting',
                'excerpt' => 'Voice belongs to the student.',
                'cover' => 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We coach structure and clarity while students own every sentence.",
            ],
            [
                'title' => 'Application Project Management 101',
                'excerpt' => 'Deadlines need owners.',
                'cover' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1200&q=80',
                'body' => "Supplement trackers and weekly check-ins keep applications from living in panic mode.",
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
            ['category' => 'issues', 'title' => 'Essay drafts stall for two weeks', 'body' => "1. Return to the topic brief.
2. Write a messy 300-word pass.
3. Book an essay clinic block.
4. Schedule the next revision date before leaving."],
            ['category' => 'issues', 'title' => 'List has too many reaches', 'body' => "Reopen list strategy. Rebalance with match and likely options the student can complete thoughtfully."],
            ['category' => 'guides', 'title' => 'Prep for a Northquill admissions consult', 'body' => "1. Bring transcript snapshot.
2. List interests and constraints.
3. Note target timeline (ED/EA/RD).
4. Bring activity rough draft if available."],
            ['category' => 'guides', 'title' => 'From consult to submitted apps', 'body' => "Consult.
List strategy.
Essay cycles.
Application PM.
Interview prep.
Submit and track."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students/families.
2. Create an application package job.
3. Schedule coaching and clinics.
4. Track materials.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: packages, inventory, invoices, scheduling.
Staff: coaching notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Deadline board kit still assigned', 'body' => "Return kits on completed packages. Adjust stock. Close open holds."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
