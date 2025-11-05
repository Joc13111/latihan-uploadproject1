<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel = "stylesheet" href="style.css?v=<?= time()?>">
</head>
<body>
    <a href="2tambah.php">+ TAMBAH SISWA</a>
    <br>
    <br>
    <table border="1">
        <tr>
            <th>NO</th>
            <th>Nama</th>
            <th>NISN</th>
            <th>Alamat</th>
            <th>Opsi</th>
        </tr>
        <?php
        include '1koneksi.php';
        $no = 1;
        $data = mysqli_query($koneksi, "select * from form");
        while($d = mysqli_fetch_array($data)){
            ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo $d['kode_mahasiswa']; ?></td>
                <td><?php echo $d['nama_mahasiswa']; ?></td>
                <td><?php echo $d['nim']; ?></td>
                <td><?php echo $d['jurusan']; ?></td>
                <td><?php echo $d['alamat']; ?></td>
                <td>
                    <a href="update.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>">UPDATE</a>
                    <a href="delete.php?kode_mahasiswa=<?php echo $d['kode_mahasiswa']; ?>">DELETE</a>
                </td>
            </tr>
            <?php

        }
        ?>
    </table>
</body>
</html>