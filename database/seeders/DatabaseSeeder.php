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
                'phone' => '(612) 555-0181',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@showreadystaging.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0181',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'warehouse@showreadystaging.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0181',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Showready Staging',
            'company_phone' => '(612) 555-0181',
            'company_email' => 'hello@showreadystaging.example',
            'whatsapp' => '16125550181',
            'service_area' => 'Minneapolis, St. Paul, Edina, Wayzata & Twin Cities',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Vacant Staging Install', 'sku' => 'SHW-VAC', 'category' => 'service', 'unit_cost' => 1800, 'unit_price' => 4500, 'stock_qty' => 40],
            ['name' => 'Occupied Refresh Day', 'sku' => 'SHW-OCC', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1600, 'stock_qty' => 70],
            ['name' => 'Photo-Day Styling', 'sku' => 'SHW-PHOTO', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 550, 'stock_qty' => 100],
            ['name' => 'Curb Appeal Package', 'sku' => 'SHW-CURB', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 480, 'stock_qty' => 80],
            ['name' => 'Sofa Rental — Week', 'sku' => 'SHW-SOFA', 'category' => 'rental', 'unit_cost' => 75, 'unit_price' => 185, 'stock_qty' => 60],
            ['name' => 'Accessory Style Kit', 'sku' => 'SHW-ACC', 'category' => 'supplies', 'unit_cost' => 40, 'unit_price' => 110, 'stock_qty' => 150],
            ['name' => 'Destage Truck Run', 'sku' => 'SHW-DEST', 'category' => 'service', 'unit_cost' => 280, 'unit_price' => 720, 'stock_qty' => 90],
            ['name' => 'Damage Deposit Hold', 'sku' => 'SHW-DEP', 'category' => 'service', 'unit_cost' => 150, 'unit_price' => 150, 'stock_qty' => 200],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Brianna Holt', 'email' => 'brianna@lakesarearealty.example', 'phone' => '(612) 555-6601', 'company' => 'Lakes Area Realty', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Hennepin Ave'],
            ['name' => 'Owen Park', 'email' => 'owen@edinabrokerage.example', 'phone' => '(952) 555-6610', 'company' => 'Edina Brokerage Group', 'city' => 'Edina', 'state' => 'MN', 'zip' => '55424', 'address' => '50th & France'],
            ['name' => 'Tara Nguyen', 'email' => 'tara@wayzatalux.example', 'phone' => '(952) 555-6699', 'company' => 'Wayzata Lux Listings', 'city' => 'Wayzata', 'state' => 'MN', 'zip' => '55391', 'address' => '402 E Lake St'],
            ['name' => 'Chris Bell', 'email' => 'chris.bell@example.com', 'phone' => '(651) 555-6688', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '340 Cedar St'],
            ['name' => 'Nina Flores', 'email' => 'nina@uptownopens.example', 'phone' => '(612) 555-6677', 'company' => 'Uptown Opens Co', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55403', 'address' => '1200 Nicollet Mall'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Vacant stage — Lakes Area Realty 3BR', 'service_type' => 'vacant', 'status' => 'scheduled', 'sq_ft' => 2100, 'quoted_amount' => 4200],
            ['customer' => 1, 'title' => 'Occupied refresh — Edina listing', 'service_type' => 'occupied', 'status' => 'in_progress', 'sq_ft' => 2800, 'quoted_amount' => 1600],
            ['customer' => 2, 'title' => 'Photo day — Wayzata Lux', 'service_type' => 'photo', 'status' => 'quoted', 'sq_ft' => 3200, 'quoted_amount' => 550],
            ['customer' => 3, 'title' => 'Curb package — Bell St. Paul', 'service_type' => 'curb', 'status' => 'completed', 'sq_ft' => 1600, 'quoted_amount' => 480, 'final_amount' => 480],
            ['customer' => 4, 'title' => 'Destage — Uptown Opens', 'service_type' => 'destage', 'status' => 'invoiced', 'sq_ft' => 1900, 'quoted_amount' => 720, 'final_amount' => 720],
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
                    'notes' => 'Seeded demo job for Showready ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Walkthrough — Lakes Area Realty'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Install — Edina occupied refresh'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'install',
                'starts_at' => now()->addDays(2)->setTime(8, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Vacant Stages That Survive Photo Day',
                'excerpt' => 'Pull lists beat improvisation.',
                'cover' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Showready maps room plans to warehouse SKUs before the truck leaves.",
            ],
            [
                'title' => 'Occupied Refreshes Owners Can Live With',
                'excerpt' => 'Edit, do not erase.',
                'cover' => 'https://images.unsplash.com/photo-1600047509807-ba8f99d2cd00?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep daily essentials while clearing visual noise for buyers.",
            ],
            [
                'title' => 'Destage Trucks That Restock Clean',
                'excerpt' => 'Returns need condition notes.',
                'cover' => 'https://images.unsplash.com/photo-1600573472550-8090b5e0745e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Destage jobs photograph inventory so the next listing starts honest.",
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
            ['category' => 'issues', 'title' => 'Key piece damaged mid-listing', 'body' => "1. Photo damage.
2. Pull warehouse alternate.
3. Invoice deposit if needed.
4. Update listing file."],
            ['category' => 'issues', 'title' => 'Photo day delayed by clutter', 'body' => "Dispatch refresh add-on, clear surfaces, reschedule photographer, note on job."],
            ['category' => 'guides', 'title' => 'Preparing a home for Showready', 'body' => "1. Confirm listing date.
2. Share floor plan.
3. Note pets/parking.
4. Clear personal photos."],
            ['category' => 'guides', 'title' => 'From walkthrough to destage', 'body' => "Walk.
Pull.
Install.
Photo.
Show.
Under contract.
Destage.
Restock."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add broker clients.
2. Create a staging job.
3. Schedule installs.
4. Track furniture SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: stages, inventory, invoices, scheduling.
Staff: install notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Furniture stock shows zero', 'body' => "Return pieces on destage. Adjust after count. Check open stages holding SKUs."],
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
