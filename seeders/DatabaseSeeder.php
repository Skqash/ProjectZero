<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Roles ────────────────────────────────────────────────────────────
        $adminPermissions = ['*']; // all permissions
        $managerPermissions = [
            'dashboard.view',
            'sales.create', 'sales.view', 'sales.void',
            'refunds.create', 'refunds.approve',
            'products.create', 'products.edit', 'products.view',
            'inventory.view', 'inventory.adjust', 'inventory.transfer',
            'customers.create', 'customers.edit', 'customers.view',
            'loans.create', 'loans.view', 'loans.collect',
            'subscribers.create', 'subscribers.edit', 'subscribers.view',
            'repairs.create', 'repairs.edit', 'repairs.view',
            'reports.view',
            'purchases.create', 'purchases.view',
        ];
        $cashierPermissions = [
            'dashboard.view',
            'sales.create', 'sales.view',
            'customers.create', 'customers.view',
            'loans.view', 'loans.collect',
            'subscribers.view',
            'repairs.create', 'repairs.view',
        ];

        $adminRole   = DB::table('roles')->insertGetId(['name' => 'admin',   'permissions' => json_encode($adminPermissions),   'created_at' => now(), 'updated_at' => now()]);
        $managerRole = DB::table('roles')->insertGetId(['name' => 'manager', 'permissions' => json_encode($managerPermissions), 'created_at' => now(), 'updated_at' => now()]);
        $cashierRole = DB::table('roles')->insertGetId(['name' => 'cashier', 'permissions' => json_encode($cashierPermissions), 'created_at' => now(), 'updated_at' => now()]);

        // ── Stations ─────────────────────────────────────────────────────────
        $storeStation     = DB::table('stations')->insertGetId(['name' => 'Store',     'type' => 'store',     'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        $warehouseStation = DB::table('stations')->insertGetId(['name' => 'Warehouse', 'type' => 'warehouse', 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);

        // ── Users ─────────────────────────────────────────────────────────────
        $adminUser = DB::table('users')->insertGetId([
            'role_id'    => $adminRole,
            'name'       => 'Administrator',
            'username'   => 'admin',
            'password'   => Hash::make('password'),
            'station_id' => $storeStation,
            'is_active'  => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('users')->insert([
            [
                'role_id'    => $managerRole,
                'name'       => 'Manager',
                'username'   => 'manager',
                'password'   => Hash::make('password'),
                'station_id' => $storeStation,
                'is_active'  => true,
                'created_by' => $adminUser,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'role_id'    => $cashierRole,
                'name'       => 'Cashier',
                'username'   => 'cashier',
                'password'   => Hash::make('password'),
                'station_id' => $storeStation,
                'is_active'  => true,
                'created_by' => $adminUser,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // ── Units ─────────────────────────────────────────────────────────────
        $units = [
            ['name' => 'Piece',  'abbreviation' => 'pc'],
            ['name' => 'Box',    'abbreviation' => 'bx'],
            ['name' => 'Set',    'abbreviation' => 'set'],
            ['name' => 'Meter',  'abbreviation' => 'm'],
            ['name' => 'Kilogram', 'abbreviation' => 'kg'],
            ['name' => 'Lot',    'abbreviation' => 'lot'],
            ['name' => 'Roll',   'abbreviation' => 'rl'],
            ['name' => 'Pack',   'abbreviation' => 'pk'],
            ['name' => 'Pair',   'abbreviation' => 'pr'],
        ];
        foreach ($units as &$u) {
            $u['created_at'] = now();
            $u['updated_at'] = now();
        }
        DB::table('units')->insert($units);

        // ── Categories ───────────────────────────────────────────────────────
        $categories = [
            'Computer Products',
            'Networking Products',
            'Karaoke',
            'Piso WiFi',
            'Electronics Parts',
            'Accessories',
            'Others',
        ];
        $catIds = [];
        foreach ($categories as $cat) {
            $catIds[$cat] = DB::table('categories')->insertGetId([
                'name'       => $cat,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Sub-categories for Electronics Parts
        $electronicsSubs = ['Capacitors', 'Resistors', 'Transistors', 'ICs / Chips', 'Diodes', 'Connectors', 'Transformers'];
        foreach ($electronicsSubs as $sub) {
            DB::table('categories')->insert([
                'parent_id'  => $catIds['Electronics Parts'],
                'name'       => $sub,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Sub-categories for Computer Products
        $computerSubs = ['Laptops', 'Desktops', 'Monitors', 'Printers', 'Computer Parts', 'Storage', 'Peripherals'];
        foreach ($computerSubs as $sub) {
            DB::table('categories')->insert([
                'parent_id'  => $catIds['Computer Products'],
                'name'       => $sub,
                'is_active'  => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // ── Repair Categories ─────────────────────────────────────────────────
        DB::table('repair_categories')->insert([
            ['name' => 'Computer Repair',    'description' => 'Desktops, laptops, printers, peripherals', 'is_active' => true],
            ['name' => 'Electronics Repair', 'description' => 'TVs, circuit boards, appliances, components', 'is_active' => true],
        ]);

        // ── Internet Plans (sample) ───────────────────────────────────────────
        DB::table('internet_plans')->insert([
            ['name' => '5 Mbps Plan',  'speed_mbps' => 5,  'monthly_fee' => 999.00,  'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => '10 Mbps Plan', 'speed_mbps' => 10, 'monthly_fee' => 1299.00, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => '25 Mbps Plan', 'speed_mbps' => 25, 'monthly_fee' => 1799.00, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Discounts ─────────────────────────────────────────────────────────
        DB::table('discounts')->insert([
            ['name' => 'Senior Citizen', 'type' => 'percentage', 'value' => 20, 'requires_approval' => false, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'PWD',            'type' => 'percentage', 'value' => 20, 'requires_approval' => false, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Employee',       'type' => 'percentage', 'value' => 10, 'requires_approval' => true,  'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'VIP Customer',   'type' => 'percentage', 'value' => 5,  'requires_approval' => false, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Settings ──────────────────────────────────────────────────────────
        $settings = [
            ['key' => 'company_name',      'value' => 'Brix Computer Trading',  'type' => 'string',  'description' => 'Company name on receipts'],
            ['key' => 'company_address',   'value' => '',                        'type' => 'string',  'description' => 'Company address on receipts'],
            ['key' => 'company_phone',     'value' => '',                        'type' => 'string',  'description' => 'Company phone on receipts'],
            ['key' => 'company_email',     'value' => '',                        'type' => 'string',  'description' => 'Company email on receipts'],
            ['key' => 'currency',          'value' => 'PHP',                     'type' => 'string',  'description' => 'Currency code'],
            ['key' => 'currency_symbol',   'value' => '₱',                       'type' => 'string',  'description' => 'Currency symbol'],
            ['key' => 'vat_rate',          'value' => '12',                      'type' => 'decimal', 'description' => 'VAT rate percentage'],
            ['key' => 'vat_type',          'value' => 'exclusive',               'type' => 'string',  'description' => 'inclusive or exclusive'],
            ['key' => 'receipt_prefix',    'value' => 'OR',                      'type' => 'string',  'description' => 'Official receipt prefix'],
            ['key' => 'backup_enabled',    'value' => 'true',                    'type' => 'boolean', 'description' => 'Enable automatic backups'],
            ['key' => 'backup_path',       'value' => '',                        'type' => 'string',  'description' => 'Backup destination path'],
            ['key' => 'backup_frequency',  'value' => 'daily',                   'type' => 'string',  'description' => 'Backup frequency: daily, weekly'],
            ['key' => 'low_stock_alert',   'value' => 'true',                    'type' => 'boolean', 'description' => 'Show low stock alerts'],
        ];
        foreach ($settings as &$s) {
            $s['updated_at'] = now();
        }
        DB::table('settings')->insert($settings);
    }
}
