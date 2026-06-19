<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\BikeModel;

class ActivityModel extends Model
{
    protected $table            = 'activities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['bike_id', 'strava_activity_id', 'date', 'distance_km', 'duration', 'notes'];

    protected bool $allowEmptyInserts = false;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = ['addBikeTotalKm'];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    protected function addBikeTotalKm(array $data)
    {
        if (isset($data['data']['distance_km']) && isset($data['data']['bike_id'])) {
            $bikeModel = new BikeModel();
            $bike = $bikeModel->find($data['data']['bike_id']);
            if ($bike) {
                $newTotal = $bike['total_km'] + $data['data']['distance_km'];
                $bikeModel->update($bike['id'], ['total_km' => $newTotal]);
            }
        }
        return $data;
    }
}
