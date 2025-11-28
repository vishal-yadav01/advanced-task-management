<?php

namespace App\Filters;

use CodeIgniter\HTTP\ResponsableInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\ResponseInterface;

class PublicFilter implements FilterInterface{
    public function before(RequestInterface $request, $arguments = null)
    {
            $session=\Config\Services::session();
            if($session->get('isLogin')){
                return redirect()->to('dashboard');
            }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {

    }
}