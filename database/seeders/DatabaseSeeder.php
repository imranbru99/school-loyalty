<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolLoyaltyRecord;
use App\Models\SchoolLoyaltyParty;
use App\Models\SchoolLoyaltyCash;
use App\Models\SchoolLoyaltyCrew;
use App\Models\SchoolLoyaltySupply;
use App\Models\SchoolLoyaltyDiary;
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
                'name' => 'Umberroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+21200000397',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-loyalty.test'],
            [
                'name' => 'Amara Nkrumah Umberroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+212000003971',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-loyalty.test'],
            [
                'name' => 'Chika Mensah Umberroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+212000003972',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberroom',
            'legal_name' => 'Umberroom School Loyalty',
            'tagline' => 'School Loyalty in Casablanca',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Morocco',
            'city' => 'Casablanca',
            'currency' => 'MAD',
            'address' => '497 Boulevard Zerktouni, Casablanca, Morocco',
            'timezone' => 'Africa/Casablanca',
            'locale' => 'fr_MA',
            'company_phone' => '+21200000397',
            'company_email' => 'hello@school-loyalty.test',
            'whatsapp' => '21200000397',
            'service_area' => 'Casablanca, Morocco',
            'tax_name' => 'VAT',
            'tax_rate' => '20',
            'invoice_prefix' => 'UMBE-0397',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'School Loyalty record 1 · Amara Nkrumah Umberroom · Umberroom'],
            [
                'member_code' => 'School Loyalty record 1 · Amara Nkrumah Umberroom · Umberroom',
                'points_balance' => 39,
                'joined_on' => '2026-12-20',
                'reward_ready' => true,
                'window_end' => '2026-12-20 08:15:00',
                'source_name' => 'Amara Nkrumah Umberroom'
            ]
        );
        SchoolLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'School Loyalty record 2 · Chika Mensah Umberroom · Umberroom'],
            [
                'member_code' => 'School Loyalty record 2 · Chika Mensah Umberroom · Umberroom',
                'points_balance' => 44,
                'joined_on' => '2026-12-21',
                'reward_ready' => false,
                'window_end' => '2026-12-21 09:15:00',
                'source_name' => 'Chika Mensah Umberroom'
            ]
        );
        SchoolLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'School Loyalty record 3 · Kwame Nkrumah Umberroom · Umberroom'],
            [
                'member_code' => 'School Loyalty record 3 · Kwame Nkrumah Umberroom · Umberroom',
                'points_balance' => 49,
                'joined_on' => '2026-12-22',
                'reward_ready' => true,
                'window_end' => '2026-12-22 10:15:00',
                'source_name' => 'Kwame Nkrumah Umberroom'
            ]
        );
        SchoolLoyaltyRecord::query()->updateOrCreate(
            ['member_code' => 'School Loyalty record 4 · Amina Mensah Umberroom · Umberroom'],
            [
                'member_code' => 'School Loyalty record 4 · Amina Mensah Umberroom · Umberroom',
                'points_balance' => 54,
                'joined_on' => '2026-12-23',
                'reward_ready' => false,
                'window_end' => '2026-12-23 11:15:00',
                'source_name' => 'Amina Mensah Umberroom'
            ]
        );
        SchoolLoyaltyParty::query()->updateOrCreate(
            ['learner_name' => 'School Loyalty party 1 · Jelani Nkrumah Umberroom · Umberroom'],
            [
                'learner_name' => 'School Loyalty party 1 · Jelani Nkrumah Umberroom · Umberroom',
                'guardian_name' => 'Jelani Nkrumah Umberroom',
                'attendance_pct' => 39,
                'learner_note' => 'School Loyalty party 1 · Jelani Nkrumah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2794.00 MAD. It belongs on the Accounts · School Loyalty book and is not reused by another application.',
                'city_name' => 'Jelani Nkrumah Umberroom',
                'sequence_no' => 39
            ]
        );
        SchoolLoyaltyParty::query()->updateOrCreate(
            ['learner_name' => 'School Loyalty party 2 · Zuri Mensah Umberroom · Umberroom'],
            [
                'learner_name' => 'School Loyalty party 2 · Zuri Mensah Umberroom · Umberroom',
                'guardian_name' => 'Zuri Mensah Umberroom',
                'attendance_pct' => 44,
                'learner_note' => 'School Loyalty party 2 · Zuri Mensah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2818.00 MAD. It belongs on the Accounts · School Loyalty book and is not reused by another application.',
                'city_name' => 'Zuri Mensah Umberroom',
                'sequence_no' => 44
            ]
        );
        SchoolLoyaltyParty::query()->updateOrCreate(
            ['learner_name' => 'School Loyalty party 3 · Kofi Nkrumah Umberroom · Umberroom'],
            [
                'learner_name' => 'School Loyalty party 3 · Kofi Nkrumah Umberroom · Umberroom',
                'guardian_name' => 'Kofi Nkrumah Umberroom',
                'attendance_pct' => 49,
                'learner_note' => 'School Loyalty party 3 · Kofi Nkrumah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2842.00 MAD. It belongs on the Accounts · School Loyalty book and is not reused by another application.',
                'city_name' => 'Kofi Nkrumah Umberroom',
                'sequence_no' => 49
            ]
        );
        SchoolLoyaltyParty::query()->updateOrCreate(
            ['learner_name' => 'School Loyalty party 4 · Ayo Mensah Umberroom · Umberroom'],
            [
                'learner_name' => 'School Loyalty party 4 · Ayo Mensah Umberroom · Umberroom',
                'guardian_name' => 'Ayo Mensah Umberroom',
                'attendance_pct' => 54,
                'learner_note' => 'School Loyalty party 4 · Ayo Mensah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2866.00 MAD. It belongs on the Accounts · School Loyalty book and is not reused by another application.',
                'city_name' => 'Ayo Mensah Umberroom',
                'sequence_no' => 54
            ]
        );
        SchoolLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'School Loyalty cash 1 · Imani Nkrumah Umberroom · Umberroom'],
            [
                'reference_code' => 'School Loyalty cash 1 · Imani Nkrumah Umberroom · Umberroom',
                'chase_on' => '2026-12-20',
                'receipt_sent' => true,
                'late_fee' => 2805.00,
                'due_on' => '2026-12-20',
                'method_name' => 'cash'
            ]
        );
        SchoolLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'School Loyalty cash 2 · Thabo Mensah Umberroom · Umberroom'],
            [
                'reference_code' => 'School Loyalty cash 2 · Thabo Mensah Umberroom · Umberroom',
                'chase_on' => '2026-12-21',
                'receipt_sent' => false,
                'late_fee' => 2829.00,
                'due_on' => '2026-12-21',
                'method_name' => 'card'
            ]
        );
        SchoolLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'School Loyalty cash 3 · Nia Nkrumah Umberroom · Umberroom'],
            [
                'reference_code' => 'School Loyalty cash 3 · Nia Nkrumah Umberroom · Umberroom',
                'chase_on' => '2026-12-22',
                'receipt_sent' => true,
                'late_fee' => 2853.00,
                'due_on' => '2026-12-22',
                'method_name' => 'transfer'
            ]
        );
        SchoolLoyaltyCash::query()->updateOrCreate(
            ['reference_code' => 'School Loyalty cash 4 · Sefu Mensah Umberroom · Umberroom'],
            [
                'reference_code' => 'School Loyalty cash 4 · Sefu Mensah Umberroom · Umberroom',
                'chase_on' => '2026-12-23',
                'receipt_sent' => false,
                'late_fee' => 2877.00,
                'due_on' => '2026-12-23',
                'method_name' => 'credit'
            ]
        );
        SchoolLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'School Loyalty crew 1 · Amara Nkrumah Umberroom · Umberroom'],
            [
                'phone_no' => 'School Loyalty crew 1 · Amara Nkrumah Umberroom · Umberroom',
                'hired_on' => '2026-12-20',
                'hours_week' => 39,
                'station_name' => 'Amara Nkrumah Umberroom',
                'overtime_ok' => true,
                'emergency_name' => 'Amara Nkrumah Umberroom'
            ]
        );
        SchoolLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'School Loyalty crew 2 · Chika Mensah Umberroom · Umberroom'],
            [
                'phone_no' => 'School Loyalty crew 2 · Chika Mensah Umberroom · Umberroom',
                'hired_on' => '2026-12-21',
                'hours_week' => 44,
                'station_name' => 'Chika Mensah Umberroom',
                'overtime_ok' => false,
                'emergency_name' => 'Chika Mensah Umberroom'
            ]
        );
        SchoolLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'School Loyalty crew 3 · Kwame Nkrumah Umberroom · Umberroom'],
            [
                'phone_no' => 'School Loyalty crew 3 · Kwame Nkrumah Umberroom · Umberroom',
                'hired_on' => '2026-12-22',
                'hours_week' => 49,
                'station_name' => 'Kwame Nkrumah Umberroom',
                'overtime_ok' => true,
                'emergency_name' => 'Kwame Nkrumah Umberroom'
            ]
        );
        SchoolLoyaltyCrew::query()->updateOrCreate(
            ['phone_no' => 'School Loyalty crew 4 · Amina Mensah Umberroom · Umberroom'],
            [
                'phone_no' => 'School Loyalty crew 4 · Amina Mensah Umberroom · Umberroom',
                'hired_on' => '2026-12-23',
                'hours_week' => 54,
                'station_name' => 'Amina Mensah Umberroom',
                'overtime_ok' => false,
                'emergency_name' => 'Amina Mensah Umberroom'
            ]
        );
        SchoolLoyaltySupply::query()->updateOrCreate(
            ['contact_name' => 'School Loyalty supply 1 · Jelani Nkrumah Umberroom · Umberroom'],
            [
                'contact_name' => 'School Loyalty supply 1 · Jelani Nkrumah Umberroom · Umberroom',
                'warehouse_name' => 'Jelani Nkrumah Umberroom',
                'supply_note' => 'School Loyalty supply 1 · Jelani Nkrumah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2827.00 MAD. It belongs on the Suppliers · School Loyalty book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 1',
                'last_cost' => 2827.00,
                'lead_days' => 39
            ]
        );
        SchoolLoyaltySupply::query()->updateOrCreate(
            ['contact_name' => 'School Loyalty supply 2 · Zuri Mensah Umberroom · Umberroom'],
            [
                'contact_name' => 'School Loyalty supply 2 · Zuri Mensah Umberroom · Umberroom',
                'warehouse_name' => 'Zuri Mensah Umberroom',
                'supply_note' => 'School Loyalty supply 2 · Zuri Mensah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2851.00 MAD. It belongs on the Suppliers · School Loyalty book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 2',
                'last_cost' => 2851.00,
                'lead_days' => 44
            ]
        );
        SchoolLoyaltySupply::query()->updateOrCreate(
            ['contact_name' => 'School Loyalty supply 3 · Kofi Nkrumah Umberroom · Umberroom'],
            [
                'contact_name' => 'School Loyalty supply 3 · Kofi Nkrumah Umberroom · Umberroom',
                'warehouse_name' => 'Kofi Nkrumah Umberroom',
                'supply_note' => 'School Loyalty supply 3 · Kofi Nkrumah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2875.00 MAD. It belongs on the Suppliers · School Loyalty book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 3',
                'last_cost' => 2875.00,
                'lead_days' => 49
            ]
        );
        SchoolLoyaltySupply::query()->updateOrCreate(
            ['contact_name' => 'School Loyalty supply 4 · Ayo Mensah Umberroom · Umberroom'],
            [
                'contact_name' => 'School Loyalty supply 4 · Ayo Mensah Umberroom · Umberroom',
                'warehouse_name' => 'Ayo Mensah Umberroom',
                'supply_note' => 'School Loyalty supply 4 · Ayo Mensah Umberroom · Umberroom is a education row for Umberroom in Casablanca, Morocco. The amount on this row is 2899.00 MAD. It belongs on the Suppliers · School Loyalty book and is not reused by another application.',
                'currency_code' => 'Casablanca Currency 4',
                'last_cost' => 2899.00,
                'lead_days' => 54
            ]
        );
        SchoolLoyaltyDiary::query()->updateOrCreate(
            ['location_name' => 'School Loyalty diary 1 · Imani Nkrumah Umberroom · Umberroom'],
            [
                'location_name' => 'School Loyalty diary 1 · Imani Nkrumah Umberroom · Umberroom',
                'closed_flag' => true,
                'witness_name' => 'Imani Nkrumah Umberroom',
                'attachment_ref' => 'Casablanca File reference 1',
                'minutes_spent' => 39,
                'next_step' => 'Casablanca Next step 1'
            ]
        );
        SchoolLoyaltyDiary::query()->updateOrCreate(
            ['location_name' => 'School Loyalty diary 2 · Thabo Mensah Umberroom · Umberroom'],
            [
                'location_name' => 'School Loyalty diary 2 · Thabo Mensah Umberroom · Umberroom',
                'closed_flag' => false,
                'witness_name' => 'Thabo Mensah Umberroom',
                'attachment_ref' => 'Casablanca File reference 2',
                'minutes_spent' => 44,
                'next_step' => 'Casablanca Next step 2'
            ]
        );
        SchoolLoyaltyDiary::query()->updateOrCreate(
            ['location_name' => 'School Loyalty diary 3 · Nia Nkrumah Umberroom · Umberroom'],
            [
                'location_name' => 'School Loyalty diary 3 · Nia Nkrumah Umberroom · Umberroom',
                'closed_flag' => true,
                'witness_name' => 'Nia Nkrumah Umberroom',
                'attachment_ref' => 'Casablanca File reference 3',
                'minutes_spent' => 49,
                'next_step' => 'Casablanca Next step 3'
            ]
        );
        SchoolLoyaltyDiary::query()->updateOrCreate(
            ['location_name' => 'School Loyalty diary 4 · Sefu Mensah Umberroom · Umberroom'],
            [
                'location_name' => 'School Loyalty diary 4 · Sefu Mensah Umberroom · Umberroom',
                'closed_flag' => false,
                'witness_name' => 'Sefu Mensah Umberroom',
                'attachment_ref' => 'Casablanca File reference 4',
                'minutes_spent' => 54,
                'next_step' => 'Casablanca Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-loyalty-open'],
            [
                'title' => 'How Umberroom opens School Loyalty',
                'excerpt' => 'Open Umberroom when the campus in Casablanca needs School Loyalty handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Umberroom in Casablanca runs School Loyalty from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-loyalty-monday'],
            [
                'title' => 'School Loyalty Monday checklist',
                'category' => 'education',
                'body' => 'Open School Loyalty, then Money · Umberroom, then Diary · Umberroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
