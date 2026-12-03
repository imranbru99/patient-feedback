<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\PatientFeedbackRecord;
use App\Models\PatientFeedbackParty;
use App\Models\PatientFeedbackCash;
use App\Models\PatientFeedbackCrew;
use App\Models\PatientFeedbackSupply;
use App\Models\PatientFeedbackDiary;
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
                'name' => 'Umberyard Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4600000297',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@patient-feedback.test'],
            [
                'name' => 'Elena Vogel Umberyard',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+46000002971',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@patient-feedback.test'],
            [
                'name' => 'Jonas Novak Umberyard',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+46000002972',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Umberyard',
            'legal_name' => 'Umberyard Patient Feedback',
            'tagline' => 'Patient Feedback in Stockholm',
            'brand_color' => '#6d28d9',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Sweden',
            'city' => 'Stockholm',
            'currency' => 'SEK',
            'address' => '397 Drottninggatan, Stockholm, Sweden',
            'timezone' => 'Europe/Stockholm',
            'locale' => 'sv_SE',
            'company_phone' => '+4600000297',
            'company_email' => 'hello@patient-feedback.test',
            'whatsapp' => '4600000297',
            'service_area' => 'Stockholm, Sweden',
            'tax_name' => 'Moms',
            'tax_rate' => '25',
            'invoice_prefix' => 'UMBE-0297',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                PatientFeedbackRecord::query()->updateOrCreate(
            ['chart_no' => 'Patient Feedback record 1 · Elena Vogel Umberyard · Umberyard'],
            [
                'chart_no' => 'Patient Feedback record 1 · Elena Vogel Umberyard · Umberyard',
                'clinician_name' => 'Elena Vogel Umberyard',
                'follow_up_on' => '2026-12-01',
                'fee_amount' => 883.00,
                'priority_band' => 'low',
                'renewal_on' => '2026-12-01'
            ]
        );
        PatientFeedbackRecord::query()->updateOrCreate(
            ['chart_no' => 'Patient Feedback record 2 · Jonas Novak Umberyard · Umberyard'],
            [
                'chart_no' => 'Patient Feedback record 2 · Jonas Novak Umberyard · Umberyard',
                'clinician_name' => 'Jonas Novak Umberyard',
                'follow_up_on' => '2026-12-02',
                'fee_amount' => 907.00,
                'priority_band' => 'normal',
                'renewal_on' => '2026-12-02'
            ]
        );
        PatientFeedbackRecord::query()->updateOrCreate(
            ['chart_no' => 'Patient Feedback record 3 · Ines Vogel Umberyard · Umberyard'],
            [
                'chart_no' => 'Patient Feedback record 3 · Ines Vogel Umberyard · Umberyard',
                'clinician_name' => 'Ines Vogel Umberyard',
                'follow_up_on' => '2026-12-03',
                'fee_amount' => 931.00,
                'priority_band' => 'high',
                'renewal_on' => '2026-12-03'
            ]
        );
        PatientFeedbackRecord::query()->updateOrCreate(
            ['chart_no' => 'Patient Feedback record 4 · Hugo Novak Umberyard · Umberyard'],
            [
                'chart_no' => 'Patient Feedback record 4 · Hugo Novak Umberyard · Umberyard',
                'clinician_name' => 'Hugo Novak Umberyard',
                'follow_up_on' => '2026-12-04',
                'fee_amount' => 955.00,
                'priority_band' => 'urgent',
                'renewal_on' => '2026-12-04'
            ]
        );
        PatientFeedbackParty::query()->updateOrCreate(
            ['patient_name' => 'Patient Feedback party 1 · Greta Vogel Umberyard · Umberyard'],
            [
                'patient_name' => 'Patient Feedback party 1 · Greta Vogel Umberyard · Umberyard',
                'chart_no' => 'Stockholm Chart 1',
                'visit_count' => 29,
                'balance_due' => 894.00,
                'open_balance' => 894.00,
                'sequence_no' => 29
            ]
        );
        PatientFeedbackParty::query()->updateOrCreate(
            ['patient_name' => 'Patient Feedback party 2 · Luca Novak Umberyard · Umberyard'],
            [
                'patient_name' => 'Patient Feedback party 2 · Luca Novak Umberyard · Umberyard',
                'chart_no' => 'Stockholm Chart 2',
                'visit_count' => 34,
                'balance_due' => 918.00,
                'open_balance' => 918.00,
                'sequence_no' => 34
            ]
        );
        PatientFeedbackParty::query()->updateOrCreate(
            ['patient_name' => 'Patient Feedback party 3 · Freya Vogel Umberyard · Umberyard'],
            [
                'patient_name' => 'Patient Feedback party 3 · Freya Vogel Umberyard · Umberyard',
                'chart_no' => 'Stockholm Chart 3',
                'visit_count' => 39,
                'balance_due' => 942.00,
                'open_balance' => 942.00,
                'sequence_no' => 39
            ]
        );
        PatientFeedbackParty::query()->updateOrCreate(
            ['patient_name' => 'Patient Feedback party 4 · Mateo Novak Umberyard · Umberyard'],
            [
                'patient_name' => 'Patient Feedback party 4 · Mateo Novak Umberyard · Umberyard',
                'chart_no' => 'Stockholm Chart 4',
                'visit_count' => 44,
                'balance_due' => 966.00,
                'open_balance' => 966.00,
                'sequence_no' => 44
            ]
        );
        PatientFeedbackCash::query()->updateOrCreate(
            ['reference_code' => 'Patient Feedback cash 1 · Clara Vogel Umberyard · Umberyard'],
            [
                'reference_code' => 'Patient Feedback cash 1 · Clara Vogel Umberyard · Umberyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-01',
                'due_on' => '2026-12-01',
                'paid_amount' => 905.00,
                'method_name' => 'cash'
            ]
        );
        PatientFeedbackCash::query()->updateOrCreate(
            ['reference_code' => 'Patient Feedback cash 2 · Soren Novak Umberyard · Umberyard'],
            [
                'reference_code' => 'Patient Feedback cash 2 · Soren Novak Umberyard · Umberyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-02',
                'due_on' => '2026-12-02',
                'paid_amount' => 929.00,
                'method_name' => 'card'
            ]
        );
        PatientFeedbackCash::query()->updateOrCreate(
            ['reference_code' => 'Patient Feedback cash 3 · Petra Vogel Umberyard · Umberyard'],
            [
                'reference_code' => 'Patient Feedback cash 3 · Petra Vogel Umberyard · Umberyard',
                'approved_flag' => true,
                'issued_on' => '2026-12-03',
                'due_on' => '2026-12-03',
                'paid_amount' => 953.00,
                'method_name' => 'transfer'
            ]
        );
        PatientFeedbackCash::query()->updateOrCreate(
            ['reference_code' => 'Patient Feedback cash 4 · Nolan Novak Umberyard · Umberyard'],
            [
                'reference_code' => 'Patient Feedback cash 4 · Nolan Novak Umberyard · Umberyard',
                'approved_flag' => false,
                'issued_on' => '2026-12-04',
                'due_on' => '2026-12-04',
                'paid_amount' => 977.00,
                'method_name' => 'credit'
            ]
        );
        PatientFeedbackCrew::query()->updateOrCreate(
            ['emergency_name' => 'Patient Feedback crew 1 · Elena Vogel Umberyard · Umberyard'],
            [
                'emergency_name' => 'Patient Feedback crew 1 · Elena Vogel Umberyard · Umberyard',
                'language_name' => 'Elena Vogel Umberyard',
                'shift_name' => 'open',
                'hourly_rate' => 916.00,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        PatientFeedbackCrew::query()->updateOrCreate(
            ['emergency_name' => 'Patient Feedback crew 2 · Jonas Novak Umberyard · Umberyard'],
            [
                'emergency_name' => 'Patient Feedback crew 2 · Jonas Novak Umberyard · Umberyard',
                'language_name' => 'Jonas Novak Umberyard',
                'shift_name' => 'mid',
                'hourly_rate' => 940.00,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        PatientFeedbackCrew::query()->updateOrCreate(
            ['emergency_name' => 'Patient Feedback crew 3 · Ines Vogel Umberyard · Umberyard'],
            [
                'emergency_name' => 'Patient Feedback crew 3 · Ines Vogel Umberyard · Umberyard',
                'language_name' => 'Ines Vogel Umberyard',
                'shift_name' => 'close',
                'hourly_rate' => 964.00,
                'active_crew' => true,
                'overtime_ok' => true
            ]
        );
        PatientFeedbackCrew::query()->updateOrCreate(
            ['emergency_name' => 'Patient Feedback crew 4 · Hugo Novak Umberyard · Umberyard'],
            [
                'emergency_name' => 'Patient Feedback crew 4 · Hugo Novak Umberyard · Umberyard',
                'language_name' => 'Hugo Novak Umberyard',
                'shift_name' => 'night',
                'hourly_rate' => 988.00,
                'active_crew' => false,
                'overtime_ok' => false
            ]
        );
        PatientFeedbackSupply::query()->updateOrCreate(
            ['sku_code' => 'Patient Feedback supply 1 · Greta Vogel Umberyard · Umberyard'],
            [
                'sku_code' => 'Patient Feedback supply 1 · Greta Vogel Umberyard · Umberyard',
                'last_cost' => 927.00,
                'lead_days' => 29,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 1'
            ]
        );
        PatientFeedbackSupply::query()->updateOrCreate(
            ['sku_code' => 'Patient Feedback supply 2 · Luca Novak Umberyard · Umberyard'],
            [
                'sku_code' => 'Patient Feedback supply 2 · Luca Novak Umberyard · Umberyard',
                'last_cost' => 951.00,
                'lead_days' => 34,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 2'
            ]
        );
        PatientFeedbackSupply::query()->updateOrCreate(
            ['sku_code' => 'Patient Feedback supply 3 · Freya Vogel Umberyard · Umberyard'],
            [
                'sku_code' => 'Patient Feedback supply 3 · Freya Vogel Umberyard · Umberyard',
                'last_cost' => 975.00,
                'lead_days' => 39,
                'preferred' => true,
                'quality_ok' => true,
                'tax_number' => 'Stockholm Tax number 3'
            ]
        );
        PatientFeedbackSupply::query()->updateOrCreate(
            ['sku_code' => 'Patient Feedback supply 4 · Mateo Novak Umberyard · Umberyard'],
            [
                'sku_code' => 'Patient Feedback supply 4 · Mateo Novak Umberyard · Umberyard',
                'last_cost' => 999.00,
                'lead_days' => 44,
                'preferred' => false,
                'quality_ok' => false,
                'tax_number' => 'Stockholm Tax number 4'
            ]
        );
        PatientFeedbackDiary::query()->updateOrCreate(
            ['location_name' => 'Patient Feedback diary 1 · Clara Vogel Umberyard · Umberyard'],
            [
                'location_name' => 'Patient Feedback diary 1 · Clara Vogel Umberyard · Umberyard',
                'closed_flag' => true,
                'attachment_ref' => 'Stockholm File reference 1',
                'minutes_spent' => 29,
                'diary_note' => 'Patient Feedback diary 1 · Clara Vogel Umberyard · Umberyard is a healthcare row for Umberyard in Stockholm, Sweden. The amount on this row is 938.00 SEK. It belongs on the Diary · Umberyard book and is not reused by another application.',
                'happened_at' => '2026-12-01 08:15:00'
            ]
        );
        PatientFeedbackDiary::query()->updateOrCreate(
            ['location_name' => 'Patient Feedback diary 2 · Soren Novak Umberyard · Umberyard'],
            [
                'location_name' => 'Patient Feedback diary 2 · Soren Novak Umberyard · Umberyard',
                'closed_flag' => false,
                'attachment_ref' => 'Stockholm File reference 2',
                'minutes_spent' => 34,
                'diary_note' => 'Patient Feedback diary 2 · Soren Novak Umberyard · Umberyard is a healthcare row for Umberyard in Stockholm, Sweden. The amount on this row is 962.00 SEK. It belongs on the Diary · Umberyard book and is not reused by another application.',
                'happened_at' => '2026-12-02 09:15:00'
            ]
        );
        PatientFeedbackDiary::query()->updateOrCreate(
            ['location_name' => 'Patient Feedback diary 3 · Petra Vogel Umberyard · Umberyard'],
            [
                'location_name' => 'Patient Feedback diary 3 · Petra Vogel Umberyard · Umberyard',
                'closed_flag' => true,
                'attachment_ref' => 'Stockholm File reference 3',
                'minutes_spent' => 39,
                'diary_note' => 'Patient Feedback diary 3 · Petra Vogel Umberyard · Umberyard is a healthcare row for Umberyard in Stockholm, Sweden. The amount on this row is 986.00 SEK. It belongs on the Diary · Umberyard book and is not reused by another application.',
                'happened_at' => '2026-12-03 10:15:00'
            ]
        );
        PatientFeedbackDiary::query()->updateOrCreate(
            ['location_name' => 'Patient Feedback diary 4 · Nolan Novak Umberyard · Umberyard'],
            [
                'location_name' => 'Patient Feedback diary 4 · Nolan Novak Umberyard · Umberyard',
                'closed_flag' => false,
                'attachment_ref' => 'Stockholm File reference 4',
                'minutes_spent' => 44,
                'diary_note' => 'Patient Feedback diary 4 · Nolan Novak Umberyard · Umberyard is a healthcare row for Umberyard in Stockholm, Sweden. The amount on this row is 1010.00 SEK. It belongs on the Diary · Umberyard book and is not reused by another application.',
                'happened_at' => '2026-12-04 11:15:00'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'patient-feedback-open'],
            [
                'title' => 'How Umberyard opens Patient Feedback',
                'excerpt' => 'Patient Feedback is the operating desk Umberyard uses in Stockholm for healthcare work: customers, stock, money, and the people on the clinic.',
                'body' => 'Umberyard in Stockholm runs Patient Feedback from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'patient-feedback-monday'],
            [
                'title' => 'Patient Feedback Monday checklist',
                'category' => 'healthcare',
                'body' => 'Open Patient Feedback, then Money · Umberyard, then Diary · Umberyard. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
