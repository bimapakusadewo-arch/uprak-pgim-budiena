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
            TAMBAH PELOMBA
        </h2>
    </div>
    <div class="flex">
        <form action="action_lomba.php" method="post">
            <div>
                <input type="text" name="nama" placeholder="input nama...">
            </div>
            <div>
                <input type="number" name="umur" placeholder="input umur...">
            </div>
            <div>
                <input type="text" name="lomba" placeholder="input lomba...">
            </div>
            <div class="judul">
                <button type="submit">Daftar</button>
            </div>
    </div>
    </form>
</body>

</html>