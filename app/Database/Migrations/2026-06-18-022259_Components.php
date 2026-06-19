<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Components extends Migration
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
            'bike_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'name' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'brand' => [
                'type'       => 'VARCHAR',
                'constraint' => '50',
            ],
            'install_date' => [
                'type' => 'DATE',
            ],
            'install_km' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'replacement_interval_km' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'notes' => [
                'type' => 'TEXT',
                'null' => true,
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
        $this->forge->addForeignKey('bike_id', 'bikes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('components');
    }

    public function down()
    {
        $this->forge->dropTable('components');
    }
}
