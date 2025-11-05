<?php
// koneksi database
include '1koneksi.php';

// Menangkap data yang di kirim dari form
$kode_mahasiswa   = $_POST['kode_mahasiswa'];
$nama_mahasiswa   = $_POST['nama_mahasiswa'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

// Update data ke database
mysqli_query($koneksi, "update form set nama_mahasiswa='$nama_mahasiswa', nim='$nim', jurusan='$jurusan', alamat='$alamat' where kode_mahasiswa='$kode_mahasiswa'");

// mengalihkan halaman kembali ke index.php
header("location:1index.php");

?>