<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateWorkSchedulesTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'employee_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'department_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
            ],
            'day_of_week' => [
                'type'       => 'ENUM',
                'constraint' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
            ],
            'work_start' => [
                'type' => 'TIME',
            ],
            'work_end' => [
                'type' => 'TIME',
            ],
            'break_start' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'break_end' => [
                'type' => 'TIME',
                'null' => true,
            ],
            'is_active' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('employee_id');
        $this->forge->addKey('department_id');
        $this->forge->createTable('work_schedules');
    }

    public function down()
    {
        $this->forge->dropTable('work_schedules');
    }
}
