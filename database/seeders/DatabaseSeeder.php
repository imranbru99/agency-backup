<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyBackupRecord;
use App\Models\AgencyBackupParty;
use App\Models\AgencyBackupCash;
use App\Models\AgencyBackupCrew;
use App\Models\AgencyBackupSupply;
use App\Models\AgencyBackupDiary;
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
                'name' => 'Civicfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+9000000668',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-backup.test'],
            [
                'name' => 'Omar Khan Civicfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+90000006681',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-backup.test'],
            [
                'name' => 'Layla Nasser Civicfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+90000006682',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Civicfield',
            'legal_name' => 'Civicfield Agency Backup',
            'tagline' => 'Agency Backup in Istanbul',
            'brand_color' => '#334155',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Turkey',
            'city' => 'Istanbul',
            'currency' => 'TRY',
            'address' => '768 Istiklal Caddesi, Istanbul, Turkey',
            'timezone' => 'Europe/Istanbul',
            'locale' => 'tr_TR',
            'company_phone' => '+9000000668',
            'company_email' => 'hello@agency-backup.test',
            'whatsapp' => '9000000668',
            'service_area' => 'Istanbul, Turkey',
            'tax_name' => 'KDV',
            'tax_rate' => '20',
            'invoice_prefix' => 'CIVI-0668',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyBackupRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Backup record 1 · Omar Khan Civicfield · Civicfield'],
            [
                'matter_code' => 'Agency Backup record 1 · Omar Khan Civicfield · Civicfield',
                'opened_on' => '2026-12-21',
                'hours_logged' => 3132.00,
                'matter_note' => 'Agency Backup record 1 · Omar Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3132.00 TRY. It belongs on the Agency Backup book and is not reused by another application.',
                'approved_flag' => true,
                'sequence_no' => 40
            ]
        );
        AgencyBackupRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Backup record 2 · Layla Nasser Civicfield · Civicfield'],
            [
                'matter_code' => 'Agency Backup record 2 · Layla Nasser Civicfield · Civicfield',
                'opened_on' => '2026-12-22',
                'hours_logged' => 3156.00,
                'matter_note' => 'Agency Backup record 2 · Layla Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3156.00 TRY. It belongs on the Agency Backup book and is not reused by another application.',
                'approved_flag' => false,
                'sequence_no' => 45
            ]
        );
        AgencyBackupRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Backup record 3 · Hassan Khan Civicfield · Civicfield'],
            [
                'matter_code' => 'Agency Backup record 3 · Hassan Khan Civicfield · Civicfield',
                'opened_on' => '2026-12-23',
                'hours_logged' => 3180.00,
                'matter_note' => 'Agency Backup record 3 · Hassan Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3180.00 TRY. It belongs on the Agency Backup book and is not reused by another application.',
                'approved_flag' => true,
                'sequence_no' => 50
            ]
        );
        AgencyBackupRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Backup record 4 · Yara Nasser Civicfield · Civicfield'],
            [
                'matter_code' => 'Agency Backup record 4 · Yara Nasser Civicfield · Civicfield',
                'opened_on' => '2026-12-24',
                'hours_logged' => 3204.00,
                'matter_note' => 'Agency Backup record 4 · Yara Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3204.00 TRY. It belongs on the Agency Backup book and is not reused by another application.',
                'approved_flag' => false,
                'sequence_no' => 55
            ]
        );
        AgencyBackupParty::query()->updateOrCreate(
            ['account_name' => 'Agency Backup party 1 · Karim Khan Civicfield · Civicfield'],
            [
                'account_name' => 'Agency Backup party 1 · Karim Khan Civicfield · Civicfield',
                'contact_name' => 'Karim Khan Civicfield',
                'owner_name' => 'Karim Khan Civicfield',
                'channel_name' => 'Karim Khan Civicfield',
                'money_amount' => 3143.00,
                'sequence_no' => 40
            ]
        );
        AgencyBackupParty::query()->updateOrCreate(
            ['account_name' => 'Agency Backup party 2 · Hiba Nasser Civicfield · Civicfield'],
            [
                'account_name' => 'Agency Backup party 2 · Hiba Nasser Civicfield · Civicfield',
                'contact_name' => 'Hiba Nasser Civicfield',
                'owner_name' => 'Hiba Nasser Civicfield',
                'channel_name' => 'Hiba Nasser Civicfield',
                'money_amount' => 3167.00,
                'sequence_no' => 45
            ]
        );
        AgencyBackupParty::query()->updateOrCreate(
            ['account_name' => 'Agency Backup party 3 · Samir Khan Civicfield · Civicfield'],
            [
                'account_name' => 'Agency Backup party 3 · Samir Khan Civicfield · Civicfield',
                'contact_name' => 'Samir Khan Civicfield',
                'owner_name' => 'Samir Khan Civicfield',
                'channel_name' => 'Samir Khan Civicfield',
                'money_amount' => 3191.00,
                'sequence_no' => 50
            ]
        );
        AgencyBackupParty::query()->updateOrCreate(
            ['account_name' => 'Agency Backup party 4 · Dina Nasser Civicfield · Civicfield'],
            [
                'account_name' => 'Agency Backup party 4 · Dina Nasser Civicfield · Civicfield',
                'contact_name' => 'Dina Nasser Civicfield',
                'owner_name' => 'Dina Nasser Civicfield',
                'channel_name' => 'Dina Nasser Civicfield',
                'money_amount' => 3215.00,
                'sequence_no' => 55
            ]
        );
        AgencyBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Backup cash 1 · Rashid Khan Civicfield · Civicfield'],
            [
                'payer_name' => 'Agency Backup cash 1 · Rashid Khan Civicfield · Civicfield',
                'issued_on' => '2026-12-21',
                'method_name' => 'cash',
                'money_state' => 'draft',
                'reference_code' => 'Istanbul Reference 1',
                'receipt_sent' => true
            ]
        );
        AgencyBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Backup cash 2 · Salma Nasser Civicfield · Civicfield'],
            [
                'payer_name' => 'Agency Backup cash 2 · Salma Nasser Civicfield · Civicfield',
                'issued_on' => '2026-12-22',
                'method_name' => 'card',
                'money_state' => 'sent',
                'reference_code' => 'Istanbul Reference 2',
                'receipt_sent' => false
            ]
        );
        AgencyBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Backup cash 3 · Farid Khan Civicfield · Civicfield'],
            [
                'payer_name' => 'Agency Backup cash 3 · Farid Khan Civicfield · Civicfield',
                'issued_on' => '2026-12-23',
                'method_name' => 'transfer',
                'money_state' => 'partial',
                'reference_code' => 'Istanbul Reference 3',
                'receipt_sent' => true
            ]
        );
        AgencyBackupCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Backup cash 4 · Amira Nasser Civicfield · Civicfield'],
            [
                'payer_name' => 'Agency Backup cash 4 · Amira Nasser Civicfield · Civicfield',
                'issued_on' => '2026-12-24',
                'method_name' => 'credit',
                'money_state' => 'paid',
                'reference_code' => 'Istanbul Reference 4',
                'receipt_sent' => false
            ]
        );
        AgencyBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Backup crew 1 · Omar Khan Civicfield · Civicfield'],
            [
                'role_title' => 'Agency Backup crew 1 · Omar Khan Civicfield · Civicfield',
                'hourly_rate' => 3165.00,
                'phone_no' => 'Istanbul Phone 1',
                'hired_on' => '2026-12-21',
                'hours_week' => 40,
                'crew_note' => 'Agency Backup crew 1 · Omar Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3165.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        AgencyBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Backup crew 2 · Layla Nasser Civicfield · Civicfield'],
            [
                'role_title' => 'Agency Backup crew 2 · Layla Nasser Civicfield · Civicfield',
                'hourly_rate' => 3189.00,
                'phone_no' => 'Istanbul Phone 2',
                'hired_on' => '2026-12-22',
                'hours_week' => 45,
                'crew_note' => 'Agency Backup crew 2 · Layla Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3189.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        AgencyBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Backup crew 3 · Hassan Khan Civicfield · Civicfield'],
            [
                'role_title' => 'Agency Backup crew 3 · Hassan Khan Civicfield · Civicfield',
                'hourly_rate' => 3213.00,
                'phone_no' => 'Istanbul Phone 3',
                'hired_on' => '2026-12-23',
                'hours_week' => 50,
                'crew_note' => 'Agency Backup crew 3 · Hassan Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3213.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        AgencyBackupCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Backup crew 4 · Yara Nasser Civicfield · Civicfield'],
            [
                'role_title' => 'Agency Backup crew 4 · Yara Nasser Civicfield · Civicfield',
                'hourly_rate' => 3237.00,
                'phone_no' => 'Istanbul Phone 4',
                'hired_on' => '2026-12-24',
                'hours_week' => 55,
                'crew_note' => 'Agency Backup crew 4 · Yara Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3237.00 TRY. It belongs on the Crew · Istanbul book and is not reused by another application.'
            ]
        );
        AgencyBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Backup supply 1 · Karim Khan Civicfield · Civicfield'],
            [
                'item_name' => 'Agency Backup supply 1 · Karim Khan Civicfield · Civicfield',
                'pack_qty' => 40,
                'last_cost' => 3176.00,
                'min_order' => 40,
                'quality_ok' => true,
                'tax_number' => 'Istanbul Tax number 1'
            ]
        );
        AgencyBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Backup supply 2 · Hiba Nasser Civicfield · Civicfield'],
            [
                'item_name' => 'Agency Backup supply 2 · Hiba Nasser Civicfield · Civicfield',
                'pack_qty' => 45,
                'last_cost' => 3200.00,
                'min_order' => 45,
                'quality_ok' => false,
                'tax_number' => 'Istanbul Tax number 2'
            ]
        );
        AgencyBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Backup supply 3 · Samir Khan Civicfield · Civicfield'],
            [
                'item_name' => 'Agency Backup supply 3 · Samir Khan Civicfield · Civicfield',
                'pack_qty' => 50,
                'last_cost' => 3224.00,
                'min_order' => 50,
                'quality_ok' => true,
                'tax_number' => 'Istanbul Tax number 3'
            ]
        );
        AgencyBackupSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Backup supply 4 · Dina Nasser Civicfield · Civicfield'],
            [
                'item_name' => 'Agency Backup supply 4 · Dina Nasser Civicfield · Civicfield',
                'pack_qty' => 55,
                'last_cost' => 3248.00,
                'min_order' => 55,
                'quality_ok' => false,
                'tax_number' => 'Istanbul Tax number 4'
            ]
        );
        AgencyBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Backup diary 1 · Rashid Khan Civicfield · Civicfield'],
            [
                'owner_name' => 'Agency Backup diary 1 · Rashid Khan Civicfield · Civicfield',
                'follow_up_on' => '2026-12-21',
                'attachment_ref' => 'Istanbul File reference 1',
                'minutes_spent' => 40,
                'diary_note' => 'Agency Backup diary 1 · Rashid Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3187.00 TRY. It belongs on the Diary · Civicfield book and is not reused by another application.',
                'happened_on' => '2026-12-21'
            ]
        );
        AgencyBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Backup diary 2 · Salma Nasser Civicfield · Civicfield'],
            [
                'owner_name' => 'Agency Backup diary 2 · Salma Nasser Civicfield · Civicfield',
                'follow_up_on' => '2026-12-22',
                'attachment_ref' => 'Istanbul File reference 2',
                'minutes_spent' => 45,
                'diary_note' => 'Agency Backup diary 2 · Salma Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3211.00 TRY. It belongs on the Diary · Civicfield book and is not reused by another application.',
                'happened_on' => '2026-12-22'
            ]
        );
        AgencyBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Backup diary 3 · Farid Khan Civicfield · Civicfield'],
            [
                'owner_name' => 'Agency Backup diary 3 · Farid Khan Civicfield · Civicfield',
                'follow_up_on' => '2026-12-23',
                'attachment_ref' => 'Istanbul File reference 3',
                'minutes_spent' => 50,
                'diary_note' => 'Agency Backup diary 3 · Farid Khan Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3235.00 TRY. It belongs on the Diary · Civicfield book and is not reused by another application.',
                'happened_on' => '2026-12-23'
            ]
        );
        AgencyBackupDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Backup diary 4 · Amira Nasser Civicfield · Civicfield'],
            [
                'owner_name' => 'Agency Backup diary 4 · Amira Nasser Civicfield · Civicfield',
                'follow_up_on' => '2026-12-24',
                'attachment_ref' => 'Istanbul File reference 4',
                'minutes_spent' => 55,
                'diary_note' => 'Agency Backup diary 4 · Amira Nasser Civicfield · Civicfield is a professional services row for Civicfield in Istanbul, Turkey. The amount on this row is 3259.00 TRY. It belongs on the Diary · Civicfield book and is not reused by another application.',
                'happened_on' => '2026-12-24'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-backup-open'],
            [
                'title' => 'How Civicfield opens Agency Backup',
                'excerpt' => 'Agency Backup at Civicfield is how a Istanbul office opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Civicfield in Istanbul runs Agency Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-backup-monday'],
            [
                'title' => 'Agency Backup Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Backup, then Money · Civicfield, then Diary · Civicfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
