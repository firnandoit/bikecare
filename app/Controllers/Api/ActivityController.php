<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ActivityModel;

class ActivityController extends BaseController
{
    use ResponseTrait;

    public function index($bikeId = null)
    {
        $model = new ActivityModel();
        if ($bikeId) {
            $data = $model->where('bike_id', $bikeId)->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function create()
    {
        $model = new ActivityModel();
        $data = [
            'bike_id' => $this->request->getVar('bike_id'),
            'date' => $this->request->getVar('date'),
            'distance_km' => $this->request->getVar('distance_km'),
            'duration' => $this->request->getVar('duration'),
            'notes' => $this->request->getVar('notes'),
        ];

        // Inserting activity will automatically trigger addBikeTotalKm callback to update bike's total KM.
        if ($model->insert($data)) {
            $data['id'] = $model->getInsertID();
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($model->errors());
    }
}
