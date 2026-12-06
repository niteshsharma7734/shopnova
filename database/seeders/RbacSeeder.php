<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RbacSeeder extends Seeder
{
    public function run(): void
    {
        $permissionGroups = [
            'dashboard' => ['view-dashboard', 'view-analytics'],
            'catalog' => ['manage-products', 'manage-categories', 'manage-brands', 'manage-inventory'],
            'sales' => ['manage-orders', 'manage-payments', 'process-refunds', 'manage-coupons', 'manage-returns'],
            'customers' => ['manage-customers', 'manage-reviews'],
            'content' => ['manage-banners', 'manage-blogs', 'manage-pages', 'manage-messages', 'manage-newsletter'],
            'system' => ['manage-staff', 'manage-roles', 'manage-settings'],
        ];

        $allPermissionIds = [];
        foreach ($permissionGroups as $group => $slugs) {
            foreach ($slugs as $slug) {
                $perm = Permission::updateOrCreate(
                    ['slug' => $slug],
                    [
                        'name' => ucwords(str_replace('-', ' ', $slug)),
                        'group' => $group,
                        'description' => 'Permission to '.str_replace('-', ' ', $slug),
                    ]
                );
                $allPermissionIds[$slug] = $perm->id;
            }
        }

        $superAdmin = Role::updateOrCreate(
            ['slug' => 'super-admin'],
            ['name' => 'Super Admin', 'description' => 'Full platform access']
        );
        $superAdmin->permissions()->sync(array_values($allPermissionIds));

        $storeManager = Role::updateOrCreate(
            ['slug' => 'store-manager'],
            ['name' => 'Store Manager', 'description' => 'Catalog, orders, coupons, and customer management']
        );
        $storeManager->permissions()->sync([
            $allPermissionIds['view-dashboard'],
            $allPermissionIds['view-analytics'],
            $allPermissionIds['manage-products'],
            $allPermissionIds['manage-categories'],
            $allPermissionIds['manage-brands'],
            $allPermissionIds['manage-inventory'],
            $allPermissionIds['manage-orders'],
            $allPermissionIds['manage-coupons'],
            $allPermissionIds['manage-returns'],
            $allPermissionIds['manage-reviews'],
        ]);

        $contentEditor = Role::updateOrCreate(
            ['slug' => 'content-editor'],
            ['name' => 'Content Editor', 'description' => 'Banners, blogs, CMS pages, and messages']
        );
        $contentEditor->permissions()->sync([
            $allPermissionIds['view-dashboard'],
            $allPermissionIds['manage-banners'],
            $allPermissionIds['manage-blogs'],
            $allPermissionIds['manage-pages'],
            $allPermissionIds['manage-messages'],
        ]);

        $admin = User::updateOrCreate(
            ['email' => 'admin@shopnova.in'],
            [
                'name' => 'Aarav Sharma',
                'phone' => '9876543210',
                'password' => Hash::make('Admin@1234'),
                'is_active' => true,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->roles()->sync([$superAdmin->id]);

        $manager = User::updateOrCreate(
            ['email' => 'manager@shopnova.in'],
            [
                'name' => 'Priya Nair',
                'phone' => '9876501234',
                'password' => Hash::make('Manager@1234'),
                'is_active' => true,
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );
        $manager->roles()->sync([$storeManager->id]);

        $customer = User::updateOrCreate(
            ['email' => 'customer@shopnova.in'],
            [
                'name' => 'Rohan Verma',
                'phone' => '9811223344',
                'password' => Hash::make('Customer@1234'),
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $customer->id, 'label' => 'Home'],
            [
                'full_name' => 'Rohan Verma',
                'email' => 'customer@shopnova.in',
                'phone' => '9811223344',
                'address_line_1' => '18 Indiranagar 100 Feet Road',
                'address_line_2' => 'Opposite Metro Pillar 44',
                'city' => 'Bengaluru',
                'state' => 'Karnataka',
                'pin_code' => '560038',
                'country' => 'India',
                'is_default_shipping' => true,
                'is_default_billing' => true,
            ]
        );

        $secondCustomer = User::updateOrCreate(
            ['email' => 'ananya@shopnova.in'],
            [
                'name' => 'Ananya Iyer',
                'phone' => '9822334455',
                'password' => Hash::make('Customer@1234'),
                'is_active' => true,
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        Address::updateOrCreate(
            ['user_id' => $secondCustomer->id, 'label' => 'Work'],
            [
                'full_name' => 'Ananya Iyer',
                'email' => 'ananya@shopnova.in',
                'phone' => '9822334455',
                'address_line_1' => '404 Bandra Kurla Complex',
                'address_line_2' => 'Tower B, 4th Floor',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'pin_code' => '400051',
                'country' => 'India',
                'is_default_shipping' => true,
                'is_default_billing' => true,
            ]
        );
    }
}
