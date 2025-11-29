<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username' => 'admin',
                'email' => 'admin@mkn.id',
                'password' => password_hash('admin123', PASSWORD_DEFAULT),
                'role' => 'admin',
                'employee_id' => null,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
            [
                'username' => 'hr',
                'email' => 'hr@mkn.id',
                'password' => password_hash('hr123', PASSWORD_DEFAULT),
                'role' => 'hr',
                'employee_id' => null,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('users')->insertBatch($data);
    }
}
