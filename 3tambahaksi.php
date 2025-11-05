<?php
// Koneksi database
include '1koneksi.php'; // Pastikan koneksi.php ada di folder yang sama!

// Menangkap data yg di kirim dari form
$kode_mahasiswa   = $_POST['kode_mahasiswa'];
$nama_mahasiswa   = $_POST['nama_mahasiswa'];
$nim = $_POST['nim'];
$jurusan = $_POST['jurusan'];
$alamat = $_POST['alamat'];

// Menginput data ke database
mysqli_query($koneksi, "INSERT INTO form (kode_mahasiswa, nama_mahasiswa, nim, jurusan, alamat) VALUES ('$kode_mahasiswa', '$nama_mahasiswa', '$nim', '$jurusan', '$alamat')");

// Mengalihkan halaman kembali ke index.php
header("location:1index.php");

?>