<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\BikeModel;
use App\Models\ComponentModel;
use App\Models\ActivityModel;
use App\Services\ComponentHealthService;

class DashboardController extends BaseController
{
    use ResponseTrait;

    public function index($userId = null)
    {
        // In a real app with JWT auth, user ID would come from the token.
        // For now, we take it as a parameter or assume 1 for demo if null.
        if (!$userId) {
            $userId = 1; // Fallback for dev
        }

        $bikeModel = new BikeModel();
        $compModel = new ComponentModel();
        $activityModel = new ActivityModel();
        $healthService = new ComponentHealthService();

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

        // Calculate health for all components
        $componentsWithHealth = [];
        foreach ($components as $comp) {
            // Find the specific bike for its total_km
            $bike = array_filter($bikes, fn($b) => $b['id'] == $comp['bike_id']);
            $bike = reset($bike);
            $bTotalKm = $bike ? $bike['total_km'] : 0;

            $health = $healthService->calculateHealth($comp, $bTotalKm);
            $comp['health'] = $health;
            $componentsWithHealth[] = $comp;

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
            'recent_activities' => $recentActivities
        ];

        return $this->respond($data);
    }
}
