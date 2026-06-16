<?php
session_start();
include 'koneksi.php';

$nama = $_POST['nama'];
$email = $_POST['email'];
$password = $_POST['password'];

// Set default role dan status
$role = 'anggota';
$status = 'aktif';
$created_at = date('Y-m-d H:i:s'); // Sesuaikan dengan format timestamp database

// Cek apakah username/nama atau email sudah terdaftar
$cek_user = mysqli_query($conn, "SELECT * FROM pengguna WHERE nama='$nama' OR email='$email'");

if(mysqli_num_rows($cek_user) > 0) {
    echo "<script>alert('Gagal! Username atau Email sudah terdaftar.'); window.location='register.php';</script>";
} else {
    // Insert data ke database
    $query = "INSERT INTO pengguna (nama, email, password, role, status, created_at) 
              VALUES ('$nama', '$email', '$password', '$role', '$status', '$created_at')";
    
    $hasil = mysqli_query($conn, $query);

    if($hasil) {
        echo "<script>alert('Berhasil mendaftar! Silakan login.'); window.location='index.php#login';</script>";
    } else {
        echo "<script>alert('Terjadi kesalahan server. Coba lagi.'); window.location='register.php';</script>";
    }
}
?>
