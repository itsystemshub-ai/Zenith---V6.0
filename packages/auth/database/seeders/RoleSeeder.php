<?php

namespace RYTDV\Auth\Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use RYTDV\Auth\Models\User;
use Illuminate\Support\Facades\Hash;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Crear permisos
        $permissions = [
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'categories.view', 'categories.create', 'categories.edit', 'categories.delete',
            'users.view', 'users.create', 'users.edit', 'users.delete',
            'reports.view', 'reports.export',
            'settings.view', 'settings.edit',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Crear roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'products.view', 'products.create', 'products.edit', 'products.delete',
            'categories.view', 'categories.create', 'categories.edit',
            'reports.view',
        ]);

        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->givePermissionTo(['products.view']);

        // Crear usuarios
        $admin = User::firstOrCreate(
            ['email' => 'admin@rytdv.com'],
            ['name' => 'Administrador', 'password' => Hash::make('admin123'), 'email_verified_at' => now()]
        );
        $admin->assignRole('admin');

        $manager = User::firstOrCreate(
            ['email' => 'manager@rytdv.com'],
            ['name' => 'Gerente Ventas', 'password' => Hash::make('manager123'), 'email_verified_at' => now()]
        );
        $manager->assignRole('manager');

        $customer = User::firstOrCreate(
            ['email' => 'cliente@ejemplo.com'],
            ['name' => 'Cliente Ejemplo', 'password' => Hash::make('cliente123'), 'email_verified_at' => now()]
        );
        $customer->assignRole('customer');
    }
}
