<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Data User</h2>
    <?php
        require_once 'classes/users.php';
        $users = new Users;
        $data = $users->readByID($_GET['id']);
    ?>
    <form action="proses_user_update.php" method= "POST">
        <label for="nama">Nama :</label>
        <input type="hidden" name="id" value ="<?= $data['id'] ?>"><br>
        <input type="text" name="nama" value ="<?= $data['nama'] ?>"><br> 
        <label for="email">Email : </label><br> 
        <input type="email" name="email" value ="<?= $data['email'] ?>"><br>

    
        <button type="submit" value="simpan">Update</button>
    </form>
</body>
</html>