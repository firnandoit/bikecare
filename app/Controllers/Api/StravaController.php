<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Services\StravaService;
use App\Models\UserIntegrationModel;
use App\Models\ActivityModel;

class StravaController extends BaseController
{
    use ResponseTrait;

    protected $stravaService;

    public function __construct()
    {
        $this->stravaService = new StravaService();
    }

    /**
     * Endpoint untuk meredirect user ke halaman OAuth Strava
     * GET /api/strava/connect
     */
    public function connect()
    {
        $url = $this->stravaService->getConnectUrl();
        // Pada aplikasi nyata, mungkin Anda mengembalikan URL ini ke Frontend (Flutter/Web)
        // lalu Frontend yang melakukan redirect/membuka In-App Browser.
        return $this->respond([
            'status' => 'success',
            'url' => $url
        ]);
    }

    /**
     * Endpoint Callback setelah user berhasil login di Strava
     * GET /api/strava/callback
     */
    public function callback()
    {
        $code = $this->request->getGet('code');
        // Asumsi user_id = 1 untuk demo, di app nyata ambil dari JWT/Session
        $userId = 1; 

        if ($code) {
            $tokenData = $this->stravaService->exchangeToken($code);
            if ($tokenData) {
                $integrationModel = new UserIntegrationModel();
                
                // Cek apakah integrasi sudah ada
                $existing = $integrationModel->where('user_id', $userId)
                                             ->where('provider', 'strava')
                                             ->first();
                
                $data = [
                    'user_id' => $userId,
                    'provider' => 'strava',
                    'provider_id' => $tokenData['athlete']['id'],
                    'access_token' => $tokenData['access_token'],
                    'refresh_token' => $tokenData['refresh_token'],
                    'expires_at' => date('Y-m-d H:i:s', $tokenData['expires_at'])
                ];

                if ($existing) {
                    $integrationModel->update($existing['id'], $data);
                } else {
                    $integrationModel->insert($data);
                }

                return $this->respond(['message' => 'Berhasil terhubung dengan Strava']);
            }
        }

        return $this->fail('Gagal terhubung ke Strava. Authorization code tidak valid.');
    }

    /**
     * Endpoint manual untuk sinkronisasi data dari Strava
     * POST /api/strava/sync
     */
    public function sync()
    {
        // Asumsi user_id = 1 (Demo)
        $userId = 1;
        $bikeId = $this->request->getVar('bike_id'); // ID Sepeda yang digunakan

        if (!$bikeId) {
            return $this->failValidationErrors('bike_id wajib diisi untuk tujuan sinkronisasi.');
        }

        $integrationModel = new UserIntegrationModel();
        $stravaData = $integrationModel->where('user_id', $userId)->where('provider', 'strava')->first();

        if (!$stravaData) {
            return $this->failNotFound('Akun Strava belum terhubung.');
        }

        // Catatan: Jika token expires_at sudah lewat, sistem perlu merefresh token (Logika refresh_token belum diimplementasi penuh untuk kesederhanaan).
        
        $activities = $this->stravaService->getActivities($stravaData['access_token']);
        
        if ($activities && is_array($activities)) {
            $activityModel = new ActivityModel();
            $syncedCount = 0;

            foreach ($activities as $act) {
                // Konversi tipe (Strava menggunakan meter, kita ubah ke km)
                $distanceKm = round($act['distance'] / 1000);
                $durationSec = $act['moving_time'];

                // Hindari duplikasi
                $isExists = $activityModel->where('strava_activity_id', $act['id'])->first();
                if (!$isExists) {
                    $activityModel->insert([
                        'bike_id' => $bikeId,
                        'strava_activity_id' => $act['id'],
                        'date' => date('Y-m-d', strtotime($act['start_date'])),
                        'distance_km' => $distanceKm,
                        'duration' => $durationSec,
                        'notes' => 'Strava Sync: ' . $act['name']
                    ]);
                    $syncedCount++;
                }
            }

            return $this->respond([
                'message' => 'Sinkronisasi selesai',
                'synced_activities_count' => $syncedCount
            ]);
        }

        return $this->fail('Gagal menarik data aktivitas dari Strava.');
    }
}
