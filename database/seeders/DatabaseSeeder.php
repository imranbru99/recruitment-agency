<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RecruitmentAgencyRecord;
use App\Models\RecruitmentAgencyParty;
use App\Models\RecruitmentAgencyCash;
use App\Models\RecruitmentAgencyCrew;
use App\Models\RecruitmentAgencySupply;
use App\Models\RecruitmentAgencyDiary;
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
                'name' => 'Yarrowdock Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000850',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@recruitment-agency.test'],
            [
                'name' => 'Elena Horvat Yarrowdock',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000008501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@recruitment-agency.test'],
            [
                'name' => 'Jonas Silva Yarrowdock',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000008502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowdock',
            'legal_name' => 'Yarrowdock Recruitment Agency',
            'tagline' => 'Recruitment Agency in Oslo',
            'brand_color' => '#0e7490',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '950 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000850',
            'company_email' => 'hello@recruitment-agency.test',
            'whatsapp' => '4700000850',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'YARR-0850',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RecruitmentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Recruitment Agency record 1 · Elena Horvat Yarrowdock · Yarrowdock'],
            [
                'job_title' => 'Recruitment Agency record 1 · Elena Horvat Yarrowdock · Yarrowdock',
                'booked_for' => '2026-12-14 08:15:00',
                'charge_amt' => 1790.00,
                'due_on' => '2026-12-14',
                'finished' => true,
                'tax_amount' => 1790.00
            ]
        );
        RecruitmentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Recruitment Agency record 2 · Jonas Silva Yarrowdock · Yarrowdock'],
            [
                'job_title' => 'Recruitment Agency record 2 · Jonas Silva Yarrowdock · Yarrowdock',
                'booked_for' => '2026-12-15 09:15:00',
                'charge_amt' => 1814.00,
                'due_on' => '2026-12-15',
                'finished' => false,
                'tax_amount' => 1814.00
            ]
        );
        RecruitmentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Recruitment Agency record 3 · Ines Horvat Yarrowdock · Yarrowdock'],
            [
                'job_title' => 'Recruitment Agency record 3 · Ines Horvat Yarrowdock · Yarrowdock',
                'booked_for' => '2026-12-16 10:15:00',
                'charge_amt' => 1838.00,
                'due_on' => '2026-12-16',
                'finished' => true,
                'tax_amount' => 1838.00
            ]
        );
        RecruitmentAgencyRecord::query()->updateOrCreate(
            ['job_title' => 'Recruitment Agency record 4 · Hugo Silva Yarrowdock · Yarrowdock'],
            [
                'job_title' => 'Recruitment Agency record 4 · Hugo Silva Yarrowdock · Yarrowdock',
                'booked_for' => '2026-12-17 11:15:00',
                'charge_amt' => 1862.00,
                'due_on' => '2026-12-17',
                'finished' => false,
                'tax_amount' => 1862.00
            ]
        );
        RecruitmentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Recruitment Agency party 1 · Greta Horvat Yarrowdock · Yarrowdock'],
            [
                'account_name' => 'Recruitment Agency party 1 · Greta Horvat Yarrowdock · Yarrowdock',
                'contact_name' => 'Greta Horvat Yarrowdock',
                'money_amount' => 1801.00,
                'tax_amount' => 1801.00,
                'balance_due' => 1801.00,
                'approved_flag' => true
            ]
        );
        RecruitmentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Recruitment Agency party 2 · Luca Silva Yarrowdock · Yarrowdock'],
            [
                'account_name' => 'Recruitment Agency party 2 · Luca Silva Yarrowdock · Yarrowdock',
                'contact_name' => 'Luca Silva Yarrowdock',
                'money_amount' => 1825.00,
                'tax_amount' => 1825.00,
                'balance_due' => 1825.00,
                'approved_flag' => false
            ]
        );
        RecruitmentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Recruitment Agency party 3 · Freya Horvat Yarrowdock · Yarrowdock'],
            [
                'account_name' => 'Recruitment Agency party 3 · Freya Horvat Yarrowdock · Yarrowdock',
                'contact_name' => 'Freya Horvat Yarrowdock',
                'money_amount' => 1849.00,
                'tax_amount' => 1849.00,
                'balance_due' => 1849.00,
                'approved_flag' => true
            ]
        );
        RecruitmentAgencyParty::query()->updateOrCreate(
            ['account_name' => 'Recruitment Agency party 4 · Mateo Silva Yarrowdock · Yarrowdock'],
            [
                'account_name' => 'Recruitment Agency party 4 · Mateo Silva Yarrowdock · Yarrowdock',
                'contact_name' => 'Mateo Silva Yarrowdock',
                'money_amount' => 1873.00,
                'tax_amount' => 1873.00,
                'balance_due' => 1873.00,
                'approved_flag' => false
            ]
        );
        RecruitmentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Recruitment Agency cash 1 · Clara Horvat Yarrowdock · Yarrowdock'],
            [
                'reference_code' => 'Recruitment Agency cash 1 · Clara Horvat Yarrowdock · Yarrowdock',
                'currency_code' => 'Oslo Currency 1',
                'due_on' => '2026-12-14',
                'tax_amount' => 1812.00,
                'method_name' => 'cash',
                'money_state' => 'draft'
            ]
        );
        RecruitmentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Recruitment Agency cash 2 · Soren Silva Yarrowdock · Yarrowdock'],
            [
                'reference_code' => 'Recruitment Agency cash 2 · Soren Silva Yarrowdock · Yarrowdock',
                'currency_code' => 'Oslo Currency 2',
                'due_on' => '2026-12-15',
                'tax_amount' => 1836.00,
                'method_name' => 'card',
                'money_state' => 'sent'
            ]
        );
        RecruitmentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Recruitment Agency cash 3 · Petra Horvat Yarrowdock · Yarrowdock'],
            [
                'reference_code' => 'Recruitment Agency cash 3 · Petra Horvat Yarrowdock · Yarrowdock',
                'currency_code' => 'Oslo Currency 3',
                'due_on' => '2026-12-16',
                'tax_amount' => 1860.00,
                'method_name' => 'transfer',
                'money_state' => 'partial'
            ]
        );
        RecruitmentAgencyCash::query()->updateOrCreate(
            ['reference_code' => 'Recruitment Agency cash 4 · Nolan Silva Yarrowdock · Yarrowdock'],
            [
                'reference_code' => 'Recruitment Agency cash 4 · Nolan Silva Yarrowdock · Yarrowdock',
                'currency_code' => 'Oslo Currency 4',
                'due_on' => '2026-12-17',
                'tax_amount' => 1884.00,
                'method_name' => 'credit',
                'money_state' => 'paid'
            ]
        );
        RecruitmentAgencyCrew::query()->updateOrCreate(
            ['badge_code' => 'Recruitment Agency crew 1 · Elena Horvat Yarrowdock · Yarrowdock'],
            [
                'badge_code' => 'Recruitment Agency crew 1 · Elena Horvat Yarrowdock · Yarrowdock',
                'emergency_name' => 'Elena Horvat Yarrowdock',
                'hourly_rate' => 1823.00,
                'hired_on' => '2026-12-14',
                'review_on' => '2026-12-14',
                'overtime_ok' => true
            ]
        );
        RecruitmentAgencyCrew::query()->updateOrCreate(
            ['badge_code' => 'Recruitment Agency crew 2 · Jonas Silva Yarrowdock · Yarrowdock'],
            [
                'badge_code' => 'Recruitment Agency crew 2 · Jonas Silva Yarrowdock · Yarrowdock',
                'emergency_name' => 'Jonas Silva Yarrowdock',
                'hourly_rate' => 1847.00,
                'hired_on' => '2026-12-15',
                'review_on' => '2026-12-15',
                'overtime_ok' => false
            ]
        );
        RecruitmentAgencyCrew::query()->updateOrCreate(
            ['badge_code' => 'Recruitment Agency crew 3 · Ines Horvat Yarrowdock · Yarrowdock'],
            [
                'badge_code' => 'Recruitment Agency crew 3 · Ines Horvat Yarrowdock · Yarrowdock',
                'emergency_name' => 'Ines Horvat Yarrowdock',
                'hourly_rate' => 1871.00,
                'hired_on' => '2026-12-16',
                'review_on' => '2026-12-16',
                'overtime_ok' => true
            ]
        );
        RecruitmentAgencyCrew::query()->updateOrCreate(
            ['badge_code' => 'Recruitment Agency crew 4 · Hugo Silva Yarrowdock · Yarrowdock'],
            [
                'badge_code' => 'Recruitment Agency crew 4 · Hugo Silva Yarrowdock · Yarrowdock',
                'emergency_name' => 'Hugo Silva Yarrowdock',
                'hourly_rate' => 1895.00,
                'hired_on' => '2026-12-17',
                'review_on' => '2026-12-17',
                'overtime_ok' => false
            ]
        );
        RecruitmentAgencySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Recruitment Agency supply 1 · Greta Horvat Yarrowdock · Yarrowdock'],
            [
                'warehouse_name' => 'Recruitment Agency supply 1 · Greta Horvat Yarrowdock · Yarrowdock',
                'supply_note' => 'Recruitment Agency supply 1 · Greta Horvat Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1834.00 NOK. It belongs on the Suppliers · Recruitment Agency book and is not reused by another application.',
                'tax_number' => 'Oslo Tax number 1',
                'pack_qty' => 42,
                'next_delivery' => '2026-12-14',
                'contract_until' => '2026-12-14'
            ]
        );
        RecruitmentAgencySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Recruitment Agency supply 2 · Luca Silva Yarrowdock · Yarrowdock'],
            [
                'warehouse_name' => 'Recruitment Agency supply 2 · Luca Silva Yarrowdock · Yarrowdock',
                'supply_note' => 'Recruitment Agency supply 2 · Luca Silva Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1858.00 NOK. It belongs on the Suppliers · Recruitment Agency book and is not reused by another application.',
                'tax_number' => 'Oslo Tax number 2',
                'pack_qty' => 47,
                'next_delivery' => '2026-12-15',
                'contract_until' => '2026-12-15'
            ]
        );
        RecruitmentAgencySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Recruitment Agency supply 3 · Freya Horvat Yarrowdock · Yarrowdock'],
            [
                'warehouse_name' => 'Recruitment Agency supply 3 · Freya Horvat Yarrowdock · Yarrowdock',
                'supply_note' => 'Recruitment Agency supply 3 · Freya Horvat Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1882.00 NOK. It belongs on the Suppliers · Recruitment Agency book and is not reused by another application.',
                'tax_number' => 'Oslo Tax number 3',
                'pack_qty' => 52,
                'next_delivery' => '2026-12-16',
                'contract_until' => '2026-12-16'
            ]
        );
        RecruitmentAgencySupply::query()->updateOrCreate(
            ['warehouse_name' => 'Recruitment Agency supply 4 · Mateo Silva Yarrowdock · Yarrowdock'],
            [
                'warehouse_name' => 'Recruitment Agency supply 4 · Mateo Silva Yarrowdock · Yarrowdock',
                'supply_note' => 'Recruitment Agency supply 4 · Mateo Silva Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1906.00 NOK. It belongs on the Suppliers · Recruitment Agency book and is not reused by another application.',
                'tax_number' => 'Oslo Tax number 4',
                'pack_qty' => 57,
                'next_delivery' => '2026-12-17',
                'contract_until' => '2026-12-17'
            ]
        );
        RecruitmentAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Recruitment Agency diary 1 · Clara Horvat Yarrowdock · Yarrowdock'],
            [
                'owner_name' => 'Recruitment Agency diary 1 · Clara Horvat Yarrowdock · Yarrowdock',
                'attachment_ref' => 'Oslo File reference 1',
                'minutes_spent' => 42,
                'cost_impact' => 1845.00,
                'next_step' => 'Oslo Next step 1',
                'diary_note' => 'Recruitment Agency diary 1 · Clara Horvat Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1845.00 NOK. It belongs on the Diary · Yarrowdock book and is not reused by another application.'
            ]
        );
        RecruitmentAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Recruitment Agency diary 2 · Soren Silva Yarrowdock · Yarrowdock'],
            [
                'owner_name' => 'Recruitment Agency diary 2 · Soren Silva Yarrowdock · Yarrowdock',
                'attachment_ref' => 'Oslo File reference 2',
                'minutes_spent' => 47,
                'cost_impact' => 1869.00,
                'next_step' => 'Oslo Next step 2',
                'diary_note' => 'Recruitment Agency diary 2 · Soren Silva Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1869.00 NOK. It belongs on the Diary · Yarrowdock book and is not reused by another application.'
            ]
        );
        RecruitmentAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Recruitment Agency diary 3 · Petra Horvat Yarrowdock · Yarrowdock'],
            [
                'owner_name' => 'Recruitment Agency diary 3 · Petra Horvat Yarrowdock · Yarrowdock',
                'attachment_ref' => 'Oslo File reference 3',
                'minutes_spent' => 52,
                'cost_impact' => 1893.00,
                'next_step' => 'Oslo Next step 3',
                'diary_note' => 'Recruitment Agency diary 3 · Petra Horvat Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1893.00 NOK. It belongs on the Diary · Yarrowdock book and is not reused by another application.'
            ]
        );
        RecruitmentAgencyDiary::query()->updateOrCreate(
            ['owner_name' => 'Recruitment Agency diary 4 · Nolan Silva Yarrowdock · Yarrowdock'],
            [
                'owner_name' => 'Recruitment Agency diary 4 · Nolan Silva Yarrowdock · Yarrowdock',
                'attachment_ref' => 'Oslo File reference 4',
                'minutes_spent' => 57,
                'cost_impact' => 1917.00,
                'next_step' => 'Oslo Next step 4',
                'diary_note' => 'Recruitment Agency diary 4 · Nolan Silva Yarrowdock · Yarrowdock is a local business row for Yarrowdock in Oslo, Norway. The amount on this row is 1917.00 NOK. It belongs on the Diary · Yarrowdock book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'recruitment-agency-open'],
            [
                'title' => 'How Yarrowdock opens Recruitment Agency',
                'excerpt' => 'In Oslo, Yarrowdock runs Recruitment Agency as the daily book of the desk, from the first quote to the paid invoice.',
                'body' => 'Yarrowdock in Oslo runs Recruitment Agency from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'recruitment-agency-monday'],
            [
                'title' => 'Recruitment Agency Monday checklist',
                'category' => 'local business',
                'body' => 'Open Recruitment Agency, then Money · Yarrowdock, then Diary · Yarrowdock. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
