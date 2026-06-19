<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // 1. Create a user
        $userModel = new \App\Models\UserModel();
        // Check if a demo user exists first
        $demoUser = $userModel->where('email', 'demo@example.com')->first();
        if (!$demoUser) {
            $userModel->insert([
                'name' => 'Demo User',
                'email' => 'demo@example.com',
                'password' => password_hash('password123', PASSWORD_BCRYPT),
            ]);
            $userId = $userModel->getInsertID();
        } else {
            $userId = $demoUser['id'];
        }

        // 2. Create bikes
        $bikeModel = new \App\Models\BikeModel();
        $bikeModel->where('user_id', $userId)->delete(); // clear existing demo bikes
        
        $bikeModel->insert([
            'user_id' => $userId,
            'name' => 'Roadster',
            'brand' => 'Specialized',
            'model' => 'Tarmac SL7',
            'type' => 'Road Bike',
            'total_km' => 2000,
        ]);
        $bike1Id = $bikeModel->getInsertID();

        // 3. Create components for the bike
        $compModel = new \App\Models\ComponentModel();
        $components = [
            [
                'bike_id' => $bike1Id,
                'name' => 'Rantai Shimano 105',
                'category' => 'Drivetrain',
                'brand' => 'Shimano',
                'install_date' => date('Y-m-d', strtotime('-3 months')),
                'install_km' => 500, // Pemakaian: 2000 - 500 = 1500km
                'replacement_interval_km' => 3000, // Sisa: 1500km (50%) -> Hijau
                'notes' => 'Rantai baru'
            ],
            [
                'bike_id' => $bike1Id,
                'name' => 'Ban Continental GP5000',
                'category' => 'Tires',
                'brand' => 'Continental',
                'install_date' => date('Y-m-d', strtotime('-6 months')),
                'install_km' => 0, // Pemakaian: 2000 - 0 = 2000km
                'replacement_interval_km' => 2200, // Sisa: 200km (9%) -> Kuning
                'notes' => 'Ban depan belakang'
            ],
            [
                'bike_id' => $bike1Id,
                'name' => 'Kampas Rem',
                'category' => 'Brakes',
                'brand' => 'Shimano',
                'install_date' => date('Y-m-d', strtotime('-1 year')),
                'install_km' => 0, // Pemakaian: 2000km
                'replacement_interval_km' => 1500, // Sisa: -500km -> Merah
                'notes' => 'Harus diganti'
            ]
        ];
        foreach ($components as $c) {
            $compModel->insert($c);
        }

        // 4. Create activities
        $activityModel = new \App\Models\ActivityModel();
        // Since ActivityModel auto-updates bike total_km via afterInsert callback,
        // we'll insert an activity but subtract it first so it matches our target total_km
        $bikeModel->update($bike1Id, ['total_km' => 1950]); // Temporarily reduce
        
        $activityModel->insert([
            'bike_id' => $bike1Id,
            'date' => date('Y-m-d'),
            'distance_km' => 50, // This will trigger addBikeTotalKm to make it 2000 again
            'duration' => 120,
            'notes' => 'Morning Ride'
        ]);

        echo "Demo Seeder run successfully.\n";
    }
}
