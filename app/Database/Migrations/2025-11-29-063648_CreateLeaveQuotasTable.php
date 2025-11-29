<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateLeaveQuotasTable extends Migration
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
            ],
            'year' => [
                'type'       => 'INT',
                'constraint' => 4,
            ],
            'annual_quota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 12,
            ],
            'used_quota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
            ],
            'remaining_quota' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 12,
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
        $this->forge->addKey(['employee_id', 'year'], false, true); // Unique key
        $this->forge->createTable('leave_quotas');
    }

    public function down()
    {
        $this->forge->dropTable('leave_quotas');
    }
}
