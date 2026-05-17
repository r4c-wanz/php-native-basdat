<?php
require 'koneksi.php';
$query = mysqli_query($koneksi, "select * from pembeli");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Pembeli</title>
</head>
<body>
    <table border="1" cellspacing="0" cellpadding="4">
        <?php while($data = mysqli_fetch_array($query)) : ?>
        <tr>
            <td><?= $data['id_pembeli'] ?></td>
            <td><?= $data['nm_pembeli'] ?></td>
            <td><?= $data['alamat'] ?></td>
            <td><?= $data['no_hp'] ?></td>
        </tr>
        <?php endwhile ?>
    </table>
</body>
</html>