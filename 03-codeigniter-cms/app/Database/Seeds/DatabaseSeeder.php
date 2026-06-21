<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('users')->insertBatch([
            ['name' => 'Andi Pratama',   'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Budi Santoso',   'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Citra Lestari',  'created_at' => $now, 'updated_at' => $now],
            ['name' => 'Dewi Anggraini', 'created_at' => $now, 'updated_at' => $now],
        ]);

        $this->db->table('products')->insertBatch([
            ['product_name' => 'Paint Protection Film - Glossy', 'qty_in_stock' => 20, 'price' => 2500000, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Paint Protection Film - Matte',  'qty_in_stock' => 15, 'price' => 2750000, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Vinyl Wrap - Gloss Black',       'qty_in_stock' => 30, 'price' => 1500000, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Vinyl Wrap - Satin White',       'qty_in_stock' => 25, 'price' => 1600000, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Ceramic Coating 9H',             'qty_in_stock' => 40, 'price' => 1200000, 'created_at' => $now, 'updated_at' => $now],
            ['product_name' => 'Invishield Watch Protection',    'qty_in_stock' => 50, 'price' => 500000,  'created_at' => $now, 'updated_at' => $now],
        ]);
    }
}
