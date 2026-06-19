<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\ComponentModel;

class ComponentController extends BaseController
{
    use ResponseTrait;

    public function index($bikeId = null)
    {
        $model = new ComponentModel();
        if ($bikeId) {
            $data = $model->where('bike_id', $bikeId)->findAll();
            $bikeModel = new \App\Models\BikeModel();
            $bike = $bikeModel->find($bikeId);
            $bikeTotalKm = $bike ? $bike['total_km'] : 0;
            
            $healthService = new \App\Services\ComponentHealthService();
            foreach ($data as &$comp) {
                $comp['health'] = $healthService->calculateHealth($comp, $bikeTotalKm);
            }
        } else {
            $data = $model->findAll();
            // Note: getting health for all components without bikeId is heavy, 
            // usually you fetch by bikeId.
        }
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new ComponentModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('No component found');
    }

    public function create()
    {
        $model = new ComponentModel();
        $data = [
            'bike_id' => $this->request->getVar('bike_id'),
            'name' => $this->request->getVar('name'),
            'category' => $this->request->getVar('category'),
            'brand' => $this->request->getVar('brand'),
            'install_date' => $this->request->getVar('install_date'),
            'install_km' => $this->request->getVar('install_km'),
            'replacement_interval_km' => $this->request->getVar('replacement_interval_km'),
            'notes' => $this->request->getVar('notes'),
        ];

        if ($model->insert($data)) {
            $data['id'] = $model->getInsertID();
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($model->errors());
    }

    public function update($id = null)
    {
        $model = new ComponentModel();
        $data = $this->request->getRawInput();
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Component updated successfully']);
        }
        return $this->failValidationErrors($model->errors());
    }

    public function delete($id = null)
    {
        $model = new ComponentModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['id' => $id, 'message' => 'Component deleted']);
        }
        return $this->failNotFound('No component found');
    }
}
