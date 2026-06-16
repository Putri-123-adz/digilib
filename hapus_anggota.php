<?php
session_start();
include 'koneksi.php';

// Cek login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

// Hanya admin yang boleh menghapus
if ($user['role'] != 'admin') {
    echo "<script>
            alert('Anda tidak memiliki akses!');
            window.location='anggota.php';
          </script>";
    exit;
}

// Cek ID dari URL
if (!isset($_GET['id'])) {
    echo "<script>
            alert('ID anggota tidak ditemukan!');
            window.location='anggota.php';
          </script>";
    exit;
}

$id_pengguna = mysqli_real_escape_string($conn, $_GET['id']);

// Cegah admin menghapus dirinya sendiri
if (
    isset($user['id_pengguna']) &&
    $id_pengguna == $user['id_pengguna']
) {
    echo "<script>
            alert('Anda tidak dapat menghapus akun sendiri!');
            window.location='anggota.php';
          </script>";
    exit;
}

// Hapus data
$query = "DELETE FROM pengguna WHERE id_pengguna='$id_pengguna'";

if (mysqli_query($conn, $query)) {

    echo "<script>
            alert('Data anggota berhasil dihapus!');
            window.location='anggota.php';
          </script>";

} else {

    echo "<script>
            alert('Gagal menghapus anggota: " . mysqli_error($conn) . "');
            window.location='anggota.php';
          </script>";
}
?>