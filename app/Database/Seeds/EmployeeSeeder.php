<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run()
    {
        // Get department and position IDs
        $departments = $this->db->table('departments')->get()->getResultArray();
        $positions = $this->db->table('positions')->get()->getResultArray();
        
        $data = [
            [
                'nik' => 'EMP001',
                'name' => 'Admin User',
                'email' => 'admin@mkn.id',
                'phone' => '081234567890',
                'department_id' => $departments[0]['id'] ?? 1,
                'position_id' => $positions[0]['id'] ?? 1,
                'manager_id' => null,
                'hire_date' => date('Y-m-d', strtotime('-1 year')),
                'status' => 'active',
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('employees')->insertBatch($data);
        
        // Update user employee_id
        $employee = $this->db->table('employees')->where('nik', 'EMP001')->get()->getRowArray();
        if ($employee) {
            $this->db->table('users')->where('username', 'admin')->update(['employee_id' => $employee['id']]);
        }
    }
}
