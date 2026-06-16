
<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Dashboard Modern</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body {
    background: #ffe4ec;
    transition: 0.3s;
    font-family: 'Segoe UI', sans-serif;
}

.dark-mode {
    background: #1a1a2e;
    color: white;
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

/* Card gemas */
.card {
    border-radius:20px;
    box-shadow: 0 5px 15px rgba(255,105,180,0.2);
}

/* Warna card */
.bg-primary {
    background: #ff6fa5 !important;
}
.bg-success {
    background: #ff85b3 !important;
}
.bg-warning {
    background: #ffc2d1 !important;
}

/* Tombol */
.btn-dark {
    background:#ff6fa5;
    border:none;
}
.btn-dark:hover {
    background:#ff4d94;
}

/* Notif */
.alert-danger {
    background:#ffb3c6;
    border:none;
    color:#800f2f;
}

/* Cute text */
h3, h5 {
    color:#d63384;
}
}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar" id="sidebar">
    <h4>🎀 E-PERPUS🎀</h4>
    <hr>

    <?php if ($role=='admin' || $role=='pustakawan'): ?>
        <a href="anggota.php"><i class="fa fa-users"></i> Anggota</a>
        <a href="buku.php"><i class="fa fa-book"></i> Buku</a>
        <a href="pinjam.php"><i class="fa fa-handshake"></i> Pinjam</a>
        <a href="log.php"><i class="fa fa-clock"></i> Log</a>
    <?php endif; ?>

    <?php if ($role=='anggota'): ?>
        <a href="daftar_buku.php"><i class="fa fa-book"></i> Buku</a>
        <a href="buku_pinjam.php"><i class="fa fa-book-reader"></i> Dipinjam</a>
    <?php endif; ?>

    <hr>
    <a href="logout.php" class="text-danger"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<div class="col-md-10 p-4">

<div class="d-flex justify-content-between">
    <button class="btn btn-dark d-md-none" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
    <div>
        <button class="btn btn-secondary toggle-btn" onclick="toggleDark()">
            <i class="fa fa-moon"></i>
        </button>
    </div>
</div>

<h3 class="mt-3">🎀 Halo, <?php echo $user['nama']; ?> 💕</h3>

<?php
// notifikasi keterlambatan
$notif = mysqli_query($conn, "SELECT * FROM pinjam WHERE status='terlambat'");
$jumlahNotif = mysqli_num_rows($notif);
?>

<?php if($jumlahNotif > 0): ?>
<div class="alert alert-danger mt-3">
    🔔 Ada <?php echo $jumlahNotif; ?> buku terlambat!
</div>
<?php endif; ?>

<div class="row g-4 mt-3">

<?php
$totalUser = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM pengguna"))['t'];
$totalBuku = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM buku"))['t'];
$totalPinjam = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as t FROM pinjam"))['t'];
?>

<div class="col-md-4">
<div class="card p-3 bg-primary text-white">
<i class="fa fa-users"></i>
<h5>Anggota</h5>
<h2><?php echo $totalUser; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-success text-white">
<i class="fa fa-book"></i>
<h5>Buku</h5>
<h2><?php echo $totalBuku; ?></h2>
</div>
</div>

<div class="col-md-4">
<div class="card p-3 bg-warning">
<i class="fa fa-handshake"></i>
<h5>Total Pinjam</h5>
<h2><?php echo $totalPinjam; ?></h2>
</div>
</div>

</div>

<div class="card mt-5 p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5><i class="fa fa-table"></i> Daftar Koleksi Buku</h5>
        <?php if ($role == 'admin' || $role == 'pustakawan'): ?>
            <a href="tambah_buku.php" class="btn btn-primary">
                <i class="fa fa-plus-circle"></i> Tambah Buku
            </a>
        <?php endif; ?>
    </div>

   <div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Judul Buku</th>
                <th>Kategori</th>
                <th>Cover</th> <th class="text-center">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $res_buku = mysqli_query($conn, "SELECT * FROM buku ORDER BY id_buku DESC");
            while($row = mysqli_fetch_assoc($res_buku)):
            ?>
            <tr>
                <td><?php echo $row['id_buku']; ?></td>
                <td><strong><?php echo htmlspecialchars($row['judul']); ?></strong></td>
                <td><?php echo isset($row['kategori']) && $row['kategori'] != '' ? htmlspecialchars($row['kategori']) : 'Umum'; ?></td>
                
                <td>
                    <?php if (!empty($row['cover_buku'])): ?>
                        <img src="uploads/cover/<?php echo $row['cover_buku']; ?>" alt="Cover" style="width: 50px; height: 70px; object-fit: cover; border-radius: 5px; shadow: 2px 2px 5px rgba(0,0,0,0.1);">
                    <?php else: ?>
                        <div class="bg-light text-muted d-flex align-items-center justify-content-center" style="width: 50px; height: 70px; border-radius: 5px; font-size: 10px; border: 1px dashed #ccc;">
                            No Image
                        </div>
                    <?php endif; ?>
                </td>

                <td class="text-center">
                    <div class="btn-group">
                        <a href="view_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-sm btn-info text-white" title="Lihat">
                            <i class="fa fa-eye"></i>
                        </a>
                        <?php if ($role == 'admin' || $role == 'pustakawan'): ?>
                            <a href="edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-sm btn-warning" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            <a href="hapus_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-sm btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
            
            <?php if(mysqli_num_rows($res_buku) == 0): ?>
            <tr>
                <td colspan="5" class="text-center text-muted">Data buku belum tersedia.</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    </div>
</div>

</div>
</div>
</div>

<script>
function toggleDark(){
    document.body.classList.toggle('dark-mode');
}

function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
}
</script>

</body>
</html>

