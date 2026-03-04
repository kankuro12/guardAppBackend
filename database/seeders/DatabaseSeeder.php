<?php

namespace Database\Seeders;

use App\Models\Organization;
use App\Models\Shift;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create demo organization
        $org = Organization::create([
            'name'    => 'Demo Security',
            'slug'    => 'demo',
            'email'   => 'admin@demo.test',
            'phone'   => '0000000000',
            'address' => '123 Demo Street',
            'plan'    => 'pro',
            'status'  => 'active',
        ]);

        // 2. Bind org to container so OrganizationScope & creating() observers work
        app()->instance('currentOrganization', $org);

        // 3. Create org admin user
        $admin = User::create([
            'organization_id' => $org->id,
            'name'            => 'Demo Admin',
            'email'           => 'admin@demo.test',
            'password'        => Hash::make('password'),
            'role'            => 'org_admin',
            'status'          => 'active',
        ]);

        // 4. Set owner
        $org->update(['owner_id' => $admin->id]);

        // 5. Seed 3 default shifts
        $shifts = [
            ['name' => 'Morning Shift',  'start_time' => '06:00:00', 'end_time' => '14:00:00', 'grace_minutes' => 15],
            ['name' => 'Evening Shift',  'start_time' => '14:00:00', 'end_time' => '22:00:00', 'grace_minutes' => 15],
            ['name' => 'Night Shift',    'start_time' => '22:00:00', 'end_time' => '06:00:00', 'grace_minutes' => 15],
        ];

        foreach ($shifts as $shift) {
            Shift::create(array_merge($shift, ['organization_id' => $org->id]));
        }

        $this->command->info('Demo org seeded. Login: admin@demo.test / password → /{org_slug}=demo/admin');
    }
}
