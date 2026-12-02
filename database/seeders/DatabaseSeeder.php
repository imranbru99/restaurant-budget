<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RestaurantBudgetRecord;
use App\Models\RestaurantBudgetParty;
use App\Models\RestaurantBudgetCash;
use App\Models\RestaurantBudgetCrew;
use App\Models\RestaurantBudgetSupply;
use App\Models\RestaurantBudgetDiary;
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
                'name' => 'Cedardesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5400000103',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@restaurant-budget.test'],
            [
                'name' => 'Mateo Ibarra Cedardesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+54000001031',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@restaurant-budget.test'],
            [
                'name' => 'Sofia Fernandes Cedardesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+54000001032',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedardesk',
            'legal_name' => 'Cedardesk Restaurant Budget',
            'tagline' => 'Restaurant Budget in Buenos Aires',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Argentina',
            'city' => 'Buenos Aires',
            'currency' => 'ARS',
            'address' => '203 Avenida Corrientes, Buenos Aires, Argentina',
            'timezone' => 'America/Argentina/Buenos_Aires',
            'locale' => 'es_AR',
            'company_phone' => '+5400000103',
            'company_email' => 'hello@restaurant-budget.test',
            'whatsapp' => '5400000103',
            'service_area' => 'Buenos Aires, Argentina',
            'tax_name' => 'IVA',
            'tax_rate' => '21',
            'invoice_prefix' => 'CEDA-0103',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RestaurantBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Restaurant Budget record 1 · Mateo Ibarra Cedardesk · Cedardesk'],
            [
                'budget_name' => 'Restaurant Budget record 1 · Mateo Ibarra Cedardesk · Cedardesk',
                'period_label' => 'Buenos Aires Period 1',
                'planned_amt' => 1997.00,
                'budget_note' => 'Restaurant Budget record 1 · Mateo Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 1997.00 ARS. It belongs on the Restaurant Budget book and is not reused by another application.',
                'table_code' => 'Buenos Aires Table 1',
                'sequence_no' => 15
            ]
        );
        RestaurantBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Restaurant Budget record 2 · Sofia Fernandes Cedardesk · Cedardesk'],
            [
                'budget_name' => 'Restaurant Budget record 2 · Sofia Fernandes Cedardesk · Cedardesk',
                'period_label' => 'Buenos Aires Period 2',
                'planned_amt' => 2021.00,
                'budget_note' => 'Restaurant Budget record 2 · Sofia Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2021.00 ARS. It belongs on the Restaurant Budget book and is not reused by another application.',
                'table_code' => 'Buenos Aires Table 2',
                'sequence_no' => 20
            ]
        );
        RestaurantBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Restaurant Budget record 3 · Camila Ibarra Cedardesk · Cedardesk'],
            [
                'budget_name' => 'Restaurant Budget record 3 · Camila Ibarra Cedardesk · Cedardesk',
                'period_label' => 'Buenos Aires Period 3',
                'planned_amt' => 2045.00,
                'budget_note' => 'Restaurant Budget record 3 · Camila Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2045.00 ARS. It belongs on the Restaurant Budget book and is not reused by another application.',
                'table_code' => 'Buenos Aires Table 3',
                'sequence_no' => 25
            ]
        );
        RestaurantBudgetRecord::query()->updateOrCreate(
            ['budget_name' => 'Restaurant Budget record 4 · Andre Fernandes Cedardesk · Cedardesk'],
            [
                'budget_name' => 'Restaurant Budget record 4 · Andre Fernandes Cedardesk · Cedardesk',
                'period_label' => 'Buenos Aires Period 4',
                'planned_amt' => 2069.00,
                'budget_note' => 'Restaurant Budget record 4 · Andre Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2069.00 ARS. It belongs on the Restaurant Budget book and is not reused by another application.',
                'table_code' => 'Buenos Aires Table 4',
                'sequence_no' => 30
            ]
        );
        RestaurantBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Budget party 1 · Lucia Ibarra Cedardesk · Cedardesk'],
            [
                'guest_name' => 'Restaurant Budget party 1 · Lucia Ibarra Cedardesk · Cedardesk',
                'favourite_dish' => 'Buenos Aires Favourite dish 1',
                'cover_count' => 15,
                'guest_note' => 'Restaurant Budget party 1 · Lucia Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2008.00 ARS. It belongs on the Accounts · Restaurant Budget book and is not reused by another application.',
                'phone_no' => 'Buenos Aires Phone 1',
                'channel_name' => 'Lucia Ibarra Cedardesk'
            ]
        );
        RestaurantBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Budget party 2 · Diego Fernandes Cedardesk · Cedardesk'],
            [
                'guest_name' => 'Restaurant Budget party 2 · Diego Fernandes Cedardesk · Cedardesk',
                'favourite_dish' => 'Buenos Aires Favourite dish 2',
                'cover_count' => 20,
                'guest_note' => 'Restaurant Budget party 2 · Diego Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2032.00 ARS. It belongs on the Accounts · Restaurant Budget book and is not reused by another application.',
                'phone_no' => 'Buenos Aires Phone 2',
                'channel_name' => 'Diego Fernandes Cedardesk'
            ]
        );
        RestaurantBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Budget party 3 · Valentina Ibarra Cedardesk · Cedardesk'],
            [
                'guest_name' => 'Restaurant Budget party 3 · Valentina Ibarra Cedardesk · Cedardesk',
                'favourite_dish' => 'Buenos Aires Favourite dish 3',
                'cover_count' => 25,
                'guest_note' => 'Restaurant Budget party 3 · Valentina Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2056.00 ARS. It belongs on the Accounts · Restaurant Budget book and is not reused by another application.',
                'phone_no' => 'Buenos Aires Phone 3',
                'channel_name' => 'Valentina Ibarra Cedardesk'
            ]
        );
        RestaurantBudgetParty::query()->updateOrCreate(
            ['guest_name' => 'Restaurant Budget party 4 · Noah Fernandes Cedardesk · Cedardesk'],
            [
                'guest_name' => 'Restaurant Budget party 4 · Noah Fernandes Cedardesk · Cedardesk',
                'favourite_dish' => 'Buenos Aires Favourite dish 4',
                'cover_count' => 30,
                'guest_note' => 'Restaurant Budget party 4 · Noah Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2080.00 ARS. It belongs on the Accounts · Restaurant Budget book and is not reused by another application.',
                'phone_no' => 'Buenos Aires Phone 4',
                'channel_name' => 'Noah Fernandes Cedardesk'
            ]
        );
        RestaurantBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Budget cash 1 · Isabella Ibarra Cedardesk · Cedardesk'],
            [
                'money_title' => 'Restaurant Budget cash 1 · Isabella Ibarra Cedardesk · Cedardesk',
                'due_on' => '2026-12-23',
                'tax_amount' => 2019.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Restaurant Budget cash 1 · Isabella Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2019.00 ARS. It belongs on the Money · Cedardesk book and is not reused by another application.'
            ]
        );
        RestaurantBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Budget cash 2 · Leo Fernandes Cedardesk · Cedardesk'],
            [
                'money_title' => 'Restaurant Budget cash 2 · Leo Fernandes Cedardesk · Cedardesk',
                'due_on' => '2026-12-24',
                'tax_amount' => 2043.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Restaurant Budget cash 2 · Leo Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2043.00 ARS. It belongs on the Money · Cedardesk book and is not reused by another application.'
            ]
        );
        RestaurantBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Budget cash 3 · Maya Ibarra Cedardesk · Cedardesk'],
            [
                'money_title' => 'Restaurant Budget cash 3 · Maya Ibarra Cedardesk · Cedardesk',
                'due_on' => '2026-12-25',
                'tax_amount' => 2067.00,
                'receipt_sent' => true,
                'approved_flag' => true,
                'money_note' => 'Restaurant Budget cash 3 · Maya Ibarra Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2067.00 ARS. It belongs on the Money · Cedardesk book and is not reused by another application.'
            ]
        );
        RestaurantBudgetCash::query()->updateOrCreate(
            ['money_title' => 'Restaurant Budget cash 4 · Owen Fernandes Cedardesk · Cedardesk'],
            [
                'money_title' => 'Restaurant Budget cash 4 · Owen Fernandes Cedardesk · Cedardesk',
                'due_on' => '2026-12-26',
                'tax_amount' => 2091.00,
                'receipt_sent' => false,
                'approved_flag' => false,
                'money_note' => 'Restaurant Budget cash 4 · Owen Fernandes Cedardesk · Cedardesk is a restaurant row for Cedardesk in Buenos Aires, Argentina. The amount on this row is 2091.00 ARS. It belongs on the Money · Cedardesk book and is not reused by another application.'
            ]
        );
        RestaurantBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Budget crew 1 · Mateo Ibarra Cedardesk · Cedardesk'],
            [
                'crew_name' => 'Restaurant Budget crew 1 · Mateo Ibarra Cedardesk · Cedardesk',
                'hourly_rate' => 2030.00,
                'active_crew' => true,
                'review_on' => '2026-12-23',
                'badge_code' => 'Buenos Aires Badge 1',
                'language_name' => 'Mateo Ibarra Cedardesk'
            ]
        );
        RestaurantBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Budget crew 2 · Sofia Fernandes Cedardesk · Cedardesk'],
            [
                'crew_name' => 'Restaurant Budget crew 2 · Sofia Fernandes Cedardesk · Cedardesk',
                'hourly_rate' => 2054.00,
                'active_crew' => false,
                'review_on' => '2026-12-24',
                'badge_code' => 'Buenos Aires Badge 2',
                'language_name' => 'Sofia Fernandes Cedardesk'
            ]
        );
        RestaurantBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Budget crew 3 · Camila Ibarra Cedardesk · Cedardesk'],
            [
                'crew_name' => 'Restaurant Budget crew 3 · Camila Ibarra Cedardesk · Cedardesk',
                'hourly_rate' => 2078.00,
                'active_crew' => true,
                'review_on' => '2026-12-25',
                'badge_code' => 'Buenos Aires Badge 3',
                'language_name' => 'Camila Ibarra Cedardesk'
            ]
        );
        RestaurantBudgetCrew::query()->updateOrCreate(
            ['crew_name' => 'Restaurant Budget crew 4 · Andre Fernandes Cedardesk · Cedardesk'],
            [
                'crew_name' => 'Restaurant Budget crew 4 · Andre Fernandes Cedardesk · Cedardesk',
                'hourly_rate' => 2102.00,
                'active_crew' => false,
                'review_on' => '2026-12-26',
                'badge_code' => 'Buenos Aires Badge 4',
                'language_name' => 'Andre Fernandes Cedardesk'
            ]
        );
        RestaurantBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Budget supply 1 · Lucia Ibarra Cedardesk · Cedardesk'],
            [
                'supplier_name' => 'Restaurant Budget supply 1 · Lucia Ibarra Cedardesk · Cedardesk',
                'last_cost' => 2041.00,
                'lead_days' => 15,
                'preferred' => true,
                'min_order' => 15,
                'tax_number' => 'Buenos Aires Tax number 1'
            ]
        );
        RestaurantBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Budget supply 2 · Diego Fernandes Cedardesk · Cedardesk'],
            [
                'supplier_name' => 'Restaurant Budget supply 2 · Diego Fernandes Cedardesk · Cedardesk',
                'last_cost' => 2065.00,
                'lead_days' => 20,
                'preferred' => false,
                'min_order' => 20,
                'tax_number' => 'Buenos Aires Tax number 2'
            ]
        );
        RestaurantBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Budget supply 3 · Valentina Ibarra Cedardesk · Cedardesk'],
            [
                'supplier_name' => 'Restaurant Budget supply 3 · Valentina Ibarra Cedardesk · Cedardesk',
                'last_cost' => 2089.00,
                'lead_days' => 25,
                'preferred' => true,
                'min_order' => 25,
                'tax_number' => 'Buenos Aires Tax number 3'
            ]
        );
        RestaurantBudgetSupply::query()->updateOrCreate(
            ['supplier_name' => 'Restaurant Budget supply 4 · Noah Fernandes Cedardesk · Cedardesk'],
            [
                'supplier_name' => 'Restaurant Budget supply 4 · Noah Fernandes Cedardesk · Cedardesk',
                'last_cost' => 2113.00,
                'lead_days' => 30,
                'preferred' => false,
                'min_order' => 30,
                'tax_number' => 'Buenos Aires Tax number 4'
            ]
        );
        RestaurantBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Budget diary 1 · Isabella Ibarra Cedardesk · Cedardesk'],
            [
                'entry_title' => 'Restaurant Budget diary 1 · Isabella Ibarra Cedardesk · Cedardesk',
                'location_name' => 'Isabella Ibarra Cedardesk',
                'closed_flag' => true,
                'witness_name' => 'Isabella Ibarra Cedardesk',
                'cost_impact' => 2052.00,
                'public_flag' => true
            ]
        );
        RestaurantBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Budget diary 2 · Leo Fernandes Cedardesk · Cedardesk'],
            [
                'entry_title' => 'Restaurant Budget diary 2 · Leo Fernandes Cedardesk · Cedardesk',
                'location_name' => 'Leo Fernandes Cedardesk',
                'closed_flag' => false,
                'witness_name' => 'Leo Fernandes Cedardesk',
                'cost_impact' => 2076.00,
                'public_flag' => false
            ]
        );
        RestaurantBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Budget diary 3 · Maya Ibarra Cedardesk · Cedardesk'],
            [
                'entry_title' => 'Restaurant Budget diary 3 · Maya Ibarra Cedardesk · Cedardesk',
                'location_name' => 'Maya Ibarra Cedardesk',
                'closed_flag' => true,
                'witness_name' => 'Maya Ibarra Cedardesk',
                'cost_impact' => 2100.00,
                'public_flag' => true
            ]
        );
        RestaurantBudgetDiary::query()->updateOrCreate(
            ['entry_title' => 'Restaurant Budget diary 4 · Owen Fernandes Cedardesk · Cedardesk'],
            [
                'entry_title' => 'Restaurant Budget diary 4 · Owen Fernandes Cedardesk · Cedardesk',
                'location_name' => 'Owen Fernandes Cedardesk',
                'closed_flag' => false,
                'witness_name' => 'Owen Fernandes Cedardesk',
                'cost_impact' => 2124.00,
                'public_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'restaurant-budget-open'],
            [
                'title' => 'How Cedardesk opens Restaurant Budget',
                'excerpt' => 'Cedardesk\'s Restaurant Budget is the restaurant record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Cedardesk in Buenos Aires runs Restaurant Budget from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'restaurant-budget-monday'],
            [
                'title' => 'Restaurant Budget Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Restaurant Budget, then Money · Cedardesk, then Diary · Cedardesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
