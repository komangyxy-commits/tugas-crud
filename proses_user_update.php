<?php
    require_once 'classes/users.php';
    $users = new Users();

        // jika idak dari form dia akan error
    if ($_SERVER['REQUEST_METHOD'] == 'POST'){
        $nama = $_POST['nama'];
        $email = $_POST['email'];
        $id = $_POST['id'];
        
        if($users->update($id, $nama, $email)){
            echo "<script>alert('Berhasil Update Data');window.location='formUser.php'</script>";
        }else{
            echo "<script>alert('Gagal Update Data');window.location='formUser.php'</script>";
        }
    }else{
        echo "Data Tidak Valid";
    }
    
?>
