<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'catalogue.view', 'catalogue.create', 'catalogue.update', 'catalogue.delete', 'catalogue.publish',
            'categories.manage', 'authors.manage', 'publishers.manage',
            'inventory.view', 'inventory.receive', 'inventory.adjust', 'inventory.transfer', 'inventory.count',
            'warehouses.manage', 'suppliers.manage', 'purchase_orders.view', 'purchase_orders.create', 'purchase_orders.approve',
            'orders.view', 'orders.create', 'orders.update', 'orders.cancel', 'orders.fulfill', 'orders.refund',
            'payments.view', 'payments.reconcile',
            'delivery.view', 'delivery.assign', 'delivery.dispatch', 'delivery.update', 'delivery.manage',
            'drivers.view', 'drivers.manage',
            'customers.view', 'customers.manage',
            'reviews.manage', 'promotions.manage',
            'finance.view', 'finance.reports',
            'reports.view', 'reports.export',
            'users.manage', 'roles.manage', 'settings.manage', 'audit.view',
            'support.view', 'support.manage',
        ];

        foreach ($permissions as $p) {
            Permission::findOrCreate($p, 'web');
        }

        $roles = [
            'Super Administrator' => $permissions,
            'Marketplace Administrator' => ['dashboard.view', 'catalogue.view', 'catalogue.create', 'catalogue.update', 'catalogue.publish', 'categories.manage', 'authors.manage', 'publishers.manage', 'inventory.view', 'orders.view', 'orders.update', 'orders.fulfill', 'customers.view', 'delivery.view', 'delivery.assign', 'delivery.manage', 'reports.view', 'reviews.manage', 'promotions.manage'],
            'Inventory Manager' => ['dashboard.view', 'catalogue.view', 'inventory.view', 'inventory.receive', 'inventory.adjust', 'inventory.transfer', 'inventory.count', 'warehouses.manage', 'suppliers.manage', 'purchase_orders.view', 'purchase_orders.create', 'reports.view'],
            'Order Manager' => ['dashboard.view', 'orders.view', 'orders.update', 'orders.cancel', 'orders.fulfill', 'customers.view', 'delivery.view', 'reports.view'],
            'Delivery Manager' => ['dashboard.view', 'orders.view', 'delivery.view', 'delivery.assign', 'delivery.dispatch', 'delivery.update', 'delivery.manage', 'drivers.view', 'drivers.manage', 'reports.view'],
            'Driver' => ['dashboard.view', 'delivery.view', 'delivery.update'],
            'Customer Support' => ['dashboard.view', 'customers.view', 'orders.view', 'support.view', 'support.manage'],
            'Finance Manager' => ['dashboard.view', 'payments.view', 'payments.reconcile', 'finance.view', 'finance.reports', 'orders.view', 'reports.view', 'reports.export'],
            'Catalogue Manager' => ['dashboard.view', 'catalogue.view', 'catalogue.create', 'catalogue.update', 'catalogue.publish', 'categories.manage', 'authors.manage', 'publishers.manage', 'reviews.manage'],
            'Customer' => [],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::findOrCreate($roleName, 'web');
            $role->syncPermissions($perms);
        }
    }
}
