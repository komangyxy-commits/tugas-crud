<?php
    require_once 'config/Database.php';
    class Mahasiswa extends Database{
        private $table = 'Mahasiswa';
       
        public function create($nim, $nama, $jurusan, $alamat, $email, $no_hp){
            $qry = "INSERT INTO $this->table (nim, nama, jurusan, alamat, email, no_hp) VALUES (?,?,?,?,?,?)";
            $stmt = $this->conn->prepare($qry);
            $stmt->bind_param("ssssss", $nim, $nama, $jurusan, $alamat, $email, $no_hp);
            return $stmt->execute();
        }
        
        public function read() {
            $qry = "SELECT * FROM $this->table ";
            return $this->conn->query($qry);
            
        }
     
        public function readByNim($nim){
            $qry = "SELECT * FROM $this->table WHERE nim = ?";
            $stmt = $this->conn->prepare($qry);
            $stmt->bind_param("s", $nim);
            $stmt->execute();
            return $stmt->get_result()->fetch_assoc();
        }
      
        public function update($nim, $nama, $jurusan, $alamat, $email, $no_hp){
            $qry = "UPDATE $this->table SET nama = ?, jurusan = ?, alamat = ?, email = ?, no_hp = ? WHERE nim = ?";
            $stmt = $this->conn->prepare($qry);
            $stmt->bind_param("ssssss", $nama, $jurusan, $alamat, $email, $no_hp, $nim);
            return $stmt->execute();
        }


        public function delete($nim){
            $qry = "DELETE FROM $this->table WHERE nim = ?";
            $stmt = $this->conn->prepare($qry);
            $stmt->bind_param("s", $nim);
            return $stmt->execute();
        }
    }
?>