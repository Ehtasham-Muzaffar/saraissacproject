<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $manager = Role::firstOrCreate(['name' => 'Manager']);
        $orderProcessor = Role::firstOrCreate(['name' => 'Order Processor']);
        $paymentVerifier = Role::firstOrCreate(['name' => 'Payment Verifier']);

        // Create a default Super Admin user
        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'role' => 'admin',
                'password' => bcrypt('password'),
            ]
        );
        $user->update(['role' => 'admin']);
        
        $user->assignRole($superAdmin);
    }
}
