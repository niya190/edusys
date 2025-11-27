<?php

namespace App\Controllers\Admin; // Perhatikan namespacenya

use App\Controllers\BaseController; // Pastikan extends BaseController

class Dashboard extends BaseController
{
    public function index()
    {
        // Untuk saat ini, kita hanya tampilkan view
        // Nanti kita bisa kirim data (misal: jumlah mahasiswa, dosen, dll)
        return view('admin/dashboard_view');
    }
}