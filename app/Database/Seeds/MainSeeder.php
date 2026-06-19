<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class MainSeeder extends Seeder
{
    public function run()
    {
        // 1. Seed User
        $userData = [
            'username'   => 'admin',
            'email'      => 'admin@bikecare.com',
            'password'   => password_hash('password123', PASSWORD_DEFAULT),
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ];
        $this->db->table('users')->insert($userData);
        $userId = $this->db->insertID();

        // 2. Seed Bike
        $bikeData = [
            'user_id'    => $userId,
            'name'       => 'My Daily Commuter',
            'brand'      => 'Polygon',
            'model'      => 'Path 3',
            'type'       => 'City Bike',
            'total_km'   => 1200,
            'created_at' => Time::now(),
            'updated_at' => Time::now(),
        ];
        $this->db->table('bikes')->insert($bikeData);
        $bikeId = $this->db->insertID();

        // 3. Seed Components
        $componentsData = [
            [
                'bike_id'                 => $bikeId,
                'name'                    => 'Shimano KMC X9',
                'category'                => 'Rantai',
                'brand'                   => 'KMC',
                'install_date'            => '2023-10-01',
                'install_km'              => 500,
                'replacement_interval_km' => 3000,
                'notes'                   => 'Rantai bawaan sering berisik, diganti KMC',
                'created_at'              => Time::now(),
                'updated_at'              => Time::now(),
            ],
            [
                'bike_id'                 => $bikeId,
                'name'                    => 'Schwalbe Spicer Plus 700x35c',
                'category'                => 'Ban Belakang',
                'brand'                   => 'Schwalbe',
                'install_date'            => '2024-01-15',
                'install_km'              => 1000,
                'replacement_interval_km' => 5000,
                'notes'                   => 'Ban anti bocor',
                'created_at'              => Time::now(),
                'updated_at'              => Time::now(),
            ],
            [
                'bike_id'                 => $bikeId,
                'name'                    => 'Shimano MT200 Pads',
                'category'                => 'Kampas Rem',
                'brand'                   => 'Shimano',
                'install_date'            => '2023-12-20',
                'install_km'              => 800,
                'replacement_interval_km' => 2000,
                'notes'                   => 'Resin pads',
                'created_at'              => Time::now(),
                'updated_at'              => Time::now(),
            ]
        ];
        
        $this->db->table('components')->insertBatch($componentsData);
    }
}
