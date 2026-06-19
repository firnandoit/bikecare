<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\BikeModel;

class BikeController extends BaseController
{
    use ResponseTrait;

    public function index($userId = null)
    {
        $model = new BikeModel();
        if ($userId) {
            $data = $model->where('user_id', $userId)->findAll();
        } else {
            $data = $model->findAll();
        }
        return $this->respond($data);
    }

    public function show($id = null)
    {
        $model = new BikeModel();
        $data = $model->find($id);
        if ($data) {
            return $this->respond($data);
        }
        return $this->failNotFound('No bike found');
    }

    public function create()
    {
        $model = new BikeModel();
        $data = [
            'user_id' => $this->request->getVar('user_id'),
            'name' => $this->request->getVar('name'),
            'brand' => $this->request->getVar('brand'),
            'model' => $this->request->getVar('model'),
            'type' => $this->request->getVar('type'),
            'total_km' => $this->request->getVar('total_km') ?? 0,
        ];

        if ($model->insert($data)) {
            $data['id'] = $model->getInsertID();
            return $this->respondCreated($data);
        }
        return $this->failValidationErrors($model->errors());
    }

    public function update($id = null)
    {
        $model = new BikeModel();
        $data = $this->request->getRawInput();
        if ($model->update($id, $data)) {
            return $this->respond(['message' => 'Bike updated successfully']);
        }
        return $this->failValidationErrors($model->errors());
    }

    public function delete($id = null)
    {
        $model = new BikeModel();
        if ($model->find($id)) {
            $model->delete($id);
            return $this->respondDeleted(['id' => $id, 'message' => 'Bike deleted']);
        }
        return $this->failNotFound('No bike found');
    }
}
