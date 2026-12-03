<?php

// koneksi kedatabase

function conn(){
    $conn = new mysqli('localhost', 'root', '', 'lomba');
    return $conn;
}
?>