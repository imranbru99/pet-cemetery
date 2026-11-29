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
                'phone' => '(860) 555-0173',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@quietgrovepets.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(860) 555-0173',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'grounds@quietgrovepets.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(860) 555-0173',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quietgrove Pet Cemetery',
            'company_phone' => '(860) 555-0173',
            'company_email' => 'hello@quietgrovepets.example',
            'whatsapp' => '18605550173',
            'service_area' => 'Hartford, West Hartford, Glastonbury, New Britain & central Connecticut',
            'tax_rate' => '6.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ground Burial Plot', 'sku' => 'CM-PLT', 'category' => 'service', 'unit_cost' => 200, 'unit_price' => 850, 'stock_qty' => 40],
            ['name' => 'Memorial Garden Niche', 'sku' => 'CM-NCH', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 480, 'stock_qty' => 25],
            ['name' => 'Marker Stone Install', 'sku' => 'CM-MRK', 'category' => 'service', 'unit_cost' => 80, 'unit_price' => 320, 'stock_qty' => 999],
            ['name' => 'Perpetual Care Year', 'sku' => 'CM-CARE', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Ceremony Setup', 'sku' => 'CM-CER', 'category' => 'service', 'unit_cost' => 30, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Pre-Need Reservation Fee', 'sku' => 'CM-PRE', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Plaque Blank', 'sku' => 'SUP-PLQ', 'category' => 'supplies', 'unit_cost' => 15, 'unit_price' => 0, 'stock_qty' => 60],
            ['name' => 'Seasonal Planting Pack', 'sku' => 'SUP-PLT', 'category' => 'supplies', 'unit_cost' => 10, 'unit_price' => 35, 'stock_qty' => 80],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Byrne', 'email' => 'helen@example.com', 'phone' => '(860) 555-3301', 'company' => null, 'city' => 'Hartford', 'state' => 'CT', 'zip' => '06103', 'address' => '100 Asylum St'],
            ['name' => 'Owen Clarke', 'email' => 'owen@westhartfordvet.com', 'phone' => '(860) 555-3310', 'company' => 'West Hartford Vet', 'city' => 'West Hartford', 'state' => 'CT', 'zip' => '06107', 'address' => '900 Farmington Ave'],
            ['name' => 'Iris Nguyen', 'email' => 'ops@glastonburycompanions.com', 'phone' => '(860) 555-3399', 'company' => 'Glastonbury Companions', 'city' => 'Glastonbury', 'state' => 'CT', 'zip' => '06033', 'address' => '50 Hebron Ave'],
            ['name' => 'Paul Reyes', 'email' => 'paul.reyes@example.com', 'phone' => '(860) 555-3188', 'company' => null, 'city' => 'New Britain', 'state' => 'CT', 'zip' => '06051', 'address' => '200 Main St'],
            ['name' => 'Clara Moss', 'email' => 'clara@riverbendfamilies.org', 'phone' => '(860) 555-3177', 'company' => 'Riverbend Families', 'city' => 'Wethersfield', 'state' => 'CT', 'zip' => '06109', 'address' => '30 Silas Deane'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Ground burial — Byrne', 'service_type' => 'burial', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 850],
            ['customer' => 1, 'title' => 'Memorial garden niche — West Hartford Vet', 'service_type' => 'garden', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 480],
            ['customer' => 2, 'title' => 'Marker install — Reyes', 'service_type' => 'marker', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 320],
            ['customer' => 3, 'title' => 'Graveside ceremony — Glastonbury', 'service_type' => 'ceremony', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 95, 'final_amount' => 95],
            ['customer' => 4, 'title' => 'Pre-need plot — Riverbend', 'service_type' => 'preneed', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 925, 'final_amount' => 900],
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
                    'notes' => 'Seeded demo job for Quietgrove ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (6.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+6.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+6.35/100), 2) : 0,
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
            ['title' => 'Grounds visit — Byrne plot'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'visit',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(11, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Marker set — Reyes'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'marker',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Walking the Sections Before You Decide',
                'excerpt' => 'Maps and shade matter on the day you choose a plot.',
                'cover' => 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=1200&q=80',
                'body' => "Quietgrove shows section maps in person so families are not guessing from a brochure.",
            ],
            [
                'title' => 'What Perpetual Care Actually Covers',
                'excerpt' => 'Plain language beats vague promises.',
                'cover' => 'https://images.unsplash.com/photo-1441974231531-c6227db76b6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Our care contracts spell out mowing, plantings, and stone cleaning so expectations stay grounded.",
            ],
            [
                'title' => 'Timing a Graveside Ceremony',
                'excerpt' => 'Short windows keep the grounds peaceful for everyone.',
                'cover' => 'https://images.unsplash.com/photo-1416879595882-3373a0480b5b?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule ceremonies with breathing room so families are not overlapping with another service.",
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
            ['category' => 'issues', 'title' => 'Family wants different section after visit', 'body' => "1. Re-open the map.
2. Check plot availability.
3. Update the reservation.
4. Adjust invoice if needed."],
            ['category' => 'issues', 'title' => 'Marker engraving proof delayed', 'body' => "Confirm spelling with the family, update the job, and reset the install appointment once the stone arrives."],
            ['category' => 'guides', 'title' => 'Preparing for a burial appointment', 'body' => "1. Confirm arrival window.
2. Bring ID and paperwork.
3. Note parking.
4. Share any ceremony wishes early."],
            ['category' => 'guides', 'title' => 'From grounds visit to perpetual care', 'body' => "Visit.
Select plot.
Burial.
Marker.
Care contract.
Ongoing grounds."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add families.
2. Create a burial/plot job.
3. Schedule visits and ceremonies.
4. Track markers and plantings.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: plots, inventory, invoices, scheduling.
Staff: grounds and ceremony records."],
            ['category' => 'troubleshoot', 'title' => 'Plot shows available but map says sold', 'body' => "Reconcile plot inventory with the section map. Close completed reservations still locking stock."],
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
