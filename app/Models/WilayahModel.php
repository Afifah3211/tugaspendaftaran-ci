<?php

namespace App\Models;

use CodeIgniter\Model;

class WilayahModel extends Model
{
    public function getProvinsi()
    {
        return $this->db->table('provinsi')->orderBy('nama', 'ASC')->get()->getResultArray();
    }

    // Tambahkan "= null" agar jika data kosong tidak menyebabkan crash/error Whoops
    public function getKabupatenKota($idProv = null)
    {
        if ($idProv === null) return [];
        
        return $this->db->table('kabko')
                        ->where('id_provinsi', (int)$idProv)
                        ->orderBy('nama', 'ASC')
                        ->get()
                        ->getResultArray();
    }
}