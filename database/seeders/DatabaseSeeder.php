<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SupermarketManagerRecord;
use App\Models\SupermarketManagerParty;
use App\Models\SupermarketManagerCash;
use App\Models\SupermarketManagerCrew;
use App\Models\SupermarketManagerSupply;
use App\Models\SupermarketManagerDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Marrowhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4900000889',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@supermarket-manager.test'],
            [
                'name' => 'Elena Costa Marrowhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+49000008891',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@supermarket-manager.test'],
            [
                'name' => 'Jonas Moreau Marrowhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+49000008892',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Marrowhall',
            'legal_name' => 'Marrowhall Supermarket Manager',
            'tagline' => 'Supermarket Manager in Berlin',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Germany',
            'city' => 'Berlin',
            'currency' => 'EUR',
            'address' => '989 Friedrichstrasse, Berlin, Germany',
            'timezone' => 'Europe/Berlin',
            'locale' => 'de_DE',
            'company_phone' => '+4900000889',
            'company_email' => 'hello@supermarket-manager.test',
            'whatsapp' => '4900000889',
            'service_area' => 'Berlin, Germany',
            'tax_name' => 'MwSt',
            'tax_rate' => '19',
            'invoice_prefix' => 'MARR-0889',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SupermarketManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Supermarket Manager record 1 · Elena Costa Marrowhall · Marrowhall'],
            [
                'job_title' => 'Supermarket Manager record 1 · Elena Costa Marrowhall · Marrowhall',
                'booked_for' => '2026-12-26 08:15:00',
                'charge_amt' => 2531.00,
                'reference_code' => 'Berlin Reference 1',
                'handler_name' => 'Elena Costa Marrowhall',
                'condition_note' => 'Supermarket Manager record 1 · Elena Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2531.00 EUR. It belongs on the Supermarket Manager book and is not reused by another application.'
            ]
        );
        SupermarketManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Supermarket Manager record 2 · Jonas Moreau Marrowhall · Marrowhall'],
            [
                'job_title' => 'Supermarket Manager record 2 · Jonas Moreau Marrowhall · Marrowhall',
                'booked_for' => '2026-12-27 09:15:00',
                'charge_amt' => 2555.00,
                'reference_code' => 'Berlin Reference 2',
                'handler_name' => 'Jonas Moreau Marrowhall',
                'condition_note' => 'Supermarket Manager record 2 · Jonas Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2555.00 EUR. It belongs on the Supermarket Manager book and is not reused by another application.'
            ]
        );
        SupermarketManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Supermarket Manager record 3 · Ines Costa Marrowhall · Marrowhall'],
            [
                'job_title' => 'Supermarket Manager record 3 · Ines Costa Marrowhall · Marrowhall',
                'booked_for' => '2026-12-01 10:15:00',
                'charge_amt' => 2579.00,
                'reference_code' => 'Berlin Reference 3',
                'handler_name' => 'Ines Costa Marrowhall',
                'condition_note' => 'Supermarket Manager record 3 · Ines Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2579.00 EUR. It belongs on the Supermarket Manager book and is not reused by another application.'
            ]
        );
        SupermarketManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Supermarket Manager record 4 · Hugo Moreau Marrowhall · Marrowhall'],
            [
                'job_title' => 'Supermarket Manager record 4 · Hugo Moreau Marrowhall · Marrowhall',
                'booked_for' => '2026-12-02 11:15:00',
                'charge_amt' => 2603.00,
                'reference_code' => 'Berlin Reference 4',
                'handler_name' => 'Hugo Moreau Marrowhall',
                'condition_note' => 'Supermarket Manager record 4 · Hugo Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2603.00 EUR. It belongs on the Supermarket Manager book and is not reused by another application.'
            ]
        );
        SupermarketManagerParty::query()->updateOrCreate(
            ['account_name' => 'Supermarket Manager party 1 · Greta Costa Marrowhall · Marrowhall'],
            [
                'account_name' => 'Supermarket Manager party 1 · Greta Costa Marrowhall · Marrowhall',
                'phone_no' => 'Berlin Phone 1',
                'city_name' => 'Greta Costa Marrowhall',
                'since_on' => '2026-12-26',
                'account_note' => 'Supermarket Manager party 1 · Greta Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2542.00 EUR. It belongs on the Accounts · Supermarket Manager book and is not reused by another application.',
                'due_on' => '2026-12-26'
            ]
        );
        SupermarketManagerParty::query()->updateOrCreate(
            ['account_name' => 'Supermarket Manager party 2 · Luca Moreau Marrowhall · Marrowhall'],
            [
                'account_name' => 'Supermarket Manager party 2 · Luca Moreau Marrowhall · Marrowhall',
                'phone_no' => 'Berlin Phone 2',
                'city_name' => 'Luca Moreau Marrowhall',
                'since_on' => '2026-12-27',
                'account_note' => 'Supermarket Manager party 2 · Luca Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2566.00 EUR. It belongs on the Accounts · Supermarket Manager book and is not reused by another application.',
                'due_on' => '2026-12-27'
            ]
        );
        SupermarketManagerParty::query()->updateOrCreate(
            ['account_name' => 'Supermarket Manager party 3 · Freya Costa Marrowhall · Marrowhall'],
            [
                'account_name' => 'Supermarket Manager party 3 · Freya Costa Marrowhall · Marrowhall',
                'phone_no' => 'Berlin Phone 3',
                'city_name' => 'Freya Costa Marrowhall',
                'since_on' => '2026-12-01',
                'account_note' => 'Supermarket Manager party 3 · Freya Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2590.00 EUR. It belongs on the Accounts · Supermarket Manager book and is not reused by another application.',
                'due_on' => '2026-12-01'
            ]
        );
        SupermarketManagerParty::query()->updateOrCreate(
            ['account_name' => 'Supermarket Manager party 4 · Mateo Moreau Marrowhall · Marrowhall'],
            [
                'account_name' => 'Supermarket Manager party 4 · Mateo Moreau Marrowhall · Marrowhall',
                'phone_no' => 'Berlin Phone 4',
                'city_name' => 'Mateo Moreau Marrowhall',
                'since_on' => '2026-12-02',
                'account_note' => 'Supermarket Manager party 4 · Mateo Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2614.00 EUR. It belongs on the Accounts · Supermarket Manager book and is not reused by another application.',
                'due_on' => '2026-12-02'
            ]
        );
        SupermarketManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Supermarket Manager cash 1 · Clara Costa Marrowhall · Marrowhall'],
            [
                'reference_code' => 'Supermarket Manager cash 1 · Clara Costa Marrowhall · Marrowhall',
                'chase_on' => '2026-12-26',
                'receipt_sent' => true,
                'net_amount' => 2553.00,
                'paid_amount' => 2553.00,
                'money_state' => 'draft'
            ]
        );
        SupermarketManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Supermarket Manager cash 2 · Soren Moreau Marrowhall · Marrowhall'],
            [
                'reference_code' => 'Supermarket Manager cash 2 · Soren Moreau Marrowhall · Marrowhall',
                'chase_on' => '2026-12-27',
                'receipt_sent' => false,
                'net_amount' => 2577.00,
                'paid_amount' => 2577.00,
                'money_state' => 'sent'
            ]
        );
        SupermarketManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Supermarket Manager cash 3 · Petra Costa Marrowhall · Marrowhall'],
            [
                'reference_code' => 'Supermarket Manager cash 3 · Petra Costa Marrowhall · Marrowhall',
                'chase_on' => '2026-12-01',
                'receipt_sent' => true,
                'net_amount' => 2601.00,
                'paid_amount' => 2601.00,
                'money_state' => 'partial'
            ]
        );
        SupermarketManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Supermarket Manager cash 4 · Nolan Moreau Marrowhall · Marrowhall'],
            [
                'reference_code' => 'Supermarket Manager cash 4 · Nolan Moreau Marrowhall · Marrowhall',
                'chase_on' => '2026-12-02',
                'receipt_sent' => false,
                'net_amount' => 2625.00,
                'paid_amount' => 2625.00,
                'money_state' => 'paid'
            ]
        );
        SupermarketManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Supermarket Manager crew 1 · Elena Costa Marrowhall · Marrowhall'],
            [
                'phone_no' => 'Supermarket Manager crew 1 · Elena Costa Marrowhall · Marrowhall',
                'active_crew' => true,
                'review_on' => '2026-12-26',
                'badge_code' => 'Berlin Badge 1',
                'crew_note' => 'Supermarket Manager crew 1 · Elena Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2564.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Elena Costa Marrowhall'
            ]
        );
        SupermarketManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Supermarket Manager crew 2 · Jonas Moreau Marrowhall · Marrowhall'],
            [
                'phone_no' => 'Supermarket Manager crew 2 · Jonas Moreau Marrowhall · Marrowhall',
                'active_crew' => false,
                'review_on' => '2026-12-27',
                'badge_code' => 'Berlin Badge 2',
                'crew_note' => 'Supermarket Manager crew 2 · Jonas Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2588.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Jonas Moreau Marrowhall'
            ]
        );
        SupermarketManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Supermarket Manager crew 3 · Ines Costa Marrowhall · Marrowhall'],
            [
                'phone_no' => 'Supermarket Manager crew 3 · Ines Costa Marrowhall · Marrowhall',
                'active_crew' => true,
                'review_on' => '2026-12-01',
                'badge_code' => 'Berlin Badge 3',
                'crew_note' => 'Supermarket Manager crew 3 · Ines Costa Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2612.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Ines Costa Marrowhall'
            ]
        );
        SupermarketManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Supermarket Manager crew 4 · Hugo Moreau Marrowhall · Marrowhall'],
            [
                'phone_no' => 'Supermarket Manager crew 4 · Hugo Moreau Marrowhall · Marrowhall',
                'active_crew' => false,
                'review_on' => '2026-12-02',
                'badge_code' => 'Berlin Badge 4',
                'crew_note' => 'Supermarket Manager crew 4 · Hugo Moreau Marrowhall · Marrowhall is a local business row for Marrowhall in Berlin, Germany. The amount on this row is 2636.00 EUR. It belongs on the Crew · Berlin book and is not reused by another application.',
                'emergency_name' => 'Hugo Moreau Marrowhall'
            ]
        );
        SupermarketManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Supermarket Manager supply 1 · Greta Costa Marrowhall · Marrowhall'],
            [
                'contact_name' => 'Supermarket Manager supply 1 · Greta Costa Marrowhall · Marrowhall',
                'min_order' => 81,
                'warehouse_name' => 'Greta Costa Marrowhall',
                'tax_number' => 'Berlin Tax number 1',
                'lead_days' => 81,
                'next_delivery' => '2026-12-26'
            ]
        );
        SupermarketManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Supermarket Manager supply 2 · Luca Moreau Marrowhall · Marrowhall'],
            [
                'contact_name' => 'Supermarket Manager supply 2 · Luca Moreau Marrowhall · Marrowhall',
                'min_order' => 86,
                'warehouse_name' => 'Luca Moreau Marrowhall',
                'tax_number' => 'Berlin Tax number 2',
                'lead_days' => 86,
                'next_delivery' => '2026-12-27'
            ]
        );
        SupermarketManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Supermarket Manager supply 3 · Freya Costa Marrowhall · Marrowhall'],
            [
                'contact_name' => 'Supermarket Manager supply 3 · Freya Costa Marrowhall · Marrowhall',
                'min_order' => 91,
                'warehouse_name' => 'Freya Costa Marrowhall',
                'tax_number' => 'Berlin Tax number 3',
                'lead_days' => 91,
                'next_delivery' => '2026-12-01'
            ]
        );
        SupermarketManagerSupply::query()->updateOrCreate(
            ['contact_name' => 'Supermarket Manager supply 4 · Mateo Moreau Marrowhall · Marrowhall'],
            [
                'contact_name' => 'Supermarket Manager supply 4 · Mateo Moreau Marrowhall · Marrowhall',
                'min_order' => 6,
                'warehouse_name' => 'Mateo Moreau Marrowhall',
                'tax_number' => 'Berlin Tax number 4',
                'lead_days' => 6,
                'next_delivery' => '2026-12-02'
            ]
        );
        SupermarketManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Supermarket Manager diary 1 · Clara Costa Marrowhall · Marrowhall'],
            [
                'witness_name' => 'Supermarket Manager diary 1 · Clara Costa Marrowhall · Marrowhall',
                'attachment_ref' => 'Berlin File reference 1',
                'minutes_spent' => 81,
                'public_flag' => true,
                'follow_up_on' => '2026-12-26',
                'severity' => 'info'
            ]
        );
        SupermarketManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Supermarket Manager diary 2 · Soren Moreau Marrowhall · Marrowhall'],
            [
                'witness_name' => 'Supermarket Manager diary 2 · Soren Moreau Marrowhall · Marrowhall',
                'attachment_ref' => 'Berlin File reference 2',
                'minutes_spent' => 86,
                'public_flag' => false,
                'follow_up_on' => '2026-12-27',
                'severity' => 'watch'
            ]
        );
        SupermarketManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Supermarket Manager diary 3 · Petra Costa Marrowhall · Marrowhall'],
            [
                'witness_name' => 'Supermarket Manager diary 3 · Petra Costa Marrowhall · Marrowhall',
                'attachment_ref' => 'Berlin File reference 3',
                'minutes_spent' => 91,
                'public_flag' => true,
                'follow_up_on' => '2026-12-01',
                'severity' => 'act'
            ]
        );
        SupermarketManagerDiary::query()->updateOrCreate(
            ['witness_name' => 'Supermarket Manager diary 4 · Nolan Moreau Marrowhall · Marrowhall'],
            [
                'witness_name' => 'Supermarket Manager diary 4 · Nolan Moreau Marrowhall · Marrowhall',
                'attachment_ref' => 'Berlin File reference 4',
                'minutes_spent' => 6,
                'public_flag' => false,
                'follow_up_on' => '2026-12-02',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'supermarket-manager-open'],
            [
                'title' => 'How Marrowhall opens Supermarket Manager',
                'excerpt' => 'Supermarket Manager is the operating desk Marrowhall uses in Berlin for local business work: customers, stock, money, and the people on the desk.',
                'body' => 'Marrowhall in Berlin runs Supermarket Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'supermarket-manager-monday'],
            [
                'title' => 'Supermarket Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Supermarket Manager, then Money · Marrowhall, then Diary · Marrowhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
