<!DOCTYPE html>
<html>
<head>
    <link rel = "stylesheet" href="style.css?v=<?= time()?>">
</head>

<body>
 <h2>CRUD DATA MAHASISWA</h2>

    <h3>TAMBAH DATA SISWA</h3>
    <form method="post" action="3tambahaksi.php">
        <fieldset style="color: brown;">
            <legend>FORM TAMBAH DATA MAHASISWA</legend>    
                <table>
                    <tr>
                        <td>KODE MAHASISWA</td>
                        <td><input type="text" name="kode_mahasiswa"></td>
                    </tr>
                    <tr>
                        <td>NAMA MAHASISWA</td>
                        <td><input type="text" name="nama_mahasiswa"></td>
                    </tr>
                    <tr>
                        <td>NIM</td>
                        <td><input type="number" name="nim"></td>
                    </tr>
                    <tr>
                        <td>JURUSAN</td>
                        <td><input type="text" name="jurusan"></td>
                    </tr>
                    <tr>
                        <td>ALAMAT</td>
                        <td><input type="text" name="alamat"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td><input type="submit" name="SIMPAN"></td>
                    </tr>
                </table>
            </legend>
        </fieldset>
    </form>

    <br/>
    <a href="1index.php">KEMBALI</a>
    
</body>
</html>