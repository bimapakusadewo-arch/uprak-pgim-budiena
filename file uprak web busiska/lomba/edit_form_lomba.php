<?php
require_once '../db.php';
$conn = conn();
$getid = $_GET['id'];
$sql = "SELECT * FROM  pelomba WHERE id = '$getid'";
$result = $conn->query($sql);
while ($data = $result->fetch_assoc()){
    $nama =$data['nama'];
    $umur =$data['umur'];
    $lomba =$data['lomba'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styles.css">
</head>

<body>
    <div class="judul">
        <h2>
            EDIT DAFTAR PELOMBA
        </h2>
    </div>
    <div class="flex">
        <form action="edit_lomba.php?id=<?= $getid ?>" method="post">
            <div>
                <input type="text" name="nama" value="<?= $nama?>">
            </div>
            <div>
                <input type="number" name="umur" value="<?= $umur?>">
            </div>
            <div>
                <input type="text" name="lomba" value="<?= $lomba ?>">
            </div>
            <div class="judul">
                <button type="submit">EDIT</button>
            </div>
    </div>
    </form>
</body>

</html>