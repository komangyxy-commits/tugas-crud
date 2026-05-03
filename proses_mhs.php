<?php
    require_once 'classes/Mahasiswa.php';
    $mahasiswa = new Mahasiswa();

    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nim = $_POST['nim'];
        $nama = $_POST['nama'];
        $jurusan = $_POST['jurusan'];
        $alamat = $_POST['alamat'];
        $email = $_POST['email'];
        $no_hp = $_POST['no_hp'];
        
        if($mahasiswa->create($nim, $nama, $jurusan, $alamat, $email, $no_hp)){
            echo "Simpan Data Berhasil";
        }else{
            echo "Simpan Data Gagal";
        }
    }else{
        echo "Data Tidak Valid";
    }
?>