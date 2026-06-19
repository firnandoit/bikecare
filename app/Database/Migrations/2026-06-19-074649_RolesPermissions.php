<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class RolesPermissions extends Migration
{
    public function up()
    {
        // Table roles
        $this->forge->addField([
            'id' => [
                'type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR', 'constraint' => 50
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles');

        // Table permissions
        $this->forge->addField([
            'id' => [
                'type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR', 'constraint' => 100
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('permissions');

        // Table role_permissions
        $this->forge->addField([
            'role_id' => [
                'type' => 'INT', 'constraint' => 11, 'unsigned' => true
            ],
            'permission_id' => [
                'type' => 'INT', 'constraint' => 11, 'unsigned' => true
            ]
        ]);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('permission_id', 'permissions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('role_permissions');
    }

    public function down()
    {
        $this->forge->dropTable('role_permissions');
        $this->forge->dropTable('permissions');
        $this->forge->dropTable('roles');
    }
}
