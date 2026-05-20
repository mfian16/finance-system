<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Penjualan',
                'type' => 'income',
            ],
            [
                'name' => 'Jasa Konsultasi',
                'type' => 'income',
            ],
            [
                'name' => 'Gaji Karyawan',
                'type' => 'expense',
            ],
            [
                'name' => 'Listrik',
                'type' => 'expense',
            ],
            [
                'name' => 'Internet',
                'type' => 'expense',
            ],
            [
                'name' => 'Alat Kantor',
                'type' => 'expense',
            ],
        ];

        $this->db->table('categories')->insertBatch($data);
    }
}