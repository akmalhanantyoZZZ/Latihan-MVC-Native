<?php

require_once '../config/database.php';

class InfoBaru {
    public function ambilSemuaInfo() {
        $conn = koneksiDatabase();
        $hasil = mysqli_query($conn, "SELECT * FROM info");
        return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    }
}