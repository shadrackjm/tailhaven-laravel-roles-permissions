<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;
use Spatie\Permission\Models\Role;

// The roles we built in the Rampart panel, written down once, so a brand-new
// database (a teammate's laptop, the test suite) starts with the same roles.
class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Artisan::call('rampart:sync');

        $roles = [
            'shelter-manager' => [
                'animals.view', 'animals.create', 'animals.delete', 'animals.change-status', 'medical.view',
                'care-logs.view', 'care-logs.create', 'care-logs.delete-any',
                'applications.view', 'applications.create', 'applications.review', 'applications.approve',
                'donations.view', 'donations.create', 'donations.export', 'rampart.manage',
            ],
            'adoption-counselor' => [
                'animals.view', 'medical.view', 'care-logs.view',
                'applications.view', 'applications.create', 'applications.review',
            ],
            'vet-tech' => [
                'animals.view', 'animals.change-status', 'medical.view', 'medical.create', 'care-logs.view', 'care-logs.create',
            ],
            'volunteer' => ['animals.view', 'care-logs.view', 'care-logs.create'],
        ];

        foreach ($roles as $name => $permissions) {
            Role::findOrCreate($name)->syncPermissions($permissions);
        }

        $people = [
            'marcus@example.com' => 'shelter-manager',
            'priya@example.com' => 'adoption-counselor',
            'leo@example.com' => 'vet-tech',
            'emma@example.com' => 'volunteer',
            'sam@example.com' => 'volunteer',
        ];

        foreach ($people as $email => $role) {
            User::firstWhere('email', $email)?->assignRole($role);
        }

        Artisan::call('rampart:super-admin', ['user' => 'dana@example.com']);
    }
}
