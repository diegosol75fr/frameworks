<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Films
            'films.view',
            'films.create',
            'films.edit',
            'films.delete',
            
            // Leads
            'leads.view',
            'leads.create',
            'leads.edit',
            'leads.delete',
            
            // Submissions
            'submissions.view',
            'submissions.create',
            'submissions.edit',
            'submissions.delete',
            
            // Avails
            'avails.view',
            'avails.generate',
            
            // Contracts
            'contracts.view',
            'contracts.create',
            'contracts.edit',
            'contracts.delete',
            
            // Rights Grants
            'rights_grants.view',
            'rights_grants.create',
            'rights_grants.edit',
            'rights_grants.delete',
            
            // Price Tiers
            'price_tiers.view',
            'price_tiers.create',
            'price_tiers.edit',
            'price_tiers.delete',
            
            // Delivery Orders
            'delivery_orders.view',
            'delivery_orders.create',
            'delivery_orders.edit',
            'delivery_orders.delete',
            
            // Assets
            'assets.upload',
            'assets.view',
            'assets.delete',
            
            // Royalty Reports
            'royalty_reports.view',
            'royalty_reports.upload',
            'royalty_reports.parse',
            'royalty_reports.allocate',
            
            // Allocations
            'allocations.view',
            
            // Statements
            'statements.view',
            'statements.generate',
            
            // Rightsholders
            'rightsholders.view',
            'rightsholders.create',
            'rightsholders.edit',
            'rightsholders.delete',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles
        $admin = Role::create(['name' => 'Admin']);
        $admin->givePermissionTo(Permission::all());

        $sales = Role::create(['name' => 'Sales']);
        $sales->givePermissionTo([
            'films.view',
            'leads.view', 'leads.create', 'leads.edit', 'leads.delete',
            'submissions.view', 'submissions.create',
            'avails.view', 'avails.generate',
        ]);

        $rights = Role::create(['name' => 'Rights']);
        $rights->givePermissionTo([
            'contracts.view', 'contracts.create', 'contracts.edit', 'contracts.delete',
            'rights_grants.view', 'rights_grants.create', 'rights_grants.edit', 'rights_grants.delete',
            'price_tiers.view', 'price_tiers.create', 'price_tiers.edit', 'price_tiers.delete',
        ]);

        $traffic = Role::create(['name' => 'Traffic']);
        $traffic->givePermissionTo([
            'delivery_orders.view', 'delivery_orders.create', 'delivery_orders.edit', 'delivery_orders.delete',
            'assets.upload', 'assets.view', 'assets.delete',
        ]);

        $finance = Role::create(['name' => 'Finance']);
        $finance->givePermissionTo([
            'royalty_reports.view', 'royalty_reports.upload', 'royalty_reports.parse', 'royalty_reports.allocate',
            'allocations.view',
            'statements.view', 'statements.generate',
        ]);

        $rightsholder = Role::create(['name' => 'Rightsholder']);
        $rightsholder->givePermissionTo([
            'statements.view',
        ]);
    }
}
