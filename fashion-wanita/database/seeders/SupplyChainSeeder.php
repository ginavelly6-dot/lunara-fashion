<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SupplyChainSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::firstOrCreate(
            ['name' => 'Nusantara Fashion Supply'],
            [
                'contact_person' => 'Tim Penjualan',
                'phone' => '021-555-0101',
                'email' => 'sales@example.test',
                'address' => 'Jakarta, Indonesia',
                'is_active' => true,
            ],
        );

        Supplier::firstOrCreate(
            ['name' => 'Atelier Bandung'],
            [
                'contact_person' => 'Tim Wholesale',
                'phone' => '022-555-0102',
                'email' => 'wholesale@example.test',
                'address' => 'Bandung, Jawa Barat',
                'is_active' => true,
            ],
        );

        foreach ([
            'Sora Textile House' => 'support@example.test',
            'Rona Apparel Partner' => 'hello@example.test',
            'Naya Fashion Wholesale' => 'orders@example.test',
        ] as $name => $email) {
            Supplier::firstOrCreate(
                ['name' => $name],
                [
                    'contact_person' => 'Tim Supplier',
                    'phone' => '021-555-0103',
                    'email' => $email,
                    'address' => 'Indonesia',
                    'is_active' => true,
                ],
            );
        }
    }
}
