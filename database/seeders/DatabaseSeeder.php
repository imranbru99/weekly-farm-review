<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\WeeklyFarmReviewRecord;
use App\Models\WeeklyFarmReviewParty;
use App\Models\WeeklyFarmReviewCash;
use App\Models\WeeklyFarmReviewCrew;
use App\Models\WeeklyFarmReviewSupply;
use App\Models\WeeklyFarmReviewDiary;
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
                'name' => 'Silverpost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000522',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@weekly-farm-review.test'],
            [
                'name' => 'Elena Novak Silverpost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000005221',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@weekly-farm-review.test'],
            [
                'name' => 'Jonas Vogel Silverpost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000005222',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Silverpost',
            'legal_name' => 'Silverpost Weekly Farm Review',
            'tagline' => 'Weekly Farm Review in Paris',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '622 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000522',
            'company_email' => 'hello@weekly-farm-review.test',
            'whatsapp' => '3300000522',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'SILV-0522',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                WeeklyFarmReviewRecord::query()->updateOrCreate(
            ['field_code' => 'Weekly Farm Review record 1 · Elena Novak Silverpost · Silverpost'],
            [
                'field_code' => 'Weekly Farm Review record 1 · Elena Novak Silverpost · Silverpost',
                'crop_name' => 'Elena Novak Silverpost',
                'irrigated' => true,
                'window_start' => '2026-12-10 08:15:00',
                'tax_amount' => 358.00,
                'renewal_on' => '2026-12-10'
            ]
        );
        WeeklyFarmReviewRecord::query()->updateOrCreate(
            ['field_code' => 'Weekly Farm Review record 2 · Jonas Vogel Silverpost · Silverpost'],
            [
                'field_code' => 'Weekly Farm Review record 2 · Jonas Vogel Silverpost · Silverpost',
                'crop_name' => 'Jonas Vogel Silverpost',
                'irrigated' => false,
                'window_start' => '2026-12-11 09:15:00',
                'tax_amount' => 382.00,
                'renewal_on' => '2026-12-11'
            ]
        );
        WeeklyFarmReviewRecord::query()->updateOrCreate(
            ['field_code' => 'Weekly Farm Review record 3 · Ines Novak Silverpost · Silverpost'],
            [
                'field_code' => 'Weekly Farm Review record 3 · Ines Novak Silverpost · Silverpost',
                'crop_name' => 'Ines Novak Silverpost',
                'irrigated' => true,
                'window_start' => '2026-12-12 10:15:00',
                'tax_amount' => 406.00,
                'renewal_on' => '2026-12-12'
            ]
        );
        WeeklyFarmReviewRecord::query()->updateOrCreate(
            ['field_code' => 'Weekly Farm Review record 4 · Hugo Vogel Silverpost · Silverpost'],
            [
                'field_code' => 'Weekly Farm Review record 4 · Hugo Vogel Silverpost · Silverpost',
                'crop_name' => 'Hugo Vogel Silverpost',
                'irrigated' => false,
                'window_start' => '2026-12-13 11:15:00',
                'tax_amount' => 430.00,
                'renewal_on' => '2026-12-13'
            ]
        );
        WeeklyFarmReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Farm Review party 1 · Greta Novak Silverpost · Silverpost'],
            [
                'account_name' => 'Weekly Farm Review party 1 · Greta Novak Silverpost · Silverpost',
                'contact_name' => 'Greta Novak Silverpost',
                'account_note' => 'Weekly Farm Review party 1 · Greta Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 369.00 EUR. It belongs on the Accounts · Weekly Farm Review book and is not reused by another application.',
                'reference_code' => 'Paris Reference 1',
                'opened_on' => '2026-12-10',
                'money_amount' => 369.00
            ]
        );
        WeeklyFarmReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Farm Review party 2 · Luca Vogel Silverpost · Silverpost'],
            [
                'account_name' => 'Weekly Farm Review party 2 · Luca Vogel Silverpost · Silverpost',
                'contact_name' => 'Luca Vogel Silverpost',
                'account_note' => 'Weekly Farm Review party 2 · Luca Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 393.00 EUR. It belongs on the Accounts · Weekly Farm Review book and is not reused by another application.',
                'reference_code' => 'Paris Reference 2',
                'opened_on' => '2026-12-11',
                'money_amount' => 393.00
            ]
        );
        WeeklyFarmReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Farm Review party 3 · Freya Novak Silverpost · Silverpost'],
            [
                'account_name' => 'Weekly Farm Review party 3 · Freya Novak Silverpost · Silverpost',
                'contact_name' => 'Freya Novak Silverpost',
                'account_note' => 'Weekly Farm Review party 3 · Freya Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 417.00 EUR. It belongs on the Accounts · Weekly Farm Review book and is not reused by another application.',
                'reference_code' => 'Paris Reference 3',
                'opened_on' => '2026-12-12',
                'money_amount' => 417.00
            ]
        );
        WeeklyFarmReviewParty::query()->updateOrCreate(
            ['account_name' => 'Weekly Farm Review party 4 · Mateo Vogel Silverpost · Silverpost'],
            [
                'account_name' => 'Weekly Farm Review party 4 · Mateo Vogel Silverpost · Silverpost',
                'contact_name' => 'Mateo Vogel Silverpost',
                'account_note' => 'Weekly Farm Review party 4 · Mateo Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 441.00 EUR. It belongs on the Accounts · Weekly Farm Review book and is not reused by another application.',
                'reference_code' => 'Paris Reference 4',
                'opened_on' => '2026-12-13',
                'money_amount' => 441.00
            ]
        );
        WeeklyFarmReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Farm Review cash 1 · Clara Novak Silverpost · Silverpost'],
            [
                'money_title' => 'Weekly Farm Review cash 1 · Clara Novak Silverpost · Silverpost',
                'issued_on' => '2026-12-10',
                'due_on' => '2026-12-10',
                'paid_amount' => 380.00,
                'money_state' => 'draft',
                'receipt_sent' => true
            ]
        );
        WeeklyFarmReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Farm Review cash 2 · Soren Vogel Silverpost · Silverpost'],
            [
                'money_title' => 'Weekly Farm Review cash 2 · Soren Vogel Silverpost · Silverpost',
                'issued_on' => '2026-12-11',
                'due_on' => '2026-12-11',
                'paid_amount' => 404.00,
                'money_state' => 'sent',
                'receipt_sent' => false
            ]
        );
        WeeklyFarmReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Farm Review cash 3 · Petra Novak Silverpost · Silverpost'],
            [
                'money_title' => 'Weekly Farm Review cash 3 · Petra Novak Silverpost · Silverpost',
                'issued_on' => '2026-12-12',
                'due_on' => '2026-12-12',
                'paid_amount' => 428.00,
                'money_state' => 'partial',
                'receipt_sent' => true
            ]
        );
        WeeklyFarmReviewCash::query()->updateOrCreate(
            ['money_title' => 'Weekly Farm Review cash 4 · Nolan Vogel Silverpost · Silverpost'],
            [
                'money_title' => 'Weekly Farm Review cash 4 · Nolan Vogel Silverpost · Silverpost',
                'issued_on' => '2026-12-13',
                'due_on' => '2026-12-13',
                'paid_amount' => 452.00,
                'money_state' => 'paid',
                'receipt_sent' => false
            ]
        );
        WeeklyFarmReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Farm Review crew 1 · Elena Novak Silverpost · Silverpost'],
            [
                'crew_name' => 'Weekly Farm Review crew 1 · Elena Novak Silverpost · Silverpost',
                'shift_name' => 'open',
                'phone_no' => 'Paris Phone 1',
                'hired_on' => '2026-12-10',
                'station_name' => 'Elena Novak Silverpost',
                'crew_note' => 'Weekly Farm Review crew 1 · Elena Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 391.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Farm Review crew 2 · Jonas Vogel Silverpost · Silverpost'],
            [
                'crew_name' => 'Weekly Farm Review crew 2 · Jonas Vogel Silverpost · Silverpost',
                'shift_name' => 'mid',
                'phone_no' => 'Paris Phone 2',
                'hired_on' => '2026-12-11',
                'station_name' => 'Jonas Vogel Silverpost',
                'crew_note' => 'Weekly Farm Review crew 2 · Jonas Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 415.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Farm Review crew 3 · Ines Novak Silverpost · Silverpost'],
            [
                'crew_name' => 'Weekly Farm Review crew 3 · Ines Novak Silverpost · Silverpost',
                'shift_name' => 'close',
                'phone_no' => 'Paris Phone 3',
                'hired_on' => '2026-12-12',
                'station_name' => 'Ines Novak Silverpost',
                'crew_note' => 'Weekly Farm Review crew 3 · Ines Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 439.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewCrew::query()->updateOrCreate(
            ['crew_name' => 'Weekly Farm Review crew 4 · Hugo Vogel Silverpost · Silverpost'],
            [
                'crew_name' => 'Weekly Farm Review crew 4 · Hugo Vogel Silverpost · Silverpost',
                'shift_name' => 'night',
                'phone_no' => 'Paris Phone 4',
                'hired_on' => '2026-12-13',
                'station_name' => 'Hugo Vogel Silverpost',
                'crew_note' => 'Weekly Farm Review crew 4 · Hugo Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 463.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Farm Review supply 1 · Greta Novak Silverpost · Silverpost'],
            [
                'supplier_name' => 'Weekly Farm Review supply 1 · Greta Novak Silverpost · Silverpost',
                'sku_code' => 'Paris Supplier SKU 1',
                'last_cost' => 402.00,
                'contract_until' => '2026-12-10',
                'supply_note' => 'Weekly Farm Review supply 1 · Greta Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 402.00 EUR. It belongs on the Suppliers · Weekly Farm Review book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 1'
            ]
        );
        WeeklyFarmReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Farm Review supply 2 · Luca Vogel Silverpost · Silverpost'],
            [
                'supplier_name' => 'Weekly Farm Review supply 2 · Luca Vogel Silverpost · Silverpost',
                'sku_code' => 'Paris Supplier SKU 2',
                'last_cost' => 426.00,
                'contract_until' => '2026-12-11',
                'supply_note' => 'Weekly Farm Review supply 2 · Luca Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 426.00 EUR. It belongs on the Suppliers · Weekly Farm Review book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 2'
            ]
        );
        WeeklyFarmReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Farm Review supply 3 · Freya Novak Silverpost · Silverpost'],
            [
                'supplier_name' => 'Weekly Farm Review supply 3 · Freya Novak Silverpost · Silverpost',
                'sku_code' => 'Paris Supplier SKU 3',
                'last_cost' => 450.00,
                'contract_until' => '2026-12-12',
                'supply_note' => 'Weekly Farm Review supply 3 · Freya Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 450.00 EUR. It belongs on the Suppliers · Weekly Farm Review book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 3'
            ]
        );
        WeeklyFarmReviewSupply::query()->updateOrCreate(
            ['supplier_name' => 'Weekly Farm Review supply 4 · Mateo Vogel Silverpost · Silverpost'],
            [
                'supplier_name' => 'Weekly Farm Review supply 4 · Mateo Vogel Silverpost · Silverpost',
                'sku_code' => 'Paris Supplier SKU 4',
                'last_cost' => 474.00,
                'contract_until' => '2026-12-13',
                'supply_note' => 'Weekly Farm Review supply 4 · Mateo Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 474.00 EUR. It belongs on the Suppliers · Weekly Farm Review book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 4'
            ]
        );
        WeeklyFarmReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Farm Review diary 1 · Clara Novak Silverpost · Silverpost'],
            [
                'entry_title' => 'Weekly Farm Review diary 1 · Clara Novak Silverpost · Silverpost',
                'happened_at' => '2026-12-10 08:15:00',
                'follow_up_on' => '2026-12-10',
                'cost_impact' => 413.00,
                'next_step' => 'Paris Next step 1',
                'diary_note' => 'Weekly Farm Review diary 1 · Clara Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 413.00 EUR. It belongs on the Diary · Silverpost book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Farm Review diary 2 · Soren Vogel Silverpost · Silverpost'],
            [
                'entry_title' => 'Weekly Farm Review diary 2 · Soren Vogel Silverpost · Silverpost',
                'happened_at' => '2026-12-11 09:15:00',
                'follow_up_on' => '2026-12-11',
                'cost_impact' => 437.00,
                'next_step' => 'Paris Next step 2',
                'diary_note' => 'Weekly Farm Review diary 2 · Soren Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 437.00 EUR. It belongs on the Diary · Silverpost book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Farm Review diary 3 · Petra Novak Silverpost · Silverpost'],
            [
                'entry_title' => 'Weekly Farm Review diary 3 · Petra Novak Silverpost · Silverpost',
                'happened_at' => '2026-12-12 10:15:00',
                'follow_up_on' => '2026-12-12',
                'cost_impact' => 461.00,
                'next_step' => 'Paris Next step 3',
                'diary_note' => 'Weekly Farm Review diary 3 · Petra Novak Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 461.00 EUR. It belongs on the Diary · Silverpost book and is not reused by another application.'
            ]
        );
        WeeklyFarmReviewDiary::query()->updateOrCreate(
            ['entry_title' => 'Weekly Farm Review diary 4 · Nolan Vogel Silverpost · Silverpost'],
            [
                'entry_title' => 'Weekly Farm Review diary 4 · Nolan Vogel Silverpost · Silverpost',
                'happened_at' => '2026-12-13 11:15:00',
                'follow_up_on' => '2026-12-13',
                'cost_impact' => 485.00,
                'next_step' => 'Paris Next step 4',
                'diary_note' => 'Weekly Farm Review diary 4 · Nolan Vogel Silverpost · Silverpost is a agriculture row for Silverpost in Paris, France. The amount on this row is 485.00 EUR. It belongs on the Diary · Silverpost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'weekly-farm-review-open'],
            [
                'title' => 'How Silverpost opens Weekly Farm Review',
                'excerpt' => 'In Paris, Silverpost runs Weekly Farm Review as the daily book of the farm, from the first quote to the paid invoice.',
                'body' => 'Silverpost in Paris runs Weekly Farm Review from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'weekly-farm-review-monday'],
            [
                'title' => 'Weekly Farm Review Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Weekly Farm Review, then Money · Silverpost, then Diary · Silverpost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
