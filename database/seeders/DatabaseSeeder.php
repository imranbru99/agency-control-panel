<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\AgencyControlPanelRecord;
use App\Models\AgencyControlPanelParty;
use App\Models\AgencyControlPanelCash;
use App\Models\AgencyControlPanelCrew;
use App\Models\AgencyControlPanelSupply;
use App\Models\AgencyControlPanelDiary;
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
                'name' => 'Boldfield Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4700000666',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@agency-control-panel.test'],
            [
                'name' => 'Elena Rossi Boldfield',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+47000006661',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@agency-control-panel.test'],
            [
                'name' => 'Jonas Berg Boldfield',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+47000006662',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Boldfield',
            'legal_name' => 'Boldfield Agency Control Panel',
            'tagline' => 'Agency Control Panel in Oslo',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Norway',
            'city' => 'Oslo',
            'currency' => 'NOK',
            'address' => '766 Karl Johans gate, Oslo, Norway',
            'timezone' => 'Europe/Oslo',
            'locale' => 'nb_NO',
            'company_phone' => '+4700000666',
            'company_email' => 'hello@agency-control-panel.test',
            'whatsapp' => '4700000666',
            'service_area' => 'Oslo, Norway',
            'tax_name' => 'MVA',
            'tax_rate' => '25',
            'invoice_prefix' => 'BOLD-0666',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                AgencyControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Control Panel record 1 · Elena Rossi Boldfield · Boldfield'],
            [
                'matter_code' => 'Agency Control Panel record 1 · Elena Rossi Boldfield · Boldfield',
                'opened_on' => '2026-12-19',
                'hours_logged' => 3094.00,
                'matter_note' => 'Agency Control Panel record 1 · Elena Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3094.00 NOK. It belongs on the Agency Control Panel book and is not reused by another application.',
                'window_start' => '2026-12-19 08:15:00',
                'window_end' => '2026-12-19 08:15:00'
            ]
        );
        AgencyControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Control Panel record 2 · Jonas Berg Boldfield · Boldfield'],
            [
                'matter_code' => 'Agency Control Panel record 2 · Jonas Berg Boldfield · Boldfield',
                'opened_on' => '2026-12-20',
                'hours_logged' => 3118.00,
                'matter_note' => 'Agency Control Panel record 2 · Jonas Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3118.00 NOK. It belongs on the Agency Control Panel book and is not reused by another application.',
                'window_start' => '2026-12-20 09:15:00',
                'window_end' => '2026-12-20 09:15:00'
            ]
        );
        AgencyControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Control Panel record 3 · Ines Rossi Boldfield · Boldfield'],
            [
                'matter_code' => 'Agency Control Panel record 3 · Ines Rossi Boldfield · Boldfield',
                'opened_on' => '2026-12-21',
                'hours_logged' => 3142.00,
                'matter_note' => 'Agency Control Panel record 3 · Ines Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3142.00 NOK. It belongs on the Agency Control Panel book and is not reused by another application.',
                'window_start' => '2026-12-21 10:15:00',
                'window_end' => '2026-12-21 10:15:00'
            ]
        );
        AgencyControlPanelRecord::query()->updateOrCreate(
            ['matter_code' => 'Agency Control Panel record 4 · Hugo Berg Boldfield · Boldfield'],
            [
                'matter_code' => 'Agency Control Panel record 4 · Hugo Berg Boldfield · Boldfield',
                'opened_on' => '2026-12-22',
                'hours_logged' => 3166.00,
                'matter_note' => 'Agency Control Panel record 4 · Hugo Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3166.00 NOK. It belongs on the Agency Control Panel book and is not reused by another application.',
                'window_start' => '2026-12-22 11:15:00',
                'window_end' => '2026-12-22 11:15:00'
            ]
        );
        AgencyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Agency Control Panel party 1 · Greta Rossi Boldfield · Boldfield'],
            [
                'account_name' => 'Agency Control Panel party 1 · Greta Rossi Boldfield · Boldfield',
                'contact_name' => 'Greta Rossi Boldfield',
                'owner_name' => 'Greta Rossi Boldfield',
                'channel_name' => 'Greta Rossi Boldfield',
                'location_name' => 'Greta Rossi Boldfield',
                'money_amount' => 3105.00
            ]
        );
        AgencyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Agency Control Panel party 2 · Luca Berg Boldfield · Boldfield'],
            [
                'account_name' => 'Agency Control Panel party 2 · Luca Berg Boldfield · Boldfield',
                'contact_name' => 'Luca Berg Boldfield',
                'owner_name' => 'Luca Berg Boldfield',
                'channel_name' => 'Luca Berg Boldfield',
                'location_name' => 'Luca Berg Boldfield',
                'money_amount' => 3129.00
            ]
        );
        AgencyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Agency Control Panel party 3 · Freya Rossi Boldfield · Boldfield'],
            [
                'account_name' => 'Agency Control Panel party 3 · Freya Rossi Boldfield · Boldfield',
                'contact_name' => 'Freya Rossi Boldfield',
                'owner_name' => 'Freya Rossi Boldfield',
                'channel_name' => 'Freya Rossi Boldfield',
                'location_name' => 'Freya Rossi Boldfield',
                'money_amount' => 3153.00
            ]
        );
        AgencyControlPanelParty::query()->updateOrCreate(
            ['account_name' => 'Agency Control Panel party 4 · Mateo Berg Boldfield · Boldfield'],
            [
                'account_name' => 'Agency Control Panel party 4 · Mateo Berg Boldfield · Boldfield',
                'contact_name' => 'Mateo Berg Boldfield',
                'owner_name' => 'Mateo Berg Boldfield',
                'channel_name' => 'Mateo Berg Boldfield',
                'location_name' => 'Mateo Berg Boldfield',
                'money_amount' => 3177.00
            ]
        );
        AgencyControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Control Panel cash 1 · Clara Rossi Boldfield · Boldfield'],
            [
                'payer_name' => 'Agency Control Panel cash 1 · Clara Rossi Boldfield · Boldfield',
                'issued_on' => '2026-12-19',
                'paid_amount' => 3116.00,
                'reference_code' => 'Oslo Reference 1',
                'chase_on' => '2026-12-19',
                'late_fee' => 3116.00
            ]
        );
        AgencyControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Control Panel cash 2 · Soren Berg Boldfield · Boldfield'],
            [
                'payer_name' => 'Agency Control Panel cash 2 · Soren Berg Boldfield · Boldfield',
                'issued_on' => '2026-12-20',
                'paid_amount' => 3140.00,
                'reference_code' => 'Oslo Reference 2',
                'chase_on' => '2026-12-20',
                'late_fee' => 3140.00
            ]
        );
        AgencyControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Control Panel cash 3 · Petra Rossi Boldfield · Boldfield'],
            [
                'payer_name' => 'Agency Control Panel cash 3 · Petra Rossi Boldfield · Boldfield',
                'issued_on' => '2026-12-21',
                'paid_amount' => 3164.00,
                'reference_code' => 'Oslo Reference 3',
                'chase_on' => '2026-12-21',
                'late_fee' => 3164.00
            ]
        );
        AgencyControlPanelCash::query()->updateOrCreate(
            ['payer_name' => 'Agency Control Panel cash 4 · Nolan Berg Boldfield · Boldfield'],
            [
                'payer_name' => 'Agency Control Panel cash 4 · Nolan Berg Boldfield · Boldfield',
                'issued_on' => '2026-12-22',
                'paid_amount' => 3188.00,
                'reference_code' => 'Oslo Reference 4',
                'chase_on' => '2026-12-22',
                'late_fee' => 3188.00
            ]
        );
        AgencyControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Control Panel crew 1 · Elena Rossi Boldfield · Boldfield'],
            [
                'role_title' => 'Agency Control Panel crew 1 · Elena Rossi Boldfield · Boldfield',
                'shift_name' => 'open',
                'skill_name' => 'Elena Rossi Boldfield',
                'review_on' => '2026-12-19',
                'crew_note' => 'Agency Control Panel crew 1 · Elena Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3127.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Elena Rossi Boldfield'
            ]
        );
        AgencyControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Control Panel crew 2 · Jonas Berg Boldfield · Boldfield'],
            [
                'role_title' => 'Agency Control Panel crew 2 · Jonas Berg Boldfield · Boldfield',
                'shift_name' => 'mid',
                'skill_name' => 'Jonas Berg Boldfield',
                'review_on' => '2026-12-20',
                'crew_note' => 'Agency Control Panel crew 2 · Jonas Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3151.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Jonas Berg Boldfield'
            ]
        );
        AgencyControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Control Panel crew 3 · Ines Rossi Boldfield · Boldfield'],
            [
                'role_title' => 'Agency Control Panel crew 3 · Ines Rossi Boldfield · Boldfield',
                'shift_name' => 'close',
                'skill_name' => 'Ines Rossi Boldfield',
                'review_on' => '2026-12-21',
                'crew_note' => 'Agency Control Panel crew 3 · Ines Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3175.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Ines Rossi Boldfield'
            ]
        );
        AgencyControlPanelCrew::query()->updateOrCreate(
            ['role_title' => 'Agency Control Panel crew 4 · Hugo Berg Boldfield · Boldfield'],
            [
                'role_title' => 'Agency Control Panel crew 4 · Hugo Berg Boldfield · Boldfield',
                'shift_name' => 'night',
                'skill_name' => 'Hugo Berg Boldfield',
                'review_on' => '2026-12-22',
                'crew_note' => 'Agency Control Panel crew 4 · Hugo Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3199.00 NOK. It belongs on the Crew · Oslo book and is not reused by another application.',
                'emergency_name' => 'Hugo Berg Boldfield'
            ]
        );
        AgencyControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Control Panel supply 1 · Greta Rossi Boldfield · Boldfield'],
            [
                'item_name' => 'Agency Control Panel supply 1 · Greta Rossi Boldfield · Boldfield',
                'pack_qty' => 38,
                'last_cost' => 3138.00,
                'preferred' => true,
                'warehouse_name' => 'Greta Rossi Boldfield',
                'supply_note' => 'Agency Control Panel supply 1 · Greta Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3138.00 NOK. It belongs on the Suppliers · Agency Control Panel book and is not reused by another application.'
            ]
        );
        AgencyControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Control Panel supply 2 · Luca Berg Boldfield · Boldfield'],
            [
                'item_name' => 'Agency Control Panel supply 2 · Luca Berg Boldfield · Boldfield',
                'pack_qty' => 43,
                'last_cost' => 3162.00,
                'preferred' => false,
                'warehouse_name' => 'Luca Berg Boldfield',
                'supply_note' => 'Agency Control Panel supply 2 · Luca Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3162.00 NOK. It belongs on the Suppliers · Agency Control Panel book and is not reused by another application.'
            ]
        );
        AgencyControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Control Panel supply 3 · Freya Rossi Boldfield · Boldfield'],
            [
                'item_name' => 'Agency Control Panel supply 3 · Freya Rossi Boldfield · Boldfield',
                'pack_qty' => 48,
                'last_cost' => 3186.00,
                'preferred' => true,
                'warehouse_name' => 'Freya Rossi Boldfield',
                'supply_note' => 'Agency Control Panel supply 3 · Freya Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3186.00 NOK. It belongs on the Suppliers · Agency Control Panel book and is not reused by another application.'
            ]
        );
        AgencyControlPanelSupply::query()->updateOrCreate(
            ['item_name' => 'Agency Control Panel supply 4 · Mateo Berg Boldfield · Boldfield'],
            [
                'item_name' => 'Agency Control Panel supply 4 · Mateo Berg Boldfield · Boldfield',
                'pack_qty' => 53,
                'last_cost' => 3210.00,
                'preferred' => false,
                'warehouse_name' => 'Mateo Berg Boldfield',
                'supply_note' => 'Agency Control Panel supply 4 · Mateo Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3210.00 NOK. It belongs on the Suppliers · Agency Control Panel book and is not reused by another application.'
            ]
        );
        AgencyControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Control Panel diary 1 · Clara Rossi Boldfield · Boldfield'],
            [
                'owner_name' => 'Agency Control Panel diary 1 · Clara Rossi Boldfield · Boldfield',
                'follow_up_on' => '2026-12-19',
                'severity' => 'info',
                'witness_name' => 'Clara Rossi Boldfield',
                'diary_note' => 'Agency Control Panel diary 1 · Clara Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3149.00 NOK. It belongs on the Diary · Boldfield book and is not reused by another application.',
                'happened_on' => '2026-12-19'
            ]
        );
        AgencyControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Control Panel diary 2 · Soren Berg Boldfield · Boldfield'],
            [
                'owner_name' => 'Agency Control Panel diary 2 · Soren Berg Boldfield · Boldfield',
                'follow_up_on' => '2026-12-20',
                'severity' => 'watch',
                'witness_name' => 'Soren Berg Boldfield',
                'diary_note' => 'Agency Control Panel diary 2 · Soren Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3173.00 NOK. It belongs on the Diary · Boldfield book and is not reused by another application.',
                'happened_on' => '2026-12-20'
            ]
        );
        AgencyControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Control Panel diary 3 · Petra Rossi Boldfield · Boldfield'],
            [
                'owner_name' => 'Agency Control Panel diary 3 · Petra Rossi Boldfield · Boldfield',
                'follow_up_on' => '2026-12-21',
                'severity' => 'act',
                'witness_name' => 'Petra Rossi Boldfield',
                'diary_note' => 'Agency Control Panel diary 3 · Petra Rossi Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3197.00 NOK. It belongs on the Diary · Boldfield book and is not reused by another application.',
                'happened_on' => '2026-12-21'
            ]
        );
        AgencyControlPanelDiary::query()->updateOrCreate(
            ['owner_name' => 'Agency Control Panel diary 4 · Nolan Berg Boldfield · Boldfield'],
            [
                'owner_name' => 'Agency Control Panel diary 4 · Nolan Berg Boldfield · Boldfield',
                'follow_up_on' => '2026-12-22',
                'severity' => 'stop',
                'witness_name' => 'Nolan Berg Boldfield',
                'diary_note' => 'Agency Control Panel diary 4 · Nolan Berg Boldfield · Boldfield is a professional services row for Boldfield in Oslo, Norway. The amount on this row is 3221.00 NOK. It belongs on the Diary · Boldfield book and is not reused by another application.',
                'happened_on' => '2026-12-22'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'agency-control-panel-open'],
            [
                'title' => 'How Boldfield opens Agency Control Panel',
                'excerpt' => 'In Oslo, Boldfield runs Agency Control Panel as the daily book of the office, from the first quote to the paid invoice.',
                'body' => 'Boldfield in Oslo runs Agency Control Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'agency-control-panel-monday'],
            [
                'title' => 'Agency Control Panel Monday checklist',
                'category' => 'professional services',
                'body' => 'Open Agency Control Panel, then Money · Boldfield, then Diary · Boldfield. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
