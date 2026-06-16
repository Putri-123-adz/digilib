<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

// karena di database pakai email, kita cocokkan ke email
$query = mysqli_query($conn, "SELECT * FROM pengguna WHERE nama='$username' AND status='aktif'");
$data = mysqli_fetch_assoc($query);

if ($data) {

    // jika password belum di-hash
    if ($password == $data['password']) {

        // set session
        $_SESSION['user'] = [
            'id_pengguna' => $data['id_pengguna'],
            'nama' => $data['nama'],
            'role' => $data['role']
        ];

        // redirect berdasarkan role
        if ($data['role'] == 'admin' || $data['role'] == 'pustakawan') {
            header("Location: dashboard.php");
        } else {
            header("Location: dashboard.php");
        }

    } else {
        echo "<script>alert('Password salah'); window.location='index.php#login';</script>";
    }

} else {
    echo "<script>alert('User tidak ditemukan'); window.location='index.php#login';</script>";
}
?>
