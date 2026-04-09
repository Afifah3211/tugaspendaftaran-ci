<?php

namespace App\Controllers;

use App\Models\PesertaModel;
use App\Models\WilayahModel;

class Peserta extends BaseController
{
    protected $pesertaModel;
    protected $wilayahModel;

    public function __construct() {
        $this->pesertaModel = new PesertaModel();
        $this->wilayahModel = new WilayahModel();
    }

public function index()
{
    $data = [
        'title'    => 'Pendaftaran Siswa',
        // Tambahkan orderBy('id', 'ASC') agar urutan data tetap terkunci pada ID-nya
        'peserta'  => $this->pesertaModel->orderBy('id', 'ASC')->findAll(),
        'provinsi' => $this->wilayahModel->getProvinsi()
    ];
    return view('peserta_view', $data);
}

public function edit($id)
{
    $peserta = $this->pesertaModel->find($id);
    if (!$peserta) return redirect()->to('/peserta');

    $db = \Config\Database::connect();
    $kab = $db->table('kabko')->where('id', $peserta['idkabko'])->get()->getRowArray();
    $id_prov = $kab ? $kab['id_provinsi'] : null;

    $data = [
        'title'          => 'Edit Siswa',
        // Pastikan di sini juga menggunakan orderBy agar tabel di bawah form tetap urut
        'peserta'        => $this->pesertaModel->orderBy('id', 'ASC')->findAll(),
        'provinsi'       => $this->wilayahModel->getProvinsi(),
        'edit'           => $peserta,
        'id_prov_edit'   => $id_prov,
        'kabupaten_edit' => $this->wilayahModel->getKabupatenKota($id_prov)
    ];
    return view('peserta_view', $data);
}

    public function save() {
        $id = $this->request->getPost('id');
        $fileFoto = $this->request->getFile('foto');
        $fotoLama = $this->request->getPost('foto_lama');

        // Folder disesuaikan ke 'uploads' agar sinkron dengan kode lama
        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move('uploads', $namaFoto); 
            if ($fotoLama && $fotoLama != 'default.jpg' && file_exists('uploads/' . $fotoLama)) {
                unlink('uploads/' . $fotoLama);
            }
        } else {
            $namaFoto = $fotoLama ?: 'default.jpg';
        }

        $saveData = [
            'nama'         => $this->request->getPost('nama'),
            'tempatlahir'  => $this->request->getPost('tempat'),
            'tanggallahir' => $this->request->getPost('tanggal'),
            'agama'        => $this->request->getPost('agama'),
            'alamat'       => $this->request->getPost('alamat'),
            'telepon'      => $this->request->getPost('telp'),
            'jk'           => ($this->request->getPost('jk') == "Pria") ? 1 : 2,
            'hobi'         => is_array($this->request->getPost('hobi')) ? implode(", ", $this->request->getPost('hobi')) : $this->request->getPost('hobi'),
            'foto'         => $namaFoto,
            'idkabko'      => $this->request->getPost('kabkota')
        ];

        if ($id) {
            $this->pesertaModel->update($id, $saveData);
            session()->setFlashdata('pesan', 'Data berhasil diupdate!');
        } else {
            $this->pesertaModel->insert($saveData);
            session()->setFlashdata('pesan', 'Data berhasil disimpan!');
        }
        return redirect()->to('/peserta');
    }
    
   
    public function getKabupaten()
    {
        $idProv = $this->request->getPost('id_prov');
        $kabko = $this->wilayahModel->getKabupatenKota($idProv);
        echo '<select id="kabkota" name="kabkota"><option value="">= Pilih Kabupaten/Kota =</option>';
        foreach ($kabko as $k) {
            echo '<option value="' . $k['id'] . '">' . $k['nama'] . '</option>';
        }
        echo '</select>';
    }

    public function deleteFoto($id)
{
    // 1. Ambil data peserta
    $peserta = $this->pesertaModel->find($id);

    if ($peserta) {
        // 2. Cek apakah fotonya bukan default dan file fisiknya ada
        $pathFoto = $peserta['foto'];
        if ($pathFoto != 'default.jpg' && file_exists($pathFoto)) {
            // 3. Hapus file fisik (misal: 'uploads/pria_2.png')
            unlink($pathFoto);
        }

        // 4. Update database, set kolom foto kembali ke default.jpg
        $this->pesertaModel->update($id, ['foto' => 'default.jpg']);

        session()->setFlashdata('pesan', 'Foto berhasil dihapus!');
    }

    // 5. Kembali ke halaman edit peserta tersebut
    return redirect()->to('/peserta/edit/' . $id);
}
}