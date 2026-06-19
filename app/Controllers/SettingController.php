<?php

namespace App\Controllers;

use App\Models\SettingModel;

class SettingController extends BaseController
{
    public function index()
    {
        $settingModel = new SettingModel();
        $data['settings'] = $settingModel->findAll();
        
        return view('settings/index', $data);
    }

    public function update()
    {
        $settingModel = new SettingModel();
        $postData = $this->request->getPost();

        // Expecting input names matching setting keys, e.g. <input name="app_name">
        foreach ($postData as $key => $value) {
            $setting = $settingModel->where('key', $key)->first();
            if ($setting) {
                $settingModel->update($setting['id'], ['value' => $value]);
            }
        }

        return redirect()->to('/settings')->with('message', 'Settings updated successfully');
    }
}
