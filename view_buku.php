<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Data buku tidak ditemukan!'); window.location='dashboard.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Buku | E-PERPUS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; }
        .sidebar { min-height: 100vh; background: linear-gradient(180deg,#1e293b,#0f172a); color: white; padding: 20px; }
        .sidebar a { display: flex; gap: 10px; padding: 10px; color: #cbd5f5; text-decoration: none; border-radius: 10px; }
        .sidebar a:hover { background:#334155; color:white; }
        .card { border-radius:15px; border: none; overflow: hidden; }
        .info-label { color: #64748b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; margin-bottom: 2px; }
        .info-value { color: #1e293b; font-size: 1.05rem; margin-bottom: 15px; }
        .book-cover-detail { width: 100%; max-width: 250px; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); border: 1px solid #e2e8f0; }
        .no-cover { height: 350px; background: #e2e8f0; display: flex; align-items: center; justify-content: center; border-radius: 10px; color: #94a3b8; }
        @media(max-width:768px){ .sidebar { position:fixed; left:-250px; width:250px; transition:0.3s; z-index: 1000; } .sidebar.active { left:0; } }
    </style>
</head>
<body>
<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar" id="sidebar">
    <h4><i class="fa fa-book"></i> E-PERPUS</h4>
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
    <div class="d-flex justify-content-between align-items-center mb-4">
        <button class="btn btn-dark d-md-none" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
        <h3 class="fw-bold text-dark mb-0">Informasi Buku</h3>
    </div>

    <div class="row g-4">
        <div class="col-md-3 text-center">
            <?php if (!empty($data['cover_buku']) && file_exists('uploads/cover/' . $data['cover_buku'])): ?>
                <img src="uploads/cover/<?php echo $data['cover_buku']; ?>" class="book-cover-detail" alt="Cover Buku">
            <?php else: ?>
                <div class="no-cover">
                    <div class="text-center">
                        <i class="fa fa-image fa-4x mb-2"></i><br>
                        <span>No Cover</span>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-6">
            <div class="card p-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 class="fw-bold text-primary mb-1"><?php echo htmlspecialchars($data['judul']); ?></h2>
                        <p class="text-muted mb-0">ISBN: <?php echo htmlspecialchars($data['isbn'] ?: '-'); ?></p>
                    </div>
                    <?php if ($role == 'admin' || $role == 'pustakawan'): ?>
                        <a href="edit_buku.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-warning btn-sm shadow-sm">
                            <i class="fa fa-edit"></i> Edit
                        </a>
                    <?php endif; ?>
                </div>
                <hr>
                <div class="row">
                    <div class="col-md-6">
                        <p class="info-label">Pengarang</p>
                        <p class="info-value"><?php echo htmlspecialchars($data['pengarang'] ?: '-'); ?></p>

                        <p class="info-label">Penerbit</p>
                        <p class="info-value"><?php echo htmlspecialchars($data['penerbit'] ?: '-'); ?></p>
                        
                        <p class="info-label">Kategori</p>
                        <p class="info-value"><span class="badge bg-primary"><?php echo htmlspecialchars($data['kategori']); ?></span></p>
                    </div>
                    <div class="col-md-6">
                        <p class="info-label">Tahun Terbit</p>
                        <p class="info-value"><?php echo htmlspecialchars($data['tahun_terbit'] ?: '-'); ?></p>

                        <p class="info-label">Ketersediaan Stok</p>
                        <p class="info-value">
                            <span class="text-dark fw-bold"><?php echo $data['jumlah_tersedia']; ?></span> 
                            <small class="text-muted">/ <?php echo $data['jumlah_total']; ?> Total</small>
                        </p>

                        <p class="info-label">Terakhir Update</p>
                        <p class="info-value text-muted small"><?php echo date('d M Y, H:i', strtotime($data['created_at'])); ?></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card p-4 shadow-sm border-top border-primary border-4">
                <h5 class="fw-bold mb-3"><i class="fa fa-rocket"></i> Akses Buku</h5>
                
                <?php if (!empty($data['file_pdf']) && file_exists('uploads/pdf/' . $data['file_pdf'])): ?>
                    <a href="uploads/pdf/<?php echo $data['file_pdf']; ?>" target="_blank" class="btn btn-danger w-100 mb-3 shadow-sm py-2">
                        <i class="fa fa-file-pdf"></i> Baca Buku (Digital)
                    </a>
                <?php else: ?>
                    <div class="alert alert-light border small mb-3">
                        <i class="fa fa-info-circle"></i> File PDF tidak tersedia.
                    </div>
                <?php endif; ?>

                <?php if ($role == 'anggota' && $data['jumlah_tersedia'] > 0): ?>
                    <a href="proses_pinjam.php?id=<?php echo $data['id_buku']; ?>" class="btn btn-success w-100 mb-2 py-2">
                        <i class="fa fa-handshake"></i> Pinjam Buku Fisik
                    </a>
                <?php elseif ($role == 'anggota'): ?>
                    <button class="btn btn-secondary w-100 mb-2 py-2" disabled>Stok Habis</button>
                <?php endif; ?>

                <button class="btn btn-outline-secondary w-100" onclick="window.print()">
                    <i class="fa fa-print"></i> Cetak Detail
                </button>
            </div>
        </div>
    </div>
</div>

</div>
</div>

<script>
function toggleSidebar(){
    document.getElementById('sidebar').classList.toggle('active');
}
</script>
</body>
</html>

