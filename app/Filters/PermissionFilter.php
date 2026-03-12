<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class PermissionFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }
        $module = $arguments[0] ?? null;
        $permission = $arguments[1] ?? null;

        if (!$module || !$permission) {
            return redirect()->back()->with('error', 'Filtro mal configurado.');
        }

        if (!can($module, $permission)) {
            return redirect()->back()->with('error', 'No tienes permiso para acceder a esta sección.');
        }

        return true;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // No se usa
    }
}
