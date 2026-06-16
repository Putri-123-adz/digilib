<?php
session_start();
include 'koneksi.php';

// Proteksi login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

// Hanya admin yang boleh edit
if ($role != 'admin') {
    header("Location: dashboard.php");
    exit;
}

// Cek ID
if (!isset($_GET['id'])) {
    header("Location: anggota.php");
    exit;
}

$id_pengguna = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data pengguna
$query = mysqli_query(
    $conn,
    "SELECT * FROM pengguna WHERE id_pengguna='$id_pengguna'"
);

$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
            alert('Data anggota tidak ditemukan!');
            window.location='anggota.php';
          </script>";
    exit;
}

// Proses update
if (isset($_POST['update'])) {

    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $roleBaru = mysqli_real_escape_string($conn, $_POST['role']);
    $status   = mysqli_real_escape_string($conn, $_POST['status']);

    $sql = "UPDATE pengguna SET
            nama='$nama',
            email='$email',
            password='$password',
            role='$roleBaru',
            status='$status'
            WHERE id_pengguna='$id_pengguna'";

    if (mysqli_query($conn, $sql)) {

        echo "<script>
                alert('Data anggota berhasil diperbarui!');
                window.location='anggota.php';
              </script>";

    } else {

        echo "<script>
                alert('Gagal memperbarui data!');
              </script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Edit Anggota | E-PERPUS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #ffe4ec;
    transition: 0.3s;
    font-family: 'Segoe UI', sans-serif;
}

/* Sidebar Pink */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(180deg,#ff9ecf,#ff6fa5);
    color: white;
    padding: 20px;
}

.sidebar a {
    display: flex;
    gap: 10px;
    padding: 10px;
    color: #fff;
    text-decoration: none;
    border-radius: 15px;
    transition: 0.2s;
}

.sidebar a:hover {
    background:#ffb6d9;
    color:white;
}

/* Card */
.card {
    border-radius:20px;
    box-shadow: 0 5px 15px rgba(255,105,180,0.2);
    border:none;
}

/* Judul */
h3, h5 {
    color:#d63384;
}

/* Form */
.form-control,
.form-select {
    border-radius:12px;
    border:1px solid #ffc2d1;
}

.form-control:focus,
.form-select:focus {
    border-color:#ff6fa5;
    box-shadow:0 0 0 0.2rem rgba(255,111,165,0.25);
}

/* Tombol Simpan */
.btn-warning {
    background:#ff6fa5;
    border:none;
    color:white;
}

.btn-warning:hover {
    background:#ff4d94;
    color:white;
}

/* Tombol Batal */
.btn-secondary {
    background:#ffc2d1;
    border:none;
    color:#6c757d;
}

.btn-secondary:hover {
    background:#ffb3c6;
    color:#495057;
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- Sidebar -->
    <div class="col-md-2 sidebar">

        <h4>🎀 E-PERPUS🎀</h4>
        <hr>

        <a href="anggota.php">
            <i class="fa fa-users"></i> Anggota
        </a>

        <a href="buku.php">
            <i class="fa fa-book"></i> Buku
        </a>

        <a href="pinjam.php">
            <i class="fa fa-handshake"></i> Pinjam
        </a>

        <a href="log.php">
            <i class="fa fa-clock"></i> Log
        </a>

        <hr>

        <a href="logout.php" class="text-danger">
            <i class="fa fa-sign-out-alt"></i> Logout
        </a>

    </div>

    <!-- Konten -->
    <div class="col-md-10 p-4">

        <div class="d-flex justify-content-between align-items-center">
            <h3>
                <i class="fa fa-user-edit"></i>
                Edit Data Anggota
            </h3>

            <a href="anggota.php" class="btn btn-secondary">
                <i class="fa fa-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card mt-4 p-4">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Nama
                        </label>

                        <input type="text"
                               name="nama"
                               class="form-control"
                               value="<?= htmlspecialchars($data['nama']); ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Email
                        </label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="<?= htmlspecialchars($data['email']); ?>"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">
                            Password
                        </label>

                        <input type="text"
                               name="password"
                               class="form-control"
                               value="<?= htmlspecialchars($data['password']); ?>"
                               required>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">
                            Role
                        </label>

                        <select name="role" class="form-select">
                            <option value="admin" <?= ($data['role']=='admin') ? 'selected' : ''; ?>>
                                Admin
                            </option>

                            <option value="anggota" <?= ($data['role']=='anggota') ? 'selected' : ''; ?>>
                                Anggota
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 mb-3">
                        <label class="form-label fw-bold">
                            Status
                        </label>

                        <select name="status" class="form-select">
                            <option value="aktif" <?= ($data['status']=='aktif') ? 'selected' : ''; ?>>
                                Aktif
                            </option>

                            <option value="nonaktif" <?= ($data['status']=='nonaktif') ? 'selected' : ''; ?>>
                                Nonaktif
                            </option>
                        </select>
                    </div>

                </div>

                <hr>

                <button type="submit"
                        name="update"
                        class="btn btn-warning px-4">
                    <i class="fa fa-save"></i>
                    Simpan Perubahan
                </button>

            </form>

        </div>

    </div>

</div>
</div>

</body>
</html>