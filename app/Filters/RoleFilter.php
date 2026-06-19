<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // $arguments contains the required role(s) passed in the route configuration.
        // e.g. ['filter' => 'role:1'] (Admin)
        
        $session = session();
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        $userRoleId = $session->get('role_id');

        // If no specific role arguments are required, allow access
        if (empty($arguments)) {
            return;
        }

        // Check if the user's role is in the allowed arguments
        if (!in_array($userRoleId, $arguments)) {
            // Role not authorized
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }
}
