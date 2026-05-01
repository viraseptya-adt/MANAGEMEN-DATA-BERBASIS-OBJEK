<?php

class Skincare {

    private $conn;
    private $table = "skincare";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        return mysqli_query($this->conn, "SELECT * FROM $this->table");
    }

    public function create($nama, $brand, $jenis, $harga, $stok) {
        $query = "INSERT INTO skincare (nama_produk, brand, jenis, harga, stok)
                  VALUES ('$nama','$brand','$jenis','$harga','$stok')";
        return mysqli_query($this->conn, $query);
    }

    public function delete($id) {
        return mysqli_query($this->conn, "DELETE FROM skincare WHERE id=$id");
    }

    public function getById($id) {
        return mysqli_query($this->conn, "SELECT * FROM skincare WHERE id=$id");
    }

    public function update($id, $nama, $brand, $jenis, $harga, $stok) {
        $query = "UPDATE skincare SET
                    nama_produk='$nama',
                    brand='$brand',
                    jenis='$jenis',
                    harga='$harga',
                    stok='$stok'
                  WHERE id=$id";
        return mysqli_query($this->conn, $query);
    }
}