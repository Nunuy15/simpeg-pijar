<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run()
    {
        // Get department IDs
        $departments = $this->db->table('departments')->get()->getResultArray();
        $deptMap = [];
        foreach ($departments as $dept) {
            $deptMap[$dept['code']] = $dept['id'];
        }

        $data = [
            [
                'name' => 'Manager IT',
                'code' => 'MGR-IT',
                'department_id' => $deptMap['IT'] ?? 1,
                'description' => 'Manager Teknologi Informasi',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Programmer',
                'code' => 'PROG',
                'department_id' => $deptMap['IT'] ?? 1,
                'description' => 'Programmer',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Manager HR',
                'code' => 'MGR-HR',
                'department_id' => $deptMap['HRD'] ?? 2,
                'description' => 'Manager Sumber Daya Manusia',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('positions')->insertBatch($data);
    }
}
