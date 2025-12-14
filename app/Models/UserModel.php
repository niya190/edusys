<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id_user';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    // Update allowedFields sesuai database baru
    protected $allowedFields    = [
        'nama_user', 
        'password_hash', 
        'role', 
        'kode_peran'
    ];

    /**
     * Mengambil data user berdasarkan username
     */
    public function getUserByUsername($username)
    {
        return $this->where('nama_user', $username)->first();
    }
}