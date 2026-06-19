<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BikeModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userId = session()->get('id');
        if (!$userId) return redirect()->to('/login');

        $bikeModel = new \App\Models\BikeModel();
        $compModel = new \App\Models\ComponentModel();
        $activityModel = new \App\Models\ActivityModel();
        $healthService = new \App\Services\ComponentHealthService();

        $bikes = $bikeModel->where('user_id', $userId)->findAll();
        $totalKm = array_sum(array_column($bikes, 'total_km'));
        
        $bikeIds = array_column($bikes, 'id');

        $statusAman = 0;
        $statusKuning = 0;
        $statusMerah = 0;

        $components = [];
        if (!empty($bikeIds)) {
            $components = $compModel->whereIn('bike_id', $bikeIds)->findAll();
        }

        foreach ($components as $comp) {
            $bike = array_filter($bikes, fn($b) => $b['id'] == $comp['bike_id']);
            $bike = reset($bike);
            $bTotalKm = $bike ? $bike['total_km'] : 0;

            $health = $healthService->calculateHealth($comp, $bTotalKm);

            if ($health['status'] === 'Hijau') $statusAman++;
            if ($health['status'] === 'Kuning') $statusKuning++;
            if ($health['status'] === 'Merah') $statusMerah++;
        }

        $recentActivities = [];
        if (!empty($bikeIds)) {
            $recentActivities = $activityModel->whereIn('bike_id', $bikeIds)
                ->orderBy('date', 'DESC')
                ->findAll(5);
        }

        $data = [
            'summary' => [
                'total_bikes'    => count($bikes),
                'total_km'       => $totalKm,
                'status_aman'    => $statusAman,
                'status_kuning'  => $statusKuning,
                'status_merah'   => $statusMerah
            ],
            'recent_activities' => $recentActivities,
            'bikes' => $bikes
        ];

        return view('dashboard/index', $data);
    }
}
