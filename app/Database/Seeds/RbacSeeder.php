<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RbacSeeder extends Seeder
{
    public function run()
    {
        // 1. Roles
        $rolesData = [
            ['id' => 1, 'name' => 'Admin'],
            ['id' => 2, 'name' => 'User']
        ];
        $this->db->table('roles')->ignore(true)->insertBatch($rolesData);

        // 2. Settings
        $settingsData = [
            ['key' => 'app_name', 'value' => 'BikeCare Pro', 'group' => 'general'],
            ['key' => 'maintenance_mode', 'value' => 'false', 'group' => 'system'],
            ['key' => 'default_currency', 'value' => 'IDR', 'group' => 'general']
        ];
        $this->db->table('settings')->ignore(true)->insertBatch($settingsData);

        // 3. Update existing Demo User to 'User' role if exists
        $this->db->table('users')->where('email', 'demo@example.com')->update(['role_id' => 2]);
        
        // 4. Create an Admin User
        $admin = $this->db->table('users')->where('email', 'admin@example.com')->get()->getRow();
        if (!$admin) {
            $this->db->table('users')->insert([
                'role_id' => 1,
                'username' => 'admin',
                'email' => 'admin@example.com',
                'password' => password_hash('admin123', PASSWORD_BCRYPT),
            ]);
        }
        
        echo "RBAC & Settings Seeder run successfully.\n";
    }
}
