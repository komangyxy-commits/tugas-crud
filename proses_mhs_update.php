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
        
        if($mahasiswa->update($nim, $nama, $jurusan, $alamat, $email, $no_hp)){
            echo "<script>alert('Berhasil Update Data');window.location='formMhs.php'</script>";
        }else{
            echo "<script>alert('Gagal Update Data');window.location='formMhs.php'</script>";
        }
    }else{
        echo "Data Tidak Valid";
    }
?>