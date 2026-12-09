<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        // Super Admin boleh semuanya
        $roles = session()->get('roles') ?? [];
        if (in_array('super-admin', $roles, true)) {
            return;
        }

        $owned = session()->get('permissions') ?? [];

        // Argumen: satu atau beberapa permission, minimal satu harus dimiliki
        foreach ((array) $arguments as $needed) {
            if (in_array($needed, $owned, true)) {
                return;
            }
        }

        return service('response')->setStatusCode(403)
            ->setBody(view('errors/forbidden'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}