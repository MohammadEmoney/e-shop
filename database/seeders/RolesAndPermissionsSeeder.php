<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * The guard used for all admin roles/permissions.
     */
    private const GUARD = 'admin';

    /**
     * Every permission that exists in the admin area, keyed by group.
     *
     * @return array<string, list<string>>
     */
    private function permissions(): array
    {
        return [
            'dashboard' => ['dashboard.view'],
            'products' => ['products.view', 'products.create', 'products.edit', 'products.delete'],
            'categories' => ['categories.view', 'categories.create', 'categories.edit', 'categories.delete'],
            'attributes' => ['attributes.view', 'attributes.create', 'attributes.edit', 'attributes.delete'],
            'options' => ['options.view', 'options.create', 'options.edit', 'options.delete'],
            'orders' => ['orders.view', 'orders.update_status'],
            'discounts' => ['discounts.view', 'discounts.create', 'discounts.edit', 'discounts.delete'],
            'blogs' => ['blogs.view', 'blogs.create', 'blogs.edit', 'blogs.delete'],
            'admins' => ['admins.view', 'admins.create', 'admins.update', 'admins.delete'],
            'users' => ['users.view', 'users.create', 'users.update', 'users.delete'],
            'settings' => ['settings.view', 'settings.update'],
            'comments' => ['comments.read'],
        ];
    }

    /**
     * Role -> permissions mapping.
     *
     * @return array<string, list<string>>
     */
    private function roles(): array
    {
        return [
            'super-admin' => array_merge(...array_values($this->permissions())),
            'manager' => [
                'dashboard.view',
                'products.view', 'products.create', 'products.edit',
                'categories.view', 'categories.create', 'categories.edit',
                'attributes.view', 'attributes.create', 'attributes.edit',
                'options.view', 'options.create', 'options.edit',
                'orders.view', 'orders.update_status',
                'discounts.view', 'discounts.create', 'discounts.edit',
                'blogs.view', 'blogs.create', 'blogs.edit',
                'users.view',
                'settings.view',
                'comments.read',
            ],
            'viewer' => [
                'dashboard.view',
                'products.view',
                'categories.view',
                'attributes.view',
                'options.view',
                'orders.view',
                'discounts.view',
                'blogs.view',
                'users.view',
                'settings.view',
                'comments.read',
            ],
        ];
    }

    /**
     * Seed roles and permissions for the admin guard.
     */
    public function run(): void
    {
        // Drop the cached permission set so newly seeded permissions (e.g. the
        // users.* group) are visible when roles are synced below.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // Create all permissions on the admin guard.
        foreach (array_merge(...array_values($this->permissions())) as $permission) {
            Permission::query()->firstOrCreate([
                'name' => $permission,
                'guard_name' => self::GUARD,
            ]);
        }

        // Create roles and sync their permissions.
        foreach ($this->roles() as $role => $rolePermissions) {
            $roleModel = Role::query()->firstOrCreate([
                'name' => $role,
                'guard_name' => self::GUARD,
            ]);
            $roleModel->syncPermissions($rolePermissions);
        }

        // Attach super-admin to the default admin user.
        $admin = Admin::query()->where('username', 'admin')->first();
        if ($admin) {
            $admin->syncRoles(['super-admin']);
        }
    }
}
