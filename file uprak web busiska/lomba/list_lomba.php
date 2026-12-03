<?php
require_once '../db.php';
$conn = conn();
$sql = "SELECT * FROM pelomba";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link rel="stylesheet" href="styles.css">

<body>
    <div class="judul">
        <h2>DAFTAR PELOMBA</h2>
    </div>
    <div class="flex">
        <table border="1">
            <tr>
                <th>nama</th>
                <th>umur</th>
                <th>lomba</th>
                <th>action</th>
            </tr>
    </div>
    <?php
        while ($data = $result->fetch_assoc()){
        ?>
    <tr>
        <td><?php echo $data['nama'] ?></td>
        <td><?php echo $data['umur'] ?></td>
        <td><?php echo $data['lomba'] ?></td>
        <td>
            <a href="delete_lomba.php?id=<?=$data['id']?>">DELETE</a>
            <a href="edit_form_lomba.php?id=<?=$data['id']?>">EDIT</a>
        </td>
    </tr>

    <?php } ?>

    </table>
    <div class="judul">
        <a href="lomba.php">Tambah Data Pelomba</a>
    </div>
</body>

</html>