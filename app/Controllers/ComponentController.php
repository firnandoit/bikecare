<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ComponentModel;

class ComponentController extends BaseController
{
    public function index()
    {
        $model = new ComponentModel();
        $userId = session()->get('id');
        
        $db = \Config\Database::connect();
        $builder = $db->table('components');
        $builder->select('components.*, bikes.name as bike_name');
        $builder->join('bikes', 'bikes.id = components.bike_id');
        $builder->where('bikes.user_id', $userId);
        $data['components'] = $builder->get()->getResultArray();
        
        $healthService = new \App\Services\ComponentHealthService();
        $bikeModel = new \App\Models\BikeModel();
        
        foreach ($data['components'] as &$comp) {
            $bike = $bikeModel->find($comp['bike_id']);
            $comp['health'] = $healthService->calculateHealth($comp, $bike ? $bike['total_km'] : 0);
        }

        return view('components/index', $data);
    }

    public function store()
    {
        $model = new ComponentModel();
        $bikeId = $this->request->getPost('bike_id');
        $data = [
            'bike_id'                 => $bikeId,
            'name'                    => $this->request->getPost('name'),
            'category'                => $this->request->getPost('category'),
            'brand'                   => $this->request->getPost('brand'),
            'install_date'            => $this->request->getPost('install_date'),
            'install_km'              => $this->request->getPost('install_km'),
            'replacement_interval_km' => $this->request->getPost('replacement_interval_km'),
            'notes'                   => $this->request->getPost('notes'),
        ];
        
        $model->insert($data);
        return redirect()->to('/bikes/show/' . $bikeId)->with('success', 'Component added successfully!');
    }
}
