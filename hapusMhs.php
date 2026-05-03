<?php
    require_once 'classes/Mahasiswa.php';
    $mahasiswa = new Mahasiswa();
        $nim = $_GET['nim'];
        
        if($mahasiswa->delete($nim)){
            echo "<script>alert('Berhasil hapus Data');window.location='formMhs.php'</script>";
        }else{
            echo "<script>alert('Gagal hapus Data');window.location='formMhs.php'</script>";
        }
?>
