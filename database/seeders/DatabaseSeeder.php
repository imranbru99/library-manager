<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\LibraryManagerRecord;
use App\Models\LibraryManagerParty;
use App\Models\LibraryManagerCash;
use App\Models\LibraryManagerCrew;
use App\Models\LibraryManagerSupply;
use App\Models\LibraryManagerDiary;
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
                'name' => 'Beaconroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+5700000378',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@library-manager.test'],
            [
                'name' => 'Mateo Fernandes Beaconroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+57000003781',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@library-manager.test'],
            [
                'name' => 'Sofia Ibarra Beaconroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+57000003782',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Beaconroom',
            'legal_name' => 'Beaconroom Library Manager',
            'tagline' => 'Library Manager in Medellin',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Colombia',
            'city' => 'Medellin',
            'currency' => 'COP',
            'address' => '478 Carrera 70, Medellin, Colombia',
            'timezone' => 'America/Bogota',
            'locale' => 'es_CO',
            'company_phone' => '+5700000378',
            'company_email' => 'hello@library-manager.test',
            'whatsapp' => '5700000378',
            'service_area' => 'Medellin, Colombia',
            'tax_name' => 'IVA',
            'tax_rate' => '19',
            'invoice_prefix' => 'BEAC-0378',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                LibraryManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Library Manager record 1 · Mateo Fernandes Beaconroom · Beaconroom'],
            [
                'student_code' => 'Library Manager record 1 · Mateo Fernandes Beaconroom · Beaconroom',
                'course_name' => 'Mateo Fernandes Beaconroom',
                'session_on' => '2026-12-01',
                'class_note' => 'Library Manager record 1 · Mateo Fernandes Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2422.00 COP. It belongs on the Library Manager book and is not reused by another application.',
                'location_name' => 'Mateo Fernandes Beaconroom',
                'tax_amount' => 2422.00
            ]
        );
        LibraryManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Library Manager record 2 · Sofia Ibarra Beaconroom · Beaconroom'],
            [
                'student_code' => 'Library Manager record 2 · Sofia Ibarra Beaconroom · Beaconroom',
                'course_name' => 'Sofia Ibarra Beaconroom',
                'session_on' => '2026-12-02',
                'class_note' => 'Library Manager record 2 · Sofia Ibarra Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2446.00 COP. It belongs on the Library Manager book and is not reused by another application.',
                'location_name' => 'Sofia Ibarra Beaconroom',
                'tax_amount' => 2446.00
            ]
        );
        LibraryManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Library Manager record 3 · Camila Fernandes Beaconroom · Beaconroom'],
            [
                'student_code' => 'Library Manager record 3 · Camila Fernandes Beaconroom · Beaconroom',
                'course_name' => 'Camila Fernandes Beaconroom',
                'session_on' => '2026-12-03',
                'class_note' => 'Library Manager record 3 · Camila Fernandes Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2470.00 COP. It belongs on the Library Manager book and is not reused by another application.',
                'location_name' => 'Camila Fernandes Beaconroom',
                'tax_amount' => 2470.00
            ]
        );
        LibraryManagerRecord::query()->updateOrCreate(
            ['student_code' => 'Library Manager record 4 · Andre Ibarra Beaconroom · Beaconroom'],
            [
                'student_code' => 'Library Manager record 4 · Andre Ibarra Beaconroom · Beaconroom',
                'course_name' => 'Andre Ibarra Beaconroom',
                'session_on' => '2026-12-04',
                'class_note' => 'Library Manager record 4 · Andre Ibarra Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2494.00 COP. It belongs on the Library Manager book and is not reused by another application.',
                'location_name' => 'Andre Ibarra Beaconroom',
                'tax_amount' => 2494.00
            ]
        );
        LibraryManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Library Manager party 1 · Lucia Fernandes Beaconroom · Beaconroom'],
            [
                'learner_name' => 'Library Manager party 1 · Lucia Fernandes Beaconroom · Beaconroom',
                'guardian_name' => 'Lucia Fernandes Beaconroom',
                'attendance_pct' => 20,
                'active_student' => true,
                'credit_ok' => true,
                'money_amount' => 2433.00
            ]
        );
        LibraryManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Library Manager party 2 · Diego Ibarra Beaconroom · Beaconroom'],
            [
                'learner_name' => 'Library Manager party 2 · Diego Ibarra Beaconroom · Beaconroom',
                'guardian_name' => 'Diego Ibarra Beaconroom',
                'attendance_pct' => 25,
                'active_student' => false,
                'credit_ok' => false,
                'money_amount' => 2457.00
            ]
        );
        LibraryManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Library Manager party 3 · Valentina Fernandes Beaconroom · Beaconroom'],
            [
                'learner_name' => 'Library Manager party 3 · Valentina Fernandes Beaconroom · Beaconroom',
                'guardian_name' => 'Valentina Fernandes Beaconroom',
                'attendance_pct' => 30,
                'active_student' => true,
                'credit_ok' => true,
                'money_amount' => 2481.00
            ]
        );
        LibraryManagerParty::query()->updateOrCreate(
            ['learner_name' => 'Library Manager party 4 · Noah Ibarra Beaconroom · Beaconroom'],
            [
                'learner_name' => 'Library Manager party 4 · Noah Ibarra Beaconroom · Beaconroom',
                'guardian_name' => 'Noah Ibarra Beaconroom',
                'attendance_pct' => 35,
                'active_student' => false,
                'credit_ok' => false,
                'money_amount' => 2505.00
            ]
        );
        LibraryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Library Manager cash 1 · Isabella Fernandes Beaconroom · Beaconroom'],
            [
                'reference_code' => 'Library Manager cash 1 · Isabella Fernandes Beaconroom · Beaconroom',
                'chase_on' => '2026-12-01',
                'receipt_sent' => true,
                'due_on' => '2026-12-01',
                'tax_amount' => 2444.00,
                'paid_amount' => 2444.00
            ]
        );
        LibraryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Library Manager cash 2 · Leo Ibarra Beaconroom · Beaconroom'],
            [
                'reference_code' => 'Library Manager cash 2 · Leo Ibarra Beaconroom · Beaconroom',
                'chase_on' => '2026-12-02',
                'receipt_sent' => false,
                'due_on' => '2026-12-02',
                'tax_amount' => 2468.00,
                'paid_amount' => 2468.00
            ]
        );
        LibraryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Library Manager cash 3 · Maya Fernandes Beaconroom · Beaconroom'],
            [
                'reference_code' => 'Library Manager cash 3 · Maya Fernandes Beaconroom · Beaconroom',
                'chase_on' => '2026-12-03',
                'receipt_sent' => true,
                'due_on' => '2026-12-03',
                'tax_amount' => 2492.00,
                'paid_amount' => 2492.00
            ]
        );
        LibraryManagerCash::query()->updateOrCreate(
            ['reference_code' => 'Library Manager cash 4 · Owen Ibarra Beaconroom · Beaconroom'],
            [
                'reference_code' => 'Library Manager cash 4 · Owen Ibarra Beaconroom · Beaconroom',
                'chase_on' => '2026-12-04',
                'receipt_sent' => false,
                'due_on' => '2026-12-04',
                'tax_amount' => 2516.00,
                'paid_amount' => 2516.00
            ]
        );
        LibraryManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Library Manager crew 1 · Mateo Fernandes Beaconroom · Beaconroom'],
            [
                'skill_name' => 'Library Manager crew 1 · Mateo Fernandes Beaconroom · Beaconroom',
                'review_on' => '2026-12-01',
                'badge_code' => 'Medellin Badge 1',
                'emergency_name' => 'Mateo Fernandes Beaconroom',
                'hourly_rate' => 2455.00,
                'hired_on' => '2026-12-01'
            ]
        );
        LibraryManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Library Manager crew 2 · Sofia Ibarra Beaconroom · Beaconroom'],
            [
                'skill_name' => 'Library Manager crew 2 · Sofia Ibarra Beaconroom · Beaconroom',
                'review_on' => '2026-12-02',
                'badge_code' => 'Medellin Badge 2',
                'emergency_name' => 'Sofia Ibarra Beaconroom',
                'hourly_rate' => 2479.00,
                'hired_on' => '2026-12-02'
            ]
        );
        LibraryManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Library Manager crew 3 · Camila Fernandes Beaconroom · Beaconroom'],
            [
                'skill_name' => 'Library Manager crew 3 · Camila Fernandes Beaconroom · Beaconroom',
                'review_on' => '2026-12-03',
                'badge_code' => 'Medellin Badge 3',
                'emergency_name' => 'Camila Fernandes Beaconroom',
                'hourly_rate' => 2503.00,
                'hired_on' => '2026-12-03'
            ]
        );
        LibraryManagerCrew::query()->updateOrCreate(
            ['skill_name' => 'Library Manager crew 4 · Andre Ibarra Beaconroom · Beaconroom'],
            [
                'skill_name' => 'Library Manager crew 4 · Andre Ibarra Beaconroom · Beaconroom',
                'review_on' => '2026-12-04',
                'badge_code' => 'Medellin Badge 4',
                'emergency_name' => 'Andre Ibarra Beaconroom',
                'hourly_rate' => 2527.00,
                'hired_on' => '2026-12-04'
            ]
        );
        LibraryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Library Manager supply 1 · Lucia Fernandes Beaconroom · Beaconroom'],
            [
                'warehouse_name' => 'Library Manager supply 1 · Lucia Fernandes Beaconroom · Beaconroom',
                'supply_note' => 'Library Manager supply 1 · Lucia Fernandes Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2466.00 COP. It belongs on the Suppliers · Library Manager book and is not reused by another application.',
                'pack_qty' => 20,
                'next_delivery' => '2026-12-01',
                'min_order' => 20,
                'quality_ok' => true
            ]
        );
        LibraryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Library Manager supply 2 · Diego Ibarra Beaconroom · Beaconroom'],
            [
                'warehouse_name' => 'Library Manager supply 2 · Diego Ibarra Beaconroom · Beaconroom',
                'supply_note' => 'Library Manager supply 2 · Diego Ibarra Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2490.00 COP. It belongs on the Suppliers · Library Manager book and is not reused by another application.',
                'pack_qty' => 25,
                'next_delivery' => '2026-12-02',
                'min_order' => 25,
                'quality_ok' => false
            ]
        );
        LibraryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Library Manager supply 3 · Valentina Fernandes Beaconroom · Beaconroom'],
            [
                'warehouse_name' => 'Library Manager supply 3 · Valentina Fernandes Beaconroom · Beaconroom',
                'supply_note' => 'Library Manager supply 3 · Valentina Fernandes Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2514.00 COP. It belongs on the Suppliers · Library Manager book and is not reused by another application.',
                'pack_qty' => 30,
                'next_delivery' => '2026-12-03',
                'min_order' => 30,
                'quality_ok' => true
            ]
        );
        LibraryManagerSupply::query()->updateOrCreate(
            ['warehouse_name' => 'Library Manager supply 4 · Noah Ibarra Beaconroom · Beaconroom'],
            [
                'warehouse_name' => 'Library Manager supply 4 · Noah Ibarra Beaconroom · Beaconroom',
                'supply_note' => 'Library Manager supply 4 · Noah Ibarra Beaconroom · Beaconroom is a education row for Beaconroom in Medellin, Colombia. The amount on this row is 2538.00 COP. It belongs on the Suppliers · Library Manager book and is not reused by another application.',
                'pack_qty' => 35,
                'next_delivery' => '2026-12-04',
                'min_order' => 35,
                'quality_ok' => false
            ]
        );
        LibraryManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Manager diary 1 · Isabella Fernandes Beaconroom · Beaconroom'],
            [
                'owner_name' => 'Library Manager diary 1 · Isabella Fernandes Beaconroom · Beaconroom',
                'witness_name' => 'Isabella Fernandes Beaconroom',
                'attachment_ref' => 'Medellin File reference 1',
                'minutes_spent' => 20,
                'cost_impact' => 2477.00,
                'next_step' => 'Medellin Next step 1'
            ]
        );
        LibraryManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Manager diary 2 · Leo Ibarra Beaconroom · Beaconroom'],
            [
                'owner_name' => 'Library Manager diary 2 · Leo Ibarra Beaconroom · Beaconroom',
                'witness_name' => 'Leo Ibarra Beaconroom',
                'attachment_ref' => 'Medellin File reference 2',
                'minutes_spent' => 25,
                'cost_impact' => 2501.00,
                'next_step' => 'Medellin Next step 2'
            ]
        );
        LibraryManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Manager diary 3 · Maya Fernandes Beaconroom · Beaconroom'],
            [
                'owner_name' => 'Library Manager diary 3 · Maya Fernandes Beaconroom · Beaconroom',
                'witness_name' => 'Maya Fernandes Beaconroom',
                'attachment_ref' => 'Medellin File reference 3',
                'minutes_spent' => 30,
                'cost_impact' => 2525.00,
                'next_step' => 'Medellin Next step 3'
            ]
        );
        LibraryManagerDiary::query()->updateOrCreate(
            ['owner_name' => 'Library Manager diary 4 · Owen Ibarra Beaconroom · Beaconroom'],
            [
                'owner_name' => 'Library Manager diary 4 · Owen Ibarra Beaconroom · Beaconroom',
                'witness_name' => 'Owen Ibarra Beaconroom',
                'attachment_ref' => 'Medellin File reference 4',
                'minutes_spent' => 35,
                'cost_impact' => 2549.00,
                'next_step' => 'Medellin Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'library-manager-open'],
            [
                'title' => 'How Beaconroom opens Library Manager',
                'excerpt' => 'In Medellin, Beaconroom runs Library Manager as the daily book of the campus, from the first quote to the paid invoice.',
                'body' => 'Beaconroom in Medellin runs Library Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'library-manager-monday'],
            [
                'title' => 'Library Manager Monday checklist',
                'category' => 'education',
                'body' => 'Open Library Manager, then Money · Beaconroom, then Diary · Beaconroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
