<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\UserModel;

class AuthController extends BaseController
{
    use ResponseTrait;

    public function login()
    {
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = $this->request->getVar('password');

        $user = $model->where('email', $email)->first();

        if (!$user) {
            return $this->failNotFound('Email not found');
        }

        $verify = password_verify($password, $user['password']);
        if (!$verify) {
            return $this->fail('Wrong password', 400);
        }

        // For simple usage without JWT, we just return the user data.
        // In a real flutter app, you should return a JWT Token here.
        return $this->respond([
            'status' => 200,
            'message' => 'Login successful',
            'data' => [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email']
            ]
        ]);
    }

    public function register()
    {
        $rules = [
            'username' => 'required|min_length[3]|max_length[50]',
            'email'    => 'required|min_length[6]|max_length[100]|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $model = new UserModel();
        $data = [
            'username' => $this->request->getVar('username'),
            'email'    => $this->request->getVar('email'),
            'password' => $this->request->getVar('password')
        ];
        
        if($model->insert($data)) {
            return $this->respondCreated(['message' => 'User registered successfully']);
        }

        return $this->failServerError('Failed to register user');
    }
}
