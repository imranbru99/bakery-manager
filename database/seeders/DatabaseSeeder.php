<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BakeryManagerRecord;
use App\Models\BakeryManagerParty;
use App\Models\BakeryManagerCash;
use App\Models\BakeryManagerCrew;
use App\Models\BakeryManagerSupply;
use App\Models\BakeryManagerDiary;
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
                'name' => 'Hearthhall Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000884',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@bakery-manager.test'],
            [
                'name' => 'Mateo Santos Hearthhall',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000008841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@bakery-manager.test'],
            [
                'name' => 'Sofia Oliveira Hearthhall',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000008842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthhall',
            'legal_name' => 'Hearthhall Bakery Manager',
            'tagline' => 'Bakery Manager in Medellin',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '984 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000884',
            'company_email' => 'hello@bakery-manager.test',
            'whatsapp' => '5700000884',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'HEAR-0884',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BakeryManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Bakery Manager record 1 · Mateo Santos Hearthhall · Hearthhall'],
            [
                'job_title' => 'Bakery Manager record 1 · Mateo Santos Hearthhall · Hearthhall',
                'booked_for' => '2026-12-21 08:15:00',
                'charge_amt' => 2436.00,
                'reference_code' => 'Medellin Reference 1',
                'opened_on' => '2026-12-21',
                'location_name' => 'Mateo Santos Hearthhall'
            ]
        );
        BakeryManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Bakery Manager record 2 · Sofia Oliveira Hearthhall · Hearthhall'],
            [
                'job_title' => 'Bakery Manager record 2 · Sofia Oliveira Hearthhall · Hearthhall',
                'booked_for' => '2026-12-22 09:15:00',
                'charge_amt' => 2460.00,
                'reference_code' => 'Medellin Reference 2',
                'opened_on' => '2026-12-22',
                'location_name' => 'Sofia Oliveira Hearthhall'
            ]
        );
        BakeryManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Bakery Manager record 3 · Camila Santos Hearthhall · Hearthhall'],
            [
                'job_title' => 'Bakery Manager record 3 · Camila Santos Hearthhall · Hearthhall',
                'booked_for' => '2026-12-23 10:15:00',
                'charge_amt' => 2484.00,
                'reference_code' => 'Medellin Reference 3',
                'opened_on' => '2026-12-23',
                'location_name' => 'Camila Santos Hearthhall'
            ]
        );
        BakeryManagerRecord::query()->updateOrCreate(
            ['job_title' => 'Bakery Manager record 4 · Andre Oliveira Hearthhall · Hearthhall'],
            [
                'job_title' => 'Bakery Manager record 4 · Andre Oliveira Hearthhall · Hearthhall',
                'booked_for' => '2026-12-24 11:15:00',
                'charge_amt' => 2508.00,
                'reference_code' => 'Medellin Reference 4',
                'opened_on' => '2026-12-24',
                'location_name' => 'Andre Oliveira Hearthhall'
            ]
        );
        BakeryManagerParty::query()->updateOrCreate(
            ['account_name' => 'Bakery Manager party 1 · Lucia Santos Hearthhall · Hearthhall'],
            [
                'account_name' => 'Bakery Manager party 1 · Lucia Santos Hearthhall · Hearthhall',
                'phone_no' => 'Medellin Phone 1',
                'city_name' => 'Lucia Santos Hearthhall',
                'open_balance' => 2447.00,
                'money_amount' => 2447.00,
                'approved_flag' => true
            ]
        );
        BakeryManagerParty::query()->updateOrCreate(
            ['account_name' => 'Bakery Manager party 2 · Diego Oliveira Hearthhall · Hearthhall'],
            [
                'account_name' => 'Bakery Manager party 2 · Diego Oliveira Hearthhall · Hearthhall',
                'phone_no' => 'Medellin Phone 2',
                'city_name' => 'Diego Oliveira Hearthhall',
                'open_balance' => 2471.00,
                'money_amount' => 2471.00,
                'approved_flag' => false
            ]
        );
        BakeryManagerParty::query()->updateOrCreate(
            ['account_name' => 'Bakery Manager party 3 · Valentina Santos Hearthhall · Hearthhall'],
            [
                'account_name' => 'Bakery Manager party 3 · Valentina Santos Hearthhall · Hearthhall',
                'phone_no' => 'Medellin Phone 3',
                'city_name' => 'Valentina Santos Hearthhall',
                'open_balance' => 2495.00,
                'money_amount' => 2495.00,
                'approved_flag' => true
            ]
        );
        BakeryManagerParty::query()->updateOrCreate(
            ['account_name' => 'Bakery Manager party 4 · Noah Oliveira Hearthhall · Hearthhall'],
            [
                'account_name' => 'Bakery Manager party 4 · Noah Oliveira Hearthhall · Hearthhall',
                'phone_no' => 'Medellin Phone 4',
                'city_name' => 'Noah Oliveira Hearthhall',
                'open_balance' => 2519.00,
                'money_amount' => 2519.00,
                'approved_flag' => false
            ]
        );
        BakeryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Bakery Manager cash 1 · Isabella Santos Hearthhall · Hearthhall'],
            [
                'reference_code' => 'Bakery Manager cash 1 · Isabella Santos Hearthhall · Hearthhall',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Medellin Currency 1',
                'money_note' => 'Bakery Manager cash 1 · Isabella Santos Hearthhall · Hearthhall is a local business row for Hearthhall in Medellin, Colombia. The amount on this row is 2458.00 COP. It belongs on the Money · Hearthhall book and is not reused by another application.',
                'net_amount' => 2458.00,
                'tax_amount' => 2458.00
            ]
        );
        BakeryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Bakery Manager cash 2 · Leo Oliveira Hearthhall · Hearthhall'],
            [
                'reference_code' => 'Bakery Manager cash 2 · Leo Oliveira Hearthhall · Hearthhall',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Medellin Currency 2',
                'money_note' => 'Bakery Manager cash 2 · Leo Oliveira Hearthhall · Hearthhall is a local business row for Hearthhall in Medellin, Colombia. The amount on this row is 2482.00 COP. It belongs on the Money · Hearthhall book and is not reused by another application.',
                'net_amount' => 2482.00,
                'tax_amount' => 2482.00
            ]
        );
        BakeryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Bakery Manager cash 3 · Maya Santos Hearthhall · Hearthhall'],
            [
                'reference_code' => 'Bakery Manager cash 3 · Maya Santos Hearthhall · Hearthhall',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Medellin Currency 3',
                'money_note' => 'Bakery Manager cash 3 · Maya Santos Hearthhall · Hearthhall is a local business row for Hearthhall in Medellin, Colombia. The amount on this row is 2506.00 COP. It belongs on the Money · Hearthhall book and is not reused by another application.',
                'net_amount' => 2506.00,
                'tax_amount' => 2506.00
            ]
        );
        BakeryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Bakery Manager cash 4 · Owen Oliveira Hearthhall · Hearthhall'],
            [
                'reference_code' => 'Bakery Manager cash 4 · Owen Oliveira Hearthhall · Hearthhall',
                'chase_on' => '2026-12-24',
                'currency_code' => 'Medellin Currency 4',
                'money_note' => 'Bakery Manager cash 4 · Owen Oliveira Hearthhall · Hearthhall is a local business row for Hearthhall in Medellin, Colombia. The amount on this row is 2530.00 COP. It belongs on the Money · Hearthhall book and is not reused by another application.',
                'net_amount' => 2530.00,
                'tax_amount' => 2530.00
            ]
        );
        BakeryManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Bakery Manager crew 1 · Mateo Santos Hearthhall · Hearthhall'],
            [
                'phone_no' => 'Bakery Manager crew 1 · Mateo Santos Hearthhall · Hearthhall',
                'hours_week' => 76,
                'skill_name' => 'Mateo Santos Hearthhall',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 1',
                'emergency_name' => 'Mateo Santos Hearthhall'
            ]
        );
        BakeryManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Bakery Manager crew 2 · Sofia Oliveira Hearthhall · Hearthhall'],
            [
                'phone_no' => 'Bakery Manager crew 2 · Sofia Oliveira Hearthhall · Hearthhall',
                'hours_week' => 81,
                'skill_name' => 'Sofia Oliveira Hearthhall',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 2',
                'emergency_name' => 'Sofia Oliveira Hearthhall'
            ]
        );
        BakeryManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Bakery Manager crew 3 · Camila Santos Hearthhall · Hearthhall'],
            [
                'phone_no' => 'Bakery Manager crew 3 · Camila Santos Hearthhall · Hearthhall',
                'hours_week' => 86,
                'skill_name' => 'Camila Santos Hearthhall',
                'overtime_ok' => true,
                'badge_code' => 'Medellin Badge 3',
                'emergency_name' => 'Camila Santos Hearthhall'
            ]
        );
        BakeryManagerCrew::query()->updateOrCreate(
            ['phone_no' => 'Bakery Manager crew 4 · Andre Oliveira Hearthhall · Hearthhall'],
            [
                'phone_no' => 'Bakery Manager crew 4 · Andre Oliveira Hearthhall · Hearthhall',
                'hours_week' => 91,
                'skill_name' => 'Andre Oliveira Hearthhall',
                'overtime_ok' => false,
                'badge_code' => 'Medellin Badge 4',
                'emergency_name' => 'Andre Oliveira Hearthhall'
            ]
        );
        BakeryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Bakery Manager supply 1 · Lucia Santos Hearthhall · Hearthhall'],
            [
                'warehouse_name' => 'Bakery Manager supply 1 · Lucia Santos Hearthhall · Hearthhall',
                'currency_code' => 'Medellin Currency 1',
                'last_cost' => 2480.00,
                'min_order' => 76,
                'contract_until' => '2026-12-21',
                'quality_ok' => true
            ]
        );
        BakeryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Bakery Manager supply 2 · Diego Oliveira Hearthhall · Hearthhall'],
            [
                'warehouse_name' => 'Bakery Manager supply 2 · Diego Oliveira Hearthhall · Hearthhall',
                'currency_code' => 'Medellin Currency 2',
                'last_cost' => 2504.00,
                'min_order' => 81,
                'contract_until' => '2026-12-22',
                'quality_ok' => false
            ]
        );
        BakeryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Bakery Manager supply 3 · Valentina Santos Hearthhall · Hearthhall'],
            [
                'warehouse_name' => 'Bakery Manager supply 3 · Valentina Santos Hearthhall · Hearthhall',
                'currency_code' => 'Medellin Currency 3',
                'last_cost' => 2528.00,
                'min_order' => 86,
                'contract_until' => '2026-12-23',
                'quality_ok' => true
            ]
        );
        BakeryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Bakery Manager supply 4 · Noah Oliveira Hearthhall · Hearthhall'],
            [
                'warehouse_name' => 'Bakery Manager supply 4 · Noah Oliveira Hearthhall · Hearthhall',
                'currency_code' => 'Medellin Currency 4',
                'last_cost' => 2552.00,
                'min_order' => 91,
                'contract_until' => '2026-12-24',
                'quality_ok' => false
            ]
        );
        BakeryManagerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Bakery Manager diary 1 · Isabella Santos Hearthhall · Hearthhall'],
            [
                'attachment_ref' => 'Bakery Manager diary 1 · Isabella Santos Hearthhall · Hearthhall',
                'minutes_spent' => 76,
                'cost_impact' => 2491.00,
                'next_step' => 'Medellin Next step 1',
                'follow_up_on' => '2026-12-21',
                'closed_flag' => true
            ]
        );
        BakeryManagerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Bakery Manager diary 2 · Leo Oliveira Hearthhall · Hearthhall'],
            [
                'attachment_ref' => 'Bakery Manager diary 2 · Leo Oliveira Hearthhall · Hearthhall',
                'minutes_spent' => 81,
                'cost_impact' => 2515.00,
                'next_step' => 'Medellin Next step 2',
                'follow_up_on' => '2026-12-22',
                'closed_flag' => false
            ]
        );
        BakeryManagerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Bakery Manager diary 3 · Maya Santos Hearthhall · Hearthhall'],
            [
                'attachment_ref' => 'Bakery Manager diary 3 · Maya Santos Hearthhall · Hearthhall',
                'minutes_spent' => 86,
                'cost_impact' => 2539.00,
                'next_step' => 'Medellin Next step 3',
                'follow_up_on' => '2026-12-23',
                'closed_flag' => true
            ]
        );
        BakeryManagerDiary::query()->updateOrCreate(
            ['attachment_ref' => 'Bakery Manager diary 4 · Owen Oliveira Hearthhall · Hearthhall'],
            [
                'attachment_ref' => 'Bakery Manager diary 4 · Owen Oliveira Hearthhall · Hearthhall',
                'minutes_spent' => 91,
                'cost_impact' => 2563.00,
                'next_step' => 'Medellin Next step 4',
                'follow_up_on' => '2026-12-24',
                'closed_flag' => false
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'bakery-manager-open'],
            [
                'title' => 'How Hearthhall opens Bakery Manager',
                'excerpt' => 'Bakery Manager at Hearthhall is how a Medellin desk opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Hearthhall in Medellin runs Bakery Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'bakery-manager-monday'],
            [
                'title' => 'Bakery Manager Monday checklist',
                'category' => 'local business',
                'body' => 'Open Bakery Manager, then Money · Hearthhall, then Diary · Hearthhall. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
