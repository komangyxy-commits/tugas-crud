<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Data Mahasiswa</h2>
    <?php
        require_once 'classes/Mahasiswa.php';
        $mahasiswa = new Mahasiswa;
        $data = $mahasiswa->readByNim($_GET['nim']);
    ?>
    <form action="proses_mhs_update.php" method= "POST">
        <label for="nama">Nama :</label>
        <input type="hidden" name="nim" value ="<?= $data['nim'] ?>"><br>
        <input type="text" name="nama" value ="<?= $data['nama'] ?>"><br> 
        <label for="jurusan">Jurusan :</label><br>
        <input type="text" name="jurusan" value ="<?= $data['jurusan'] ?>"><br>
        <label for="alamat">Alamat :</label><br>
        <input type="text" name="alamat" value ="<?= $data['alamat'] ?>"><br>
        <label for="email">Email : </label><br> 
        <input type="email" name="email" value ="<?= $data['email'] ?>"><br>
        <label for="no_hp">No HP :</label><br>
        <input type="text" name="no_hp" value ="<?= $data['no_hp'] ?>"><br>

        <button type="submit" value="simpan">Update</button>
    </form>
</body>
</html>