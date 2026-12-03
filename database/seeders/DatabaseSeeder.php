<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TaxTrackerEducationRecord;
use App\Models\TaxTrackerEducationParty;
use App\Models\TaxTrackerEducationCash;
use App\Models\TaxTrackerEducationCrew;
use App\Models\TaxTrackerEducationSupply;
use App\Models\TaxTrackerEducationDiary;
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
                'name' => 'Cedarroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000353',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@tax-tracker-education.test'],
            [
                'name' => 'Amara Diallo Cedarroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000003531',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@tax-tracker-education.test'],
            [
                'name' => 'Chika Bello Cedarroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000003532',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cedarroom',
            'legal_name' => 'Cedarroom Tax Tracker Education',
            'tagline' => 'Tax Tracker Education in Lagos',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '453 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000353',
            'company_email' => 'hello@tax-tracker-education.test',
            'whatsapp' => '23400000353',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'CEDA-0353',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TaxTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Tax Tracker Education record 1 · Amara Diallo Cedarroom · Cedarroom'],
            [
                'student_code' => 'Tax Tracker Education record 1 · Amara Diallo Cedarroom · Cedarroom',
                'course_name' => 'Amara Diallo Cedarroom',
                'fee_balance' => 1947.00,
                'window_start' => '2026-12-03 08:15:00',
                'tax_amount' => 1947.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Tax Tracker Education record 2 · Chika Bello Cedarroom · Cedarroom'],
            [
                'student_code' => 'Tax Tracker Education record 2 · Chika Bello Cedarroom · Cedarroom',
                'course_name' => 'Chika Bello Cedarroom',
                'fee_balance' => 1971.00,
                'window_start' => '2026-12-04 09:15:00',
                'tax_amount' => 1971.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Tax Tracker Education record 3 · Kwame Diallo Cedarroom · Cedarroom'],
            [
                'student_code' => 'Tax Tracker Education record 3 · Kwame Diallo Cedarroom · Cedarroom',
                'course_name' => 'Kwame Diallo Cedarroom',
                'fee_balance' => 1995.00,
                'window_start' => '2026-12-05 10:15:00',
                'tax_amount' => 1995.00,
                'approved_flag' => true
            ]
        );
        TaxTrackerEducationRecord::query()->updateOrCreate(
            ['student_code' => 'Tax Tracker Education record 4 · Amina Bello Cedarroom · Cedarroom'],
            [
                'student_code' => 'Tax Tracker Education record 4 · Amina Bello Cedarroom · Cedarroom',
                'course_name' => 'Amina Bello Cedarroom',
                'fee_balance' => 2019.00,
                'window_start' => '2026-12-06 11:15:00',
                'tax_amount' => 2019.00,
                'approved_flag' => false
            ]
        );
        TaxTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Tax Tracker Education party 1 · Jelani Diallo Cedarroom · Cedarroom'],
            [
                'learner_name' => 'Tax Tracker Education party 1 · Jelani Diallo Cedarroom · Cedarroom',
                'guardian_name' => 'Jelani Diallo Cedarroom',
                'attendance_pct' => 85,
                'enrolled_on' => '2026-12-03',
                'since_on' => '2026-12-03',
                'window_start' => '2026-12-03 08:15:00'
            ]
        );
        TaxTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Tax Tracker Education party 2 · Zuri Bello Cedarroom · Cedarroom'],
            [
                'learner_name' => 'Tax Tracker Education party 2 · Zuri Bello Cedarroom · Cedarroom',
                'guardian_name' => 'Zuri Bello Cedarroom',
                'attendance_pct' => 90,
                'enrolled_on' => '2026-12-04',
                'since_on' => '2026-12-04',
                'window_start' => '2026-12-04 09:15:00'
            ]
        );
        TaxTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Tax Tracker Education party 3 · Kofi Diallo Cedarroom · Cedarroom'],
            [
                'learner_name' => 'Tax Tracker Education party 3 · Kofi Diallo Cedarroom · Cedarroom',
                'guardian_name' => 'Kofi Diallo Cedarroom',
                'attendance_pct' => 5,
                'enrolled_on' => '2026-12-05',
                'since_on' => '2026-12-05',
                'window_start' => '2026-12-05 10:15:00'
            ]
        );
        TaxTrackerEducationParty::query()->updateOrCreate(
            ['learner_name' => 'Tax Tracker Education party 4 · Ayo Bello Cedarroom · Cedarroom'],
            [
                'learner_name' => 'Tax Tracker Education party 4 · Ayo Bello Cedarroom · Cedarroom',
                'guardian_name' => 'Ayo Bello Cedarroom',
                'attendance_pct' => 10,
                'enrolled_on' => '2026-12-06',
                'since_on' => '2026-12-06',
                'window_start' => '2026-12-06 11:15:00'
            ]
        );
        TaxTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Tax Tracker Education cash 1 · Imani Diallo Cedarroom · Cedarroom'],
            [
                'reference_code' => 'Tax Tracker Education cash 1 · Imani Diallo Cedarroom · Cedarroom',
                'receipt_sent' => true,
                'currency_code' => 'Lagos Currency 1',
                'late_fee' => 1969.00,
                'issued_on' => '2026-12-03',
                'money_state' => 'draft'
            ]
        );
        TaxTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Tax Tracker Education cash 2 · Thabo Bello Cedarroom · Cedarroom'],
            [
                'reference_code' => 'Tax Tracker Education cash 2 · Thabo Bello Cedarroom · Cedarroom',
                'receipt_sent' => false,
                'currency_code' => 'Lagos Currency 2',
                'late_fee' => 1993.00,
                'issued_on' => '2026-12-04',
                'money_state' => 'sent'
            ]
        );
        TaxTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Tax Tracker Education cash 3 · Nia Diallo Cedarroom · Cedarroom'],
            [
                'reference_code' => 'Tax Tracker Education cash 3 · Nia Diallo Cedarroom · Cedarroom',
                'receipt_sent' => true,
                'currency_code' => 'Lagos Currency 3',
                'late_fee' => 2017.00,
                'issued_on' => '2026-12-05',
                'money_state' => 'partial'
            ]
        );
        TaxTrackerEducationCash::query()->updateOrCreate(
            ['reference_code' => 'Tax Tracker Education cash 4 · Sefu Bello Cedarroom · Cedarroom'],
            [
                'reference_code' => 'Tax Tracker Education cash 4 · Sefu Bello Cedarroom · Cedarroom',
                'receipt_sent' => false,
                'currency_code' => 'Lagos Currency 4',
                'late_fee' => 2041.00,
                'issued_on' => '2026-12-06',
                'money_state' => 'paid'
            ]
        );
        TaxTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Tax Tracker Education crew 1 · Amara Diallo Cedarroom · Cedarroom'],
            [
                'phone_no' => 'Tax Tracker Education crew 1 · Amara Diallo Cedarroom · Cedarroom',
                'hired_on' => '2026-12-03',
                'skill_name' => 'Amara Diallo Cedarroom',
                'review_on' => '2026-12-03',
                'overtime_ok' => true,
                'hourly_rate' => 1980.00
            ]
        );
        TaxTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Tax Tracker Education crew 2 · Chika Bello Cedarroom · Cedarroom'],
            [
                'phone_no' => 'Tax Tracker Education crew 2 · Chika Bello Cedarroom · Cedarroom',
                'hired_on' => '2026-12-04',
                'skill_name' => 'Chika Bello Cedarroom',
                'review_on' => '2026-12-04',
                'overtime_ok' => false,
                'hourly_rate' => 2004.00
            ]
        );
        TaxTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Tax Tracker Education crew 3 · Kwame Diallo Cedarroom · Cedarroom'],
            [
                'phone_no' => 'Tax Tracker Education crew 3 · Kwame Diallo Cedarroom · Cedarroom',
                'hired_on' => '2026-12-05',
                'skill_name' => 'Kwame Diallo Cedarroom',
                'review_on' => '2026-12-05',
                'overtime_ok' => true,
                'hourly_rate' => 2028.00
            ]
        );
        TaxTrackerEducationCrew::query()->updateOrCreate(
            ['phone_no' => 'Tax Tracker Education crew 4 · Amina Bello Cedarroom · Cedarroom'],
            [
                'phone_no' => 'Tax Tracker Education crew 4 · Amina Bello Cedarroom · Cedarroom',
                'hired_on' => '2026-12-06',
                'skill_name' => 'Amina Bello Cedarroom',
                'review_on' => '2026-12-06',
                'overtime_ok' => false,
                'hourly_rate' => 2052.00
            ]
        );
        TaxTrackerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Tax Tracker Education supply 1 · Jelani Diallo Cedarroom · Cedarroom'],
            [
                'contact_name' => 'Tax Tracker Education supply 1 · Jelani Diallo Cedarroom · Cedarroom',
                'quality_ok' => true,
                'supply_note' => 'Tax Tracker Education supply 1 · Jelani Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 1991.00 NGN. It belongs on the Suppliers · Tax Tracker Education book and is not reused by another application.',
                'pack_qty' => 85,
                'last_cost' => 1991.00,
                'preferred' => true
            ]
        );
        TaxTrackerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Tax Tracker Education supply 2 · Zuri Bello Cedarroom · Cedarroom'],
            [
                'contact_name' => 'Tax Tracker Education supply 2 · Zuri Bello Cedarroom · Cedarroom',
                'quality_ok' => false,
                'supply_note' => 'Tax Tracker Education supply 2 · Zuri Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2015.00 NGN. It belongs on the Suppliers · Tax Tracker Education book and is not reused by another application.',
                'pack_qty' => 90,
                'last_cost' => 2015.00,
                'preferred' => false
            ]
        );
        TaxTrackerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Tax Tracker Education supply 3 · Kofi Diallo Cedarroom · Cedarroom'],
            [
                'contact_name' => 'Tax Tracker Education supply 3 · Kofi Diallo Cedarroom · Cedarroom',
                'quality_ok' => true,
                'supply_note' => 'Tax Tracker Education supply 3 · Kofi Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2039.00 NGN. It belongs on the Suppliers · Tax Tracker Education book and is not reused by another application.',
                'pack_qty' => 5,
                'last_cost' => 2039.00,
                'preferred' => true
            ]
        );
        TaxTrackerEducationSupply::query()->updateOrCreate(
            ['contact_name' => 'Tax Tracker Education supply 4 · Ayo Bello Cedarroom · Cedarroom'],
            [
                'contact_name' => 'Tax Tracker Education supply 4 · Ayo Bello Cedarroom · Cedarroom',
                'quality_ok' => false,
                'supply_note' => 'Tax Tracker Education supply 4 · Ayo Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2063.00 NGN. It belongs on the Suppliers · Tax Tracker Education book and is not reused by another application.',
                'pack_qty' => 10,
                'last_cost' => 2063.00,
                'preferred' => false
            ]
        );
        TaxTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Tax Tracker Education diary 1 · Imani Diallo Cedarroom · Cedarroom'],
            [
                'owner_name' => 'Tax Tracker Education diary 1 · Imani Diallo Cedarroom · Cedarroom',
                'follow_up_on' => '2026-12-03',
                'closed_flag' => true,
                'entry_body' => 'Tax Tracker Education diary 1 · Imani Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2002.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.',
                'attachment_ref' => 'Lagos File reference 1',
                'diary_note' => 'Tax Tracker Education diary 1 · Imani Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2002.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.'
            ]
        );
        TaxTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Tax Tracker Education diary 2 · Thabo Bello Cedarroom · Cedarroom'],
            [
                'owner_name' => 'Tax Tracker Education diary 2 · Thabo Bello Cedarroom · Cedarroom',
                'follow_up_on' => '2026-12-04',
                'closed_flag' => false,
                'entry_body' => 'Tax Tracker Education diary 2 · Thabo Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2026.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.',
                'attachment_ref' => 'Lagos File reference 2',
                'diary_note' => 'Tax Tracker Education diary 2 · Thabo Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2026.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.'
            ]
        );
        TaxTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Tax Tracker Education diary 3 · Nia Diallo Cedarroom · Cedarroom'],
            [
                'owner_name' => 'Tax Tracker Education diary 3 · Nia Diallo Cedarroom · Cedarroom',
                'follow_up_on' => '2026-12-05',
                'closed_flag' => true,
                'entry_body' => 'Tax Tracker Education diary 3 · Nia Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2050.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.',
                'attachment_ref' => 'Lagos File reference 3',
                'diary_note' => 'Tax Tracker Education diary 3 · Nia Diallo Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2050.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.'
            ]
        );
        TaxTrackerEducationDiary::query()->updateOrCreate(
            ['owner_name' => 'Tax Tracker Education diary 4 · Sefu Bello Cedarroom · Cedarroom'],
            [
                'owner_name' => 'Tax Tracker Education diary 4 · Sefu Bello Cedarroom · Cedarroom',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => false,
                'entry_body' => 'Tax Tracker Education diary 4 · Sefu Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2074.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.',
                'attachment_ref' => 'Lagos File reference 4',
                'diary_note' => 'Tax Tracker Education diary 4 · Sefu Bello Cedarroom · Cedarroom is a education row for Cedarroom in Lagos, Nigeria. The amount on this row is 2074.00 NGN. It belongs on the Diary · Cedarroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'tax-tracker-education-open'],
            [
                'title' => 'How Cedarroom opens Tax Tracker Education',
                'excerpt' => 'Tax Tracker Education is the operating desk Cedarroom uses in Lagos for education work: customers, stock, money, and the people on the campus.',
                'body' => 'Cedarroom in Lagos runs Tax Tracker Education from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'tax-tracker-education-monday'],
            [
                'title' => 'Tax Tracker Education Monday checklist',
                'category' => 'education',
                'body' => 'Open Tax Tracker Education, then Money · Cedarroom, then Diary · Cedarroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
