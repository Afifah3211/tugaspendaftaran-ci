<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Pendaftaran Siswa</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <style>
    body {
        font-family: 'Segoe UI', Poppins, sans-serif;
        background-color: #F8F9FA;
        margin: 40px;
    }

    h2 {
        color: #3A4F7A;
    }

    .alert {
        padding: 10px 16px;
        border-radius: 6px;
        margin-bottom: 16px;
        width: 750px;
    }

    .alert-success {
        background: #C8E6C9;
        color: #1B5E20;
        border: 1px solid #A5D6A7;
    }

    .alert-error {
        background: #FFCDD2;
        color: #B71C1C;
        border: 1px solid #EF9A9A;
    }

    /* Kotak form */
    .container {
        background-color: #E3F2FD;
        padding: 30px;
        border-radius: 12px;
        width: 750px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }

    /* Tabel form */
    .form-table {
        width: 100%;
        border-collapse: collapse;
    }

    .form-table td {
        padding: 8px;
        vertical-align: middle;
    }

    .form-table td:first-child {
        width: 220px;
        font-weight: 600;
    }

    .form-table td:nth-child(2) {
        width: 20px;
        text-align: center;
        font-weight: bold;
    }

    /* Input, select, textarea */
    input,
    select,
    textarea {
        padding: 6px;
        border-radius: 6px;
        border: 1px solid #B0BEC5;
        font-family: inherit;
        width: 100%;
        box-sizing: border-box;
    }

    input[type="radio"],
    input[type="checkbox"],
    input[type="file"] {
        width: auto;
    }

    input[type="submit"] {
        background-color: #81C784;
        color: white;
        border: none;
        padding: 10px 25px;
        cursor: pointer;
        font-weight: 600;
        border-radius: 6px;
        width: auto;
    }

    input[type="submit"]:hover {
        background-color: #66BB6A;
    }

    /* Tabel data */
    .data-table {
        border-collapse: collapse;
        margin-top: 10px;
        width: 100%;
        max-width: 960px;
        background-color: white;
        border: 1px solid #000;
    }

    .data-table th,
    .data-table td {
        border: 1px solid #000;
        padding: 8px;
        text-align: center;
        vertical-align: middle;
    }

    .data-table thead tr:first-child th {
        background-color: #F3E5F5;
        color: #4A148C;
        font-weight: 700;
    }

    .data-table thead tr:last-child th {
        background-color: #CE93D8;
        color: #4A148C;
        font-size: 13px;
    }

    .data-table tbody tr:hover {
        background-color: #F3E5F5;
    }

    /* Tombol Edit & Hapus */
    .btn {
        padding: 5px 12px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        font-size: 13px;
        font-weight: 600;
    }

    .btn-warning {
    background-color: #FFA726;
    color: white;
    padding: 5px 12px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
}

    .btn-danger {
        background-color: #EF5350;
        color: white;
        padding: 5px 12px;
    border-radius: 4px;
    text-decoration: none;
    display: inline-block;
    }

  
    </style>
</head>

<body>



