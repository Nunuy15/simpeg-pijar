<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Teknologi Informasi',
                'code' => 'IT',
                'description' => 'Departemen Teknologi Informasi',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Sumber Daya Manusia',
                'code' => 'HRD',
                'description' => 'Departemen Sumber Daya Manusia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Keuangan',
                'code' => 'FIN',
                'description' => 'Departemen Keuangan',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Operasional',
                'code' => 'OPS',
                'description' => 'Departemen Operasional',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('departments')->insertBatch($data);
    }
}
