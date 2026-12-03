<?php

// koneksi kedatabase

function conn(){
    $conn = new mysqli('localhost', 'root', '', 'sekolah');
    return $conn;
}
?>