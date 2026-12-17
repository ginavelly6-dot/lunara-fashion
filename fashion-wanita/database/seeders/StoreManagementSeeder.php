<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Employee;
use App\Models\Setting;
use Illuminate\Database\Seeder;

class StoreManagementSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            [
                'name' => 'Nadia Putri',
                'phone' => '0812-0000-0101',
                'email' => 'nadia@example.test',
                'address' => 'Jakarta Selatan',
            ],
            [
                'name' => 'Alya Maharani',
                'phone' => '0812-0000-0102',
                'email' => 'alya@example.test',
                'address' => 'Bandung',
            ],
            [
                'name' => 'Salsabila Rahma',
                'phone' => '0812-0000-0103',
                'email' => 'salsa@example.test',
                'address' => 'Depok',
            ],
        ] as $customer) {
            Customer::firstOrCreate(['email' => $customer['email']], $customer);
        }

        foreach ([
            [
                'employee_number' => 'EMP-001',
                'name' => 'Store Admin',
                'email' => 'admin@example.test',
                'role' => 'Admin',
            ],
            [
                'employee_number' => 'EMP-002',
                'name' => 'Ayu Pratama',
                'email' => 'ayu@example.test',
                'role' => 'Cashier',
            ],
            [
                'employee_number' => 'EMP-003',
                'name' => 'Dina Permata',
                'email' => 'dina@example.test',
                'role' => 'Inventory Staff',
            ],
        ] as $employee) {
            Employee::firstOrCreate(
                ['employee_number' => $employee['employee_number']],
                $employee + ['phone' => '0812-0000-0200', 'address' => 'Jakarta', 'is_active' => true],
            );
        }

        foreach ([
            'store_name' => 'Lunara Studio',
            'store_address' => 'Jl. Fashion No. 10, Jakarta',
            'store_phone' => '021-555-0100',
            'currency' => 'IDR',
            'tax_rate' => '0',
        ] as $name => $value) {
            Setting::firstOrCreate(['name' => $name], ['value' => $value]);
        }
    }
}
