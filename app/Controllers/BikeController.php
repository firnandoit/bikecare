<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BikeModel;
use App\Models\ComponentModel;
use App\Models\ActivityModel;

class BikeController extends BaseController
{
    public function index()
    {
        $bikeModel = new BikeModel();
        $userId = session()->get('id');
        $data['bikes'] = $bikeModel->where('user_id', $userId)->findAll();
        return view('bikes/index', $data);
    }

    public function store()
    {
        $model = new BikeModel();
        $data = [
            'user_id'  => session()->get('id'),
            'name'     => $this->request->getPost('name'),
            'brand'    => $this->request->getPost('brand'),
            'model'    => $this->request->getPost('model'),
            'type'     => $this->request->getPost('type'),
            'total_km' => $this->request->getPost('total_km') ?? 0,
        ];
        
        $model->insert($data);
        return redirect()->to('/dashboard')->with('success', 'Bike added successfully');
    }

    public function show($id)
    {
        $bikeModel = new BikeModel();
        $compModel = new ComponentModel();
        $actModel = new ActivityModel();

        $bike = $bikeModel->where('user_id', session()->get('id'))->find($id);
        if (!$bike) {
            return redirect()->to('/dashboard')->with('error', 'Bike not found');
        }

        $data = [
            'bike' => $bike,
            'components' => $compModel->where('bike_id', $id)->findAll(),
            'activities' => $actModel->where('bike_id', $id)->orderBy('date', 'DESC')->findAll(),
        ];

        return view('bikes/show', $data);
    }
}
