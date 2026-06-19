<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ActivityModel;

class ActivityController extends BaseController
{
    public function index()
    {
        $userId = session()->get('id');
        
        $db = \Config\Database::connect();
        $builder = $db->table('activities');
        $builder->select('activities.*, bikes.name as bike_name');
        $builder->join('bikes', 'bikes.id = activities.bike_id');
        $builder->where('bikes.user_id', $userId);
        $builder->orderBy('activities.date', 'DESC');
        $data['activities'] = $builder->get()->getResultArray();

        return view('activities/index', $data);
    }

    public function store()
    {
        $model = new ActivityModel();
        $bikeId = $this->request->getPost('bike_id');
        $data = [
            'bike_id'     => $bikeId,
            'date'        => $this->request->getPost('date'),
            'distance_km' => $this->request->getPost('distance_km'),
            'duration'    => $this->request->getPost('duration'),
            'notes'       => $this->request->getPost('notes'),
        ];
        
        $model->insert($data);
        return redirect()->to('/bikes/show/' . $bikeId)->with('success', 'Ride activity added successfully!');
    }
}
