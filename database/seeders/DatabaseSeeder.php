<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\FarmTrainingRecord;
use App\Models\FarmTrainingParty;
use App\Models\FarmTrainingCash;
use App\Models\FarmTrainingCrew;
use App\Models\FarmTrainingSupply;
use App\Models\FarmTrainingDiary;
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
                'name' => 'Sablepost Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6500000545',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@farm-training.test'],
            [
                'name' => 'Hana Tan Sablepost',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+65000005451',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@farm-training.test'],
            [
                'name' => 'Kenji Pham Sablepost',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+65000005452',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Sablepost',
            'legal_name' => 'Sablepost Farm Training',
            'tagline' => 'Farm Training in Singapore',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Singapore',
            'city' => 'Singapore',
            'currency' => 'SGD',
            'address' => '645 Orchard Road, Singapore, Singapore',
            'timezone' => 'Asia/Singapore',
            'locale' => 'en_SG',
            'company_phone' => '+6500000545',
            'company_email' => 'hello@farm-training.test',
            'whatsapp' => '6500000545',
            'service_area' => 'Singapore, Singapore',
            'tax_name' => 'GST',
            'tax_rate' => '9',
            'invoice_prefix' => 'SABL-0545',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                FarmTrainingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Training record 1 · Hana Tan Sablepost · Sablepost'],
            [
                'field_code' => 'Farm Training record 1 · Hana Tan Sablepost · Sablepost',
                'crop_name' => 'Hana Tan Sablepost',
                'field_note' => 'Farm Training record 1 · Hana Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 795.00 SGD. It belongs on the Farm Training book and is not reused by another application.',
                'owner_name' => 'Hana Tan Sablepost',
                'window_start' => '2026-12-06 08:15:00',
                'external_ref' => 'Singapore External reference 1'
            ]
        );
        FarmTrainingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Training record 2 · Kenji Pham Sablepost · Sablepost'],
            [
                'field_code' => 'Farm Training record 2 · Kenji Pham Sablepost · Sablepost',
                'crop_name' => 'Kenji Pham Sablepost',
                'field_note' => 'Farm Training record 2 · Kenji Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 819.00 SGD. It belongs on the Farm Training book and is not reused by another application.',
                'owner_name' => 'Kenji Pham Sablepost',
                'window_start' => '2026-12-07 09:15:00',
                'external_ref' => 'Singapore External reference 2'
            ]
        );
        FarmTrainingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Training record 3 · Mei Tan Sablepost · Sablepost'],
            [
                'field_code' => 'Farm Training record 3 · Mei Tan Sablepost · Sablepost',
                'crop_name' => 'Mei Tan Sablepost',
                'field_note' => 'Farm Training record 3 · Mei Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 843.00 SGD. It belongs on the Farm Training book and is not reused by another application.',
                'owner_name' => 'Mei Tan Sablepost',
                'window_start' => '2026-12-08 10:15:00',
                'external_ref' => 'Singapore External reference 3'
            ]
        );
        FarmTrainingRecord::query()->updateOrCreate(
            ['field_code' => 'Farm Training record 4 · Sora Pham Sablepost · Sablepost'],
            [
                'field_code' => 'Farm Training record 4 · Sora Pham Sablepost · Sablepost',
                'crop_name' => 'Sora Pham Sablepost',
                'field_note' => 'Farm Training record 4 · Sora Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 867.00 SGD. It belongs on the Farm Training book and is not reused by another application.',
                'owner_name' => 'Sora Pham Sablepost',
                'window_start' => '2026-12-09 11:15:00',
                'external_ref' => 'Singapore External reference 4'
            ]
        );
        FarmTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Training party 1 · Minh Tan Sablepost · Sablepost'],
            [
                'account_name' => 'Farm Training party 1 · Minh Tan Sablepost · Sablepost',
                'contact_name' => 'Minh Tan Sablepost',
                'account_note' => 'Farm Training party 1 · Minh Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 806.00 SGD. It belongs on the Accounts · Farm Training book and is not reused by another application.',
                'opened_on' => '2026-12-06',
                'handler_name' => 'Minh Tan Sablepost',
                'sequence_no' => 7
            ]
        );
        FarmTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Training party 2 · Aya Pham Sablepost · Sablepost'],
            [
                'account_name' => 'Farm Training party 2 · Aya Pham Sablepost · Sablepost',
                'contact_name' => 'Aya Pham Sablepost',
                'account_note' => 'Farm Training party 2 · Aya Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 830.00 SGD. It belongs on the Accounts · Farm Training book and is not reused by another application.',
                'opened_on' => '2026-12-07',
                'handler_name' => 'Aya Pham Sablepost',
                'sequence_no' => 12
            ]
        );
        FarmTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Training party 3 · Wei Tan Sablepost · Sablepost'],
            [
                'account_name' => 'Farm Training party 3 · Wei Tan Sablepost · Sablepost',
                'contact_name' => 'Wei Tan Sablepost',
                'account_note' => 'Farm Training party 3 · Wei Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 854.00 SGD. It belongs on the Accounts · Farm Training book and is not reused by another application.',
                'opened_on' => '2026-12-08',
                'handler_name' => 'Wei Tan Sablepost',
                'sequence_no' => 17
            ]
        );
        FarmTrainingParty::query()->updateOrCreate(
            ['account_name' => 'Farm Training party 4 · Haruto Pham Sablepost · Sablepost'],
            [
                'account_name' => 'Farm Training party 4 · Haruto Pham Sablepost · Sablepost',
                'contact_name' => 'Haruto Pham Sablepost',
                'account_note' => 'Farm Training party 4 · Haruto Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 878.00 SGD. It belongs on the Accounts · Farm Training book and is not reused by another application.',
                'opened_on' => '2026-12-09',
                'handler_name' => 'Haruto Pham Sablepost',
                'sequence_no' => 22
            ]
        );
        FarmTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Training cash 1 · Linh Tan Sablepost · Sablepost'],
            [
                'money_title' => 'Farm Training cash 1 · Linh Tan Sablepost · Sablepost',
                'issued_on' => '2026-12-06',
                'tax_amount' => 817.00,
                'currency_code' => 'Singapore Currency 1',
                'late_fee' => 817.00,
                'approved_flag' => true
            ]
        );
        FarmTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Training cash 2 · Jiwoo Pham Sablepost · Sablepost'],
            [
                'money_title' => 'Farm Training cash 2 · Jiwoo Pham Sablepost · Sablepost',
                'issued_on' => '2026-12-07',
                'tax_amount' => 841.00,
                'currency_code' => 'Singapore Currency 2',
                'late_fee' => 841.00,
                'approved_flag' => false
            ]
        );
        FarmTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Training cash 3 · An Tan Sablepost · Sablepost'],
            [
                'money_title' => 'Farm Training cash 3 · An Tan Sablepost · Sablepost',
                'issued_on' => '2026-12-08',
                'tax_amount' => 865.00,
                'currency_code' => 'Singapore Currency 3',
                'late_fee' => 865.00,
                'approved_flag' => true
            ]
        );
        FarmTrainingCash::query()->updateOrCreate(
            ['money_title' => 'Farm Training cash 4 · Riku Pham Sablepost · Sablepost'],
            [
                'money_title' => 'Farm Training cash 4 · Riku Pham Sablepost · Sablepost',
                'issued_on' => '2026-12-09',
                'tax_amount' => 889.00,
                'currency_code' => 'Singapore Currency 4',
                'late_fee' => 889.00,
                'approved_flag' => false
            ]
        );
        FarmTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Training crew 1 · Hana Tan Sablepost · Sablepost'],
            [
                'crew_name' => 'Farm Training crew 1 · Hana Tan Sablepost · Sablepost',
                'shift_name' => 'open',
                'active_crew' => true,
                'review_on' => '2026-12-06',
                'crew_note' => 'Farm Training crew 1 · Hana Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 828.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'emergency_name' => 'Hana Tan Sablepost'
            ]
        );
        FarmTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Training crew 2 · Kenji Pham Sablepost · Sablepost'],
            [
                'crew_name' => 'Farm Training crew 2 · Kenji Pham Sablepost · Sablepost',
                'shift_name' => 'mid',
                'active_crew' => false,
                'review_on' => '2026-12-07',
                'crew_note' => 'Farm Training crew 2 · Kenji Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 852.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'emergency_name' => 'Kenji Pham Sablepost'
            ]
        );
        FarmTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Training crew 3 · Mei Tan Sablepost · Sablepost'],
            [
                'crew_name' => 'Farm Training crew 3 · Mei Tan Sablepost · Sablepost',
                'shift_name' => 'close',
                'active_crew' => true,
                'review_on' => '2026-12-08',
                'crew_note' => 'Farm Training crew 3 · Mei Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 876.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'emergency_name' => 'Mei Tan Sablepost'
            ]
        );
        FarmTrainingCrew::query()->updateOrCreate(
            ['crew_name' => 'Farm Training crew 4 · Sora Pham Sablepost · Sablepost'],
            [
                'crew_name' => 'Farm Training crew 4 · Sora Pham Sablepost · Sablepost',
                'shift_name' => 'night',
                'active_crew' => false,
                'review_on' => '2026-12-09',
                'crew_note' => 'Farm Training crew 4 · Sora Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 900.00 SGD. It belongs on the Crew · Singapore book and is not reused by another application.',
                'emergency_name' => 'Sora Pham Sablepost'
            ]
        );
        FarmTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Training supply 1 · Minh Tan Sablepost · Sablepost'],
            [
                'supplier_name' => 'Farm Training supply 1 · Minh Tan Sablepost · Sablepost',
                'pack_qty' => 7,
                'last_cost' => 839.00,
                'next_delivery' => '2026-12-06',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        FarmTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Training supply 2 · Aya Pham Sablepost · Sablepost'],
            [
                'supplier_name' => 'Farm Training supply 2 · Aya Pham Sablepost · Sablepost',
                'pack_qty' => 12,
                'last_cost' => 863.00,
                'next_delivery' => '2026-12-07',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        FarmTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Training supply 3 · Wei Tan Sablepost · Sablepost'],
            [
                'supplier_name' => 'Farm Training supply 3 · Wei Tan Sablepost · Sablepost',
                'pack_qty' => 17,
                'last_cost' => 887.00,
                'next_delivery' => '2026-12-08',
                'preferred' => true,
                'quality_ok' => true
            ]
        );
        FarmTrainingSupply::query()->updateOrCreate(
            ['supplier_name' => 'Farm Training supply 4 · Haruto Pham Sablepost · Sablepost'],
            [
                'supplier_name' => 'Farm Training supply 4 · Haruto Pham Sablepost · Sablepost',
                'pack_qty' => 22,
                'last_cost' => 911.00,
                'next_delivery' => '2026-12-09',
                'preferred' => false,
                'quality_ok' => false
            ]
        );
        FarmTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Training diary 1 · Linh Tan Sablepost · Sablepost'],
            [
                'entry_title' => 'Farm Training diary 1 · Linh Tan Sablepost · Sablepost',
                'owner_name' => 'Linh Tan Sablepost',
                'follow_up_on' => '2026-12-06',
                'closed_flag' => true,
                'severity' => 'info',
                'diary_note' => 'Farm Training diary 1 · Linh Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 850.00 SGD. It belongs on the Diary · Sablepost book and is not reused by another application.'
            ]
        );
        FarmTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Training diary 2 · Jiwoo Pham Sablepost · Sablepost'],
            [
                'entry_title' => 'Farm Training diary 2 · Jiwoo Pham Sablepost · Sablepost',
                'owner_name' => 'Jiwoo Pham Sablepost',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => false,
                'severity' => 'watch',
                'diary_note' => 'Farm Training diary 2 · Jiwoo Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 874.00 SGD. It belongs on the Diary · Sablepost book and is not reused by another application.'
            ]
        );
        FarmTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Training diary 3 · An Tan Sablepost · Sablepost'],
            [
                'entry_title' => 'Farm Training diary 3 · An Tan Sablepost · Sablepost',
                'owner_name' => 'An Tan Sablepost',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => true,
                'severity' => 'act',
                'diary_note' => 'Farm Training diary 3 · An Tan Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 898.00 SGD. It belongs on the Diary · Sablepost book and is not reused by another application.'
            ]
        );
        FarmTrainingDiary::query()->updateOrCreate(
            ['entry_title' => 'Farm Training diary 4 · Riku Pham Sablepost · Sablepost'],
            [
                'entry_title' => 'Farm Training diary 4 · Riku Pham Sablepost · Sablepost',
                'owner_name' => 'Riku Pham Sablepost',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => false,
                'severity' => 'stop',
                'diary_note' => 'Farm Training diary 4 · Riku Pham Sablepost · Sablepost is a agriculture row for Sablepost in Singapore, Singapore. The amount on this row is 922.00 SGD. It belongs on the Diary · Sablepost book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'farm-training-open'],
            [
                'title' => 'How Sablepost opens Farm Training',
                'excerpt' => 'Farm Training is the operating desk Sablepost uses in Singapore for agriculture work: customers, stock, money, and the people on the farm.',
                'body' => 'Sablepost in Singapore runs Farm Training from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'farm-training-monday'],
            [
                'title' => 'Farm Training Monday checklist',
                'category' => 'agriculture',
                'body' => 'Open Farm Training, then Money · Sablepost, then Diary · Sablepost. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
