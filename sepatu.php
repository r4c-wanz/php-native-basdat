<?php
require 'koneksi.php';
$query = mysqli_query($koneksi, "select * from sepatu");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Sepatu</title>
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="4">
        <?php while($data = mysqli_fetch_array($query)) : ?>
        <tr>
            <td><?= $data['kd_spatu'] ?></td>
            <td><?= $data['merk'] ?></td>
            <td><?= $data['ukuran'] ?></td>
            <td><?= $data['harga'] ?></td>
        </tr>
        <?php endwhile ?>
    </table>
</body>
</html>