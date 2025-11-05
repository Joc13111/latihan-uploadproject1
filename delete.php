<?php
// koneksi database
include '1koneksi.php';

// Menangkap data id yang di kirim dari url
$kode_mahasiswa = $_GET['kode_mahasiswa'];

// Menghapus data dari database
mysqli_query($koneksi,"delete from form where kode_mahasiswa='$kode_mahasiswa'");

// Mengalihkan halaman kembali ke index.php
header("location:1index.php");

?>
