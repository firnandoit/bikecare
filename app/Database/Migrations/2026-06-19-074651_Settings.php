<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Settings extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true
            ],
            'key' => [
                'type' => 'VARCHAR', 'constraint' => 100, 'unique' => true
            ],
            'value' => [
                'type' => 'TEXT', 'null' => true
            ],
            'group' => [
                'type' => 'VARCHAR', 'constraint' => 50, 'default' => 'general'
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('settings');
    }

    public function down()
    {
        $this->forge->dropTable('settings');
    }
}
