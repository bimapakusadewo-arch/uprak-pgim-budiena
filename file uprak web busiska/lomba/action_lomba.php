<?php

require_once '../db.php';
$conn = conn();

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$lomba = $_POST['lomba'];

$sql = "INSERT INTO pelomba (nama, umur, lomba) VALUES ('$nama', '$umur', '$lomba')";
$result = $conn->query($sql);

if($result == 1) {
    echo "<script>
        alert('berhasil');
        location.href = 'list_lomba.php';
    </script>";
} else {
    echo "<script>
        alert('gagal');
        location.href = 'list_lomba.php';
    </script>";
}