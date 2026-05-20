<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Admin',
            ],
            [
                'name' => 'Owner',
            ],
        ];

        $this->db->table('roles')->insertBatch($data);
    }
}