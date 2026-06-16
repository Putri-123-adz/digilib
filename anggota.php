<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

if ($role == 'anggota') {
    header("Location: dashboard.php");
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY id_pengguna DESC");

if (!$data) {
    die("Error Query: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Anggota</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    background: #ffe4ec;
    transition: 0.3s;
    font-family: 'Segoe UI', sans-serif;
}

/* DARK MODE */
.dark-mode {
    background: #1a1a2e !important;
    color: white;
}

.dark-mode .card {
    background: #16213e;
    color: white;
}

.dark-mode .table {
    color: white;
}

.dark-mode .table-light {
    background: #0f3460 !important;
    color: white;
}

.dark-mode .sidebar {
    background: linear-gradient(180deg,#2d2d44,#1a1a2e);
}

/* Sidebar */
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

/* Tombol Dark */
.btn-dark {
    background:#ff6fa5;
    border:none;
}
.btn-dark:hover {
    background:#ff4d94;
}


/* Judul */
h3, h5 {
    color:#d63384;
}

.dark-mode h3,
.dark-mode h5 {
    color:#ffb6d9;
}
</style>

</head>
<body>

<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar" id="sidebar">

    <h4>🎀 E-PERPUS 🎀</h4>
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
<!-- Konten -->
<div class="col-md-10 p-4">

    <!-- Tombol Dark Mode -->
    <button class="btn btn-secondary toggle-btn mb-3" onclick="toggleDark()">
        <i class="fa fa-moon"></i>
    </button>

    <!-- Judul -->
    <h3>🎀 Data Anggota 💕</h3>

    <div class="card mt-4 p-4 shadow-sm">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5>
                <i class="fa fa-users"></i> Daftar Anggota
            </h5>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Dibuat</th>
                    </tr>
                </thead>

                <tbody>

                <?php while($row = mysqli_fetch_assoc($data)): ?>
                <tr>

                    <td><?= $row['id_pengguna']; ?></td>

                    <td>
                        <strong><?= htmlspecialchars($row['nama']); ?></strong>
                    </td>

                    <td><?= htmlspecialchars($row['email']); ?></td>

                    <td>
                        <span class="badge bg-primary">
                            <?= htmlspecialchars($row['role']); ?>
                        </span>
                    </td>

                    <td>
                        <span class="badge bg-success">
                            <?= htmlspecialchars($row['status']); ?>
                        </span>
                    </td>

                    <td><?= $row['created_at']; ?></td>

                </tr>
                <?php endwhile; ?>

                <?php if(mysqli_num_rows($data) == 0): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Data anggota belum tersedia.
                    </td>
                </tr>
                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>