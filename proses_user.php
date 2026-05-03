<?php
    require_once 'classes/users.php';
    $users = new Users();

        // jika idak dari form dia akan error
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        // password di encrypted
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        
        if($users->create($nama, $email, $password)){
            echo "Simpan Data Berhasil";
        }else{
            echo "Simpan Data Gagal";
        }
    }else{
        echo "Data Tidak Valid";
    }
    
?>
