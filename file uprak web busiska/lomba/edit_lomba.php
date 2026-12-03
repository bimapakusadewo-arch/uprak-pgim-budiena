<?php

require_once '../db.php';
$conn = conn();

$getid = $_GET['id'];

$nama = $_POST['nama'];
$umur = $_POST['umur'];
$lomba = $_POST['lomba'];

$sql = "UPDATE pelomba SET nama = '$nama', umur ='$umur', lomba = '$lomba' WHERE id=$getid";
$result = $conn->query($sql);

if ($result == 1) {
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
?>