<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddRoleToUsers extends Migration
{
    public function up()
    {
        $this->forge->addColumn('users', [
            'role_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'id'
            ]
        ]);
        
        // Note: Adding a foreign key after table creation in CI4 can sometimes be tricky
        // but we'll use a direct query for simplicity if needed, or forge addForeignKey.
        // It's safer to just do the addColumn here. 
        // A proper way in CI4 forge:
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'SET NULL', 'CASCADE', 'users_role_id_fk');
        $this->forge->processIndexes('users');
    }

    public function down()
    {
        $this->forge->dropForeignKey('users', 'users_role_id_fk');
        $this->forge->dropColumn('users', 'role_id');
    }
}