<div class="container">
    <h2>Formulir Pendaftaran Siswa</h2>
    
    <form action="<?= base_url('peserta/save') ?>" method="post" enctype="multipart/form-data" onsubmit="return validasiForm()">
        
        <input type="hidden" name="id" value="<?= isset($edit) ? $edit['id'] : '' ?>">
        <input type="hidden" name="foto_lama" value="<?= isset($edit) ? $edit['foto'] : '' ?>">
        
        <table class="form-table">
            <tr>
                <td>Nama</td><td>:</td>
                <td><input type="text" id="nama" name="nama" value="<?= isset($edit) ? $edit['nama'] : '' ?>"></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td><td>:</td>
                <td><input type="text" name="tempat" value="<?= isset($edit) ? $edit['tempatlahir'] : '' ?>"></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td><td>:</td>
                <td><input type="date" name="tanggal" value="<?= isset($edit) ? $edit['tanggallahir'] : '' ?>"></td>
            </tr>
            <tr>
                <td>Agama</td><td>:</td>
                <td>
                    <select name="agama">
                        <?php foreach (["Islam","Kristen","Hindu","Budha"] as $ag): ?>
                            <option value="<?= $ag ?>" <?= (isset($edit) && $edit['agama'] == $ag) ? 'selected' : '' ?>><?= $ag ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Provinsi</td><td>:</td>
                <td>
                    <select name="id_provinsi" onchange="getDataKabupaten(this.value)">
                        <option value="">= Pilih Provinsi =</option>
                        <?php foreach ($provinsi as $prov): ?>
                            <option value="<?= $prov['id'] ?>" <?= (isset($id_prov_edit) && $id_prov_edit == $prov['id']) ? 'selected' : '' ?>>
                                <?= $prov['nama'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Kabupaten/Kota</td><td>:</td>
                <td>
                    <div id="divKabko">
                        <select id="kabkota" name="kabkota">
                            <option value="">= Pilih Kabupaten/Kota =</option>
                            <?php if (isset($kabupaten_edit)): ?>
                                <?php foreach ($kabupaten_edit as $kab): ?>
                                    <option value="<?= $kab['id'] ?>" <?= ($edit['idkabko'] == $kab['id']) ? 'selected' : '' ?>>
                                        <?= $kab['nama'] ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </div>
                </td>
            </tr>
            <tr>
                <td>Alamat</td><td>:</td>
                <td><textarea name="alamat" rows="3"><?= isset($edit) ? $edit['alamat'] : '' ?></textarea></td>
            </tr>
            <tr>
                <td>No Telp</td><td>:</td>
                <td><input type="text" id="telp" name="telp" value="<?= isset($edit) ? $edit['telepon'] : '' ?>"></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td><td>:</td>
                <td>
                    <?php $jkVal = isset($edit) ? $edit['jk'] : ''; ?>
                    <input type="radio" name="jk" value="1" <?= $jkVal == "1" ? "checked" : "" ?>> Pria &nbsp;
                    <input type="radio" name="jk" value="2" <?= $jkVal == "2" ? "checked" : "" ?>> Wanita
                </td>
            </tr>
            <tr>
                <td>Hobi</td><td>:</td>
                <td>
                    <?php
                    $hobiDipilih = (isset($edit) && $edit['hobi']) ? explode(", ", $edit['hobi']) : [];
                    foreach (["Membaca","Menulis","Olahraga"] as $h) {
                        $checked = in_array($h, $hobiDipilih) ? "checked" : "";
                        echo "<label><input type='checkbox' name='hobi[]' value='$h' $checked> $h </label> &nbsp;";
                    }
                    ?>
                </td>
           <tr>
<tr>
    <td>Foto</td><td>:</td>
    <td>
        <input type="file" name="foto" accept="image/*">
        
        <?php if (isset($edit) && $edit['foto'] && $edit['foto'] != 'default.jpg'): ?>
            <div style="margin-top:8px; display:flex; gap:10px; align-items:center;">
                <img src="<?= base_url('uploads/' . $edit['foto']) ?>" width="70" style="border-radius:6px;">
            </div>
        <?php endif; ?>
    </td>
</tr>

    <tr>
        <td></td><td></td>
        <td style="padding-top: 20px;">
            <button type="submit" class="btn-submit" style="background-color: #66BB6A; color: white; padding: 10px 25px; border: none; border-radius: 6px; cursor: pointer; font-weight: bold; font-size: 14px;">
                <?= isset($edit) ? 'UPDATE DATA' : 'SUBMIT DATA' ?>
            </button>

            <?php if (isset($edit)): ?>
                <a href="<?= base_url('peserta') ?>" style="margin-left: 15px; text-decoration: none; color: #666; font-weight: bold; font-size: 14px;">
                    Batal
                </a>
            <?php endif; ?>
        </td>
    </tr>
    </table>
</form>

</div>

<h2>Data Siswa</h2>
<table class="data-table">
    <thead>
        <tr>
            <th rowspan="2">Nama</th>
            <th colspan="2">Tempat & Tanggal Lahir</th>
            <th rowspan="2">Jenis Kelamin</th>
            <th rowspan="2">Alamat</th>
            <th rowspan="2">Telepon</th>
            <th rowspan="2">Agama</th>
            <th rowspan="2">Hobi</th>
            <th rowspan="2">Foto</th>
            <th rowspan="2">Aksi</th>
        </tr>
        <tr>
            <th>Tempat</th>
            <th>Tanggal</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($peserta)): ?>
            <?php foreach ($peserta as $row): ?>
                <tr>
                    <td><?= $row['nama'] ?></td>
                    <td><?= $row['tempatlahir'] ?></td>
                    <td><?= $row['tanggallahir'] ?></td>
                    <td>
                        <?php 
                            if ($row['jk'] == 1 || $row['jk'] == 'Pria') echo 'Pria';
                            else echo 'Wanita';
                        ?>
                    </td>
                    <td><?= $row['alamat'] ?></td>
                    <td><?= $row['telepon'] ?></td>
                    <td><?= $row['agama'] ?></td>
                    <td><?= $row['hobi'] ?: '-' ?></td>
                    <td>
                        <?php if (!empty($row['foto']) && $row['foto'] != 'default.jpg'): ?>
                            <?php 
                                // Cek path agar tidak double 'uploads/'
                                $path = (strpos($row['foto'], 'uploads/') === 0) ? $row['foto'] : 'uploads/' . $row['foto']; 
                            ?>
                            <img src="<?= base_url($path) ?>" width="60" style="border-radius:4px;">
                        <?php else: ?>
                            <small>No Photo</small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <div style="display:flex; gap:5px; justify-content:center;">
                            <a href="<?= base_url('peserta/edit/' . $row['id']) ?>" class="btn-warning" style="text-decoration:none; padding:5px 10px; color:white; border-radius:4px; font-weight:bold; background-color:#FFA726;">Edit</a>
                            
                            <a href="<?= base_url('peserta/delete/' . $row['id']) ?>" class="btn-danger" style="text-decoration:none; padding:5px 10px; color:white; border-radius:4px; font-weight:bold; background-color:#EF5350;" onclick="return confirm('Hapus data <?= $row['nama'] ?>?')">Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="10" style="padding:20px; color:#999;">Belum ada data peserta.</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<script>
function validasiForm() {
    var nama = document.getElementById("nama").value.trim();
    var telp = document.getElementById("telp").value.trim();
    if (nama == "") { alert("Nama tidak boleh kosong!"); return false; }
    if (telp == "") { alert("No Telp tidak boleh kosong!"); return false; }
    return true;
}

function getDataKabupaten(idProvinsi){
    if(idProvinsi == "") {
        $("#divKabko").html('<select name="kabkota"><option value="">= Pilih Kabupaten/Kota =</option></select>');
        return;
    }
    $.ajax({
        type: 'POST',
        url: "<?= base_url('peserta/getKabupaten') ?>",
        data: "id_prov=" + idProvinsi,
        success: function(hasil) {
            $("#divKabko").html(hasil);
        }
    });
}
</script>
</body>
</html>