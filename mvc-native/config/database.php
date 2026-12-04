<?php

function koneksiDatabase() {
    $host = 'localhost';
    $user = 'root';
    $pass = '';
    $db   = 'db_latihan_mvc';

    return mysqli_connect($host, $user, $pass, $db);
}