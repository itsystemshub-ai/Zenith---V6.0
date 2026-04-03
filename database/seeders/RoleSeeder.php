<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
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

        // Crear permisos para productos
        $productPermissions = [
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
        ];

        // Crear permisos para categorías
        $categoryPermissions = [
            'categories.view',
            'categories.create',
            'categories.edit',
            'categories.delete',
        ];

        // Crear permisos para usuarios
        $userPermissions = [
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
        ];

        // Crear permisos para reportes
        $reportPermissions = [
            'reports.view',
            'reports.export',
        ];

        // Crear permisos para configuración
        $settingsPermissions = [
            'settings.view',
            'settings.edit',
        ];

        // Crear todos los permisos
        foreach (array_merge($productPermissions, $categoryPermissions, $userPermissions, $reportPermissions, $settingsPermissions) as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Crear rol de Administrador con todos los permisos
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Crear rol de Manager (gerente)
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'products.view',
            'products.create',
            'products.edit',
            'products.delete',
            'categories.view',
            'categories.create',
            'categories.edit',
            'reports.view',
            'reports.export',
        ]);

        // Crear rol de Cliente (customer)
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $customerRole->givePermissionTo([
            'products.view',
        ]);

        // Crear usuario administrador por defecto
        $admin = User::firstOrCreate(
            ['email' => 'admin@rytdv.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole('admin');

        // Crear usuario manager de ejemplo
        $manager = User::firstOrCreate(
            ['email' => 'manager@rytdv.com'],
            [
                'name' => 'Gerente Ventas',
                'password' => Hash::make('manager123'),
                'email_verified_at' => now(),
            ]
        );
        $manager->assignRole('manager');

        // Crear usuario cliente de ejemplo
        $customer = User::firstOrCreate(
            ['email' => 'cliente@ejemplo.com'],
            [
                'name' => 'Cliente Ejemplo',
                'password' => Hash::make('cliente123'),
                'email_verified_at' => now(),
            ]
        );
        $customer->assignRole('customer');

        $this->command->info('Roles y permisos creados exitosamente!');
        $this->command->info('-------------------------------------------');
        $this->command->info('Usuarios creados:');
        $this->command->info('  Admin: admin@rytdv.com / admin123');
        $this->command->info('  Manager: manager@rytdv.com / manager123');
        $this->command->info('  Cliente: cliente@ejemplo.com / cliente123');
    }
}
