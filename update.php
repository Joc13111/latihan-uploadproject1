<!DOCTYPE html>
<html lang="en">
<head>
    <title>CRUD PHP KELAS XI RPL 2</title>
    <link rel="stylesheet" href="style.css"/>
</head>
<body>

    <h2>CRUD DATA SISWA SMKN 11 MALANG</h2>
    <br/>
    <a href="1index.php">KEMBALI</a>
    <br/>
    <br/>
    <h3>EDIT DATA SISWA</h3>

    <?php
    include '1koneksi.php';
    $kode_mahasiswa =$_GET['kode_mahasiswa'];
    $data = mysqli_query($koneksi, "select * from form where kode_mahasiswa='$kode_mahasiswa'");
    while($d = mysqli_fetch_array($data)){
        ?>
        <form method="post" action="ubah.php">
            <table>
                <tr>
                    <td>Nama</td>
                    <td>
                        <input type="hidden" name="kode_mahasiswa" value="<?php echo $d['kode_mahasiswa']; ?>">
                        <input type="text" name="nama_mahasiswa" value="<?php echo $d['nama_mahasiswa']; ?>">
                    </td>
                </tr>
                <tr>
                    <td>NIM</td>
                    <td><input type="number" name="nim" value="<?php echo $d['nim']; ?>"></td>
                </tr>
                <tr>
                    <td>Jurusan</td>
                    <td><input type="text" name="jurusan" value="<?php echo $d['jurusan']; ?>"></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td><input type="text" name="alamat" value="<?php echo $d['alamat']; ?>"></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="SIMPAN"></td>
                    <input type="hidden" name="kode_mahasiswa" value=" <?php echo $d['kode_mahasiswa']; ?>">
                </tr>
            </table>
        </form>
        <?php

    }
    ?>
</body>
</html>