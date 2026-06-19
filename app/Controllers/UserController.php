<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;

class UserController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $roleModel = new RoleModel();

        $db = \Config\Database::connect();
        $builder = $db->table('users');
        $builder->select('users.*, roles.name as role_name');
        $builder->join('roles', 'roles.id = users.role_id', 'left');
        $data['users'] = $builder->get()->getResultArray();
        
        $data['roles'] = $roleModel->findAll();

        return view('users/index', $data);
    }

    public function updateRole()
    {
        $userModel = new UserModel();
        
        $userId = $this->request->getPost('user_id');
        $roleId = $this->request->getPost('role_id');

        if ($userId && $roleId) {
            $userModel->update($userId, ['role_id' => $roleId]);
            return redirect()->to('/users')->with('success', 'Hak akses berhasil diperbarui!');
        }

        return redirect()->to('/users')->with('error', 'Gagal memperbarui hak akses');
    }
}
