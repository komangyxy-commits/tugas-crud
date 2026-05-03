<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Input User</h2>
    <form action="proses_user.php" method= "POST">
        <label for="nama">Nama :</label>
        <input type="text" name="nama"><br>
        <label for="email">Email : </label>
        <input type="email" name="email"><br>
        <label for="password">Password :</label>
        <input type="password" name="password"><br>
    
        <button type="submit" value="simpan">submit</button>
    </form>

    <hr>
    <h2>Data USer</h2>
    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Action</th>
        </tr>
        <?php
            require_once 'classes/users.php';
            $users = new Users();
            $data = $users->read();
            while($row = $data->fetch_assoc()){
                echo "
                    <tr>
                        <td>{$row['id']}</td>
                        <td>{$row['nama']}</td>
                        <td>{$row['email']}</td>
                        <td>
                            <a href='editUser.php?id={$row['id']}'>edit</a>
                            <a href='hapusUser.php?id={$row['id']}'>Hapus</a>
                        </td>
                    </tr>
                ";
            }
        ?>
    </table>
</body>
</html>