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
                'phone' => '(512) 555-0715',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@presslane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0715',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'press@presslane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0715',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Presslane Studio Print',
            'company_phone' => '(512) 555-0715',
            'company_email' => 'hello@presslane.example',
            'whatsapp' => '15125550715',
            'service_area' => 'Austin, Round Rock, Cedar Park, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Digital Color 1000 Sheets', 'sku' => 'PR-DIG', 'category' => 'service', 'unit_cost' => 0.12, 'unit_price' => 0.28, 'stock_qty' => 999],
            ['name' => 'Offset Make-Ready', 'sku' => 'PR-OFF', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Large Format Banner', 'sku' => 'PR-LF', 'category' => 'product', 'unit_cost' => 4.5, 'unit_price' => 9.8, 'stock_qty' => 80],
            ['name' => 'Packaging Sleeve Run', 'sku' => 'PR-PKG', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 680, 'stock_qty' => 999],
            ['name' => 'Cover Stock Ream', 'sku' => 'SUP-PAP', 'category' => 'supplies', 'unit_cost' => 38, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Ink Set CMYK Credit', 'sku' => 'SUP-INK', 'category' => 'supplies', 'unit_cost' => 95, 'unit_price' => 0, 'stock_qty' => 24],
            ['name' => 'Cutter Slot (hour)', 'sku' => 'EQ-CUT', 'category' => 'equipment', 'unit_cost' => 45, 'unit_price' => 75, 'stock_qty' => 4],
            ['name' => 'Rush Reprint Fee', 'sku' => 'PR-RUSH', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 150, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Ava Sterling', 'email' => 'ava@example.com', 'phone' => '(512) 555-8501', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '500 E 5th St'],
            ['name' => 'Miguel Torres', 'email' => 'miguel@eastsidebrands.example', 'phone' => '(512) 555-8510', 'company' => 'Eastside Brands Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78702', 'address' => '1400 E Cesar Chavez'],
            ['name' => 'Hannah Lee', 'email' => 'ops@roundrockretail.org', 'phone' => '(512) 555-8599', 'company' => 'Round Rock Retail', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '200 E Main'],
            ['name' => 'Sam Okada', 'email' => 'sam.okada@example.com', 'phone' => '(512) 555-8588', 'company' => null, 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '600 N Bell'],
            ['name' => 'Jules Rivera', 'email' => 'jules@sanmarcosfest.example', 'phone' => '(512) 555-8577', 'company' => 'San Marcos Festivals', 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '100 N LBJ'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Digital run — Sterling brochures', 'service_type' => 'digital', 'status' => 'scheduled', 'sq_ft' => 2000, 'quoted_amount' => 560],
            ['customer' => 1, 'title' => 'Offset campaign — Eastside Brands', 'service_type' => 'offset', 'status' => 'in_progress', 'sq_ft' => 10000, 'quoted_amount' => 4200],
            ['customer' => 2, 'title' => 'Packaging — Round Rock Retail', 'service_type' => 'packaging', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Large format — Okada launch', 'service_type' => 'large', 'status' => 'completed', 'sq_ft' => 12, 'quoted_amount' => 117.6, 'final_amount' => 117.6],
            ['customer' => 4, 'title' => 'Rush reprint — San Marcos Fest', 'service_type' => 'rush', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 150, 'final_amount' => 150],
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
                    'notes' => 'Seeded demo job for Presslane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Proof review — Ava Sterling'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'proof',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Press check — Eastside Brands'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'press',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Soft Proofs Prevent Overnight Regret',
                'excerpt' => 'Approve before sheets fly.',
                'cover' => 'https://images.unsplash.com/photo-1562654501-a0ccc0fc3fb1?auto=format&fit=crop&w=1200&q=80',
                'body' => "Presslane locks color with signed soft proofs before make-ready.",
            ],
            [
                'title' => 'Paper Lots Belong on the Job Ticket',
                'excerpt' => 'Stock swaps change color.',
                'cover' => 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?auto=format&fit=crop&w=1200&q=80',
                'body' => "We track cover stock and ink sets so reprints match the first run.",
            ],
            [
                'title' => 'Packaging Needs Dielines, Not Guess Cuts',
                'excerpt' => 'Glue flaps fail without files.',
                'cover' => 'https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packaging tickets keep dielines and finish recipes together.",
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
            ['category' => 'issues', 'title' => 'Color drift between proof and press', 'body' => "1. Hold the run.
2. Re-check densitometer.
3. Compare soft proof.
4. Adjust curves before restart."],
            ['category' => 'issues', 'title' => 'Wrong paper pulled for reprint', 'body' => "Quarantine sheets, match prior ticket lot, and reissue stock before press."],
            ['category' => 'guides', 'title' => 'Prep files for a commercial print quote', 'body' => "1. Export PDF/X.
2. Embed fonts.
3. Share bleed.
4. Note quantity and finish."],
            ['category' => 'guides', 'title' => 'From estimate to bindery delivery', 'body' => "Estimate.
Proof.
Press.
Finish.
Pack.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create press tickets.
3. Schedule press slots.
4. Track paper and ink.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: tickets, inventory, invoices, scheduling.
Staff: press updates and appointment status."],
            ['category' => 'troubleshoot', 'title' => 'Cover stock shows zero mid-run', 'body' => "Check open tickets holding reams. Release unused stock. Reorder under min."],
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
