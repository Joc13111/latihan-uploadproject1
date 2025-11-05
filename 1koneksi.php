<?php
$koneksi = mysqli_connect("localhost", "root", "mysql", "form_mahasiswa"); 
echo ('KONEKSI DATABASE BERHASIL'); 

// cek koneksi
if(mysqli_connect_error()){
    echo "Koneksi Database Gagal : ".mysqli_connect_error();
}

?>