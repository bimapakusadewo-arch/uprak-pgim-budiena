<?php

require_once '../db.php';
$conn = conn();

$getid = $_GET['id'];
$sql = "DELETE FROM pelomba WHERE id=$getid";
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