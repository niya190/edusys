<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Dashboard extends BaseController
{
    public function index()
    {
        $session = session();
        $role = $session->get('role');

        switch ($role) {
            case 'admin':
                return redirect()->to('/admin/dashboard');
            case 'mahasiswa':
                return redirect()->to('/mahasiswa/dashboard');
            case 'kaprodi':
                return redirect()->to('/kaprodi/dashboard'); // Arahkan ke folder Kaprodi
            case 'pimpinan':
                return redirect()->to('/pimpinan/dashboard'); // Arahkan ke folder Pimpinan
            default:
                return redirect()->to('/logout');
        }
    }
}