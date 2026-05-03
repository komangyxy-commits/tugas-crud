<?php
    require_once 'classes/users.php';
    $users = new Users();
        $id = $_GET['id'];
        
        if($users->delete($id)){
            echo "<script>alert('Berhasil hapus Data');window.location='formUser.php'</script>";
        }else{
            echo "<script>alert('Gagal hapus Data');window.location='formUser.php'</script>";
        }
?>
