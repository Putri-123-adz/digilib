<?php
session_start();
include 'koneksi.php';

// Proteksi Login
if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$id_pengguna = $user['id_pengguna'];
$role = $user['role'];

// Ambil data buku yang sedang dipinjam oleh user ini
// Status 'dipinjam' atau 'terlambat'
$query = mysqli_query($conn, "SELECT p.*, b.judul, b.pengarang, b.cover_buku, b.file_pdf 
                               FROM pinjam p 
                               JOIN buku b ON p.id_buku = b.id_buku 
                               WHERE p.id_pengguna = '$id_pengguna' 
                               AND p.status != 'dikembalikan'
                               ORDER BY p.tanggal_pinjam DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Buku Dipinjam | E-PERPUS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f1f5f9; }
        .sidebar { 
            min-height: 100vh; 
            background: linear-gradient(180deg,#1e293b,#0f172a); 
            color: white; padding: 20px; 
        }
        .sidebar a { 
            display: flex; gap: 10px; padding: 10px; 
            color: #cbd5f5; text-decoration: none; border-radius: 10px; 
        }
        .sidebar a:hover { background:#334155; color:white; }
        .card-custom { border: none; border-radius: 15px; overflow: hidden; }
        .img-buku { width: 80px; height: 110px; object-fit: cover; border-radius: 8px; }
        .status-badge { font-size: 0.75rem; padding: 5px 10px; border-radius: 20px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4><i class="fa fa-book"></i> E-PERPUS</h4>
            <hr>
            <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
            <a href="daftar_buku.php"><i class="fa fa-search"></i> Katalog Buku</a>
            <a href="buku_pinjam.php" class="bg-primary text-white"><i class="fa fa-book-reader"></i> Buku Dipinjam</a>
            <hr>
            <a href="logout.php" class="text-danger"><i class="fa fa-sign-out"></i> Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fa fa-book-open text-primary"></i> Pinjaman Saya</h3>
                <span class="badge bg-light text-dark shadow-sm">Total: <?php echo mysqli_num_rows($query); ?> Buku</span>
            </div>

            <?php if(mysqli_num_rows($query) > 0): ?>
                <div class="row g-3">
                    <?php while($row = mysqli_fetch_assoc($query)): ?>
                    <div class="col-md-6">
                        <div class="card card-custom shadow-sm p-3">
                            <div class="d-flex gap-3">
                                <div>
                                    <?php if(!empty($row['cover_buku'])): ?>
                                        <img src="uploads/cover/<?php echo $row['cover_buku']; ?>" class="img-buku">
                                    <?php else: ?>
                                        <div class="bg-secondary text-white text-center rounded d-flex align-items-center justify-content-center" style="width:80px; height:110px;">
                                            <i class="fa fa-image"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-1 fw-bold"><?php echo htmlspecialchars($row['judul']); ?></h5>
                                        <span class="status-badge <?php echo ($row['status'] == 'terlambat') ? 'bg-danger text-white' : 'bg-warning text-dark'; ?>">
                                            <?php echo ucfirst($row['status']); ?>
                                        </span>
                                    </div>
                                    <p class="text-muted small mb-2">Oleh: <?php echo htmlspecialchars($row['pengarang']); ?></p>
                                    
                                    <div class="row mb-3">
                                        <div class="col-6">
                                            <span class="text-secondary x-small d-block">Tgl Pinjam:</span>
                                            <small class="fw-bold"><?php echo date('d M Y', strtotime($row['tanggal_pinjam'])); ?></small>
                                        </div>
                                        <div class="col-6">
                                            <span class="text-secondary x-small d-block">Tgl Kembali:</span>
                                            <small class="fw-bold text-danger"><?php echo date('d M Y', strtotime($row['tanggal_kembali'])); ?></small>
                                        </div>
                                    </div>

                                    <div class="d-flex gap-2">
                                        <?php if(!empty($row['file_pdf']) && file_exists('uploads/pdf/'.$row['file_pdf'])): ?>
                                            <a href="uploads/pdf/<?php echo $row['file_pdf']; ?>" target="_blank" class="btn btn-danger btn-sm px-3">
                                                <i class="fa fa-file-pdf"></i> Baca PDF
                                            </a>
                                        <?php else: ?>
                                            <button class="btn btn-light btn-sm text-muted" disabled>
                                                <i class="fa fa-times-circle"></i> PDF Tidak Tersedia
                                            </button>
                                        <?php endif; ?>
                                        
                                        <a href="proses_kembali.php?id_pinjam=<?php echo $row['id_pinjam']; ?>&id_buku=<?php echo $row['id_buku']; ?>" 
                                           class="btn btn-success btn-sm" 
                                           onclick="return confirm('Apakah Anda yakin ingin mengembalikan buku ini?')">
                                            <i class="fa fa-undo"></i> Kembalikan Buku
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="card p-5 text-center shadow-sm card-custom">
                    <i class="fa fa-folder-open fa-4x text-light mb-3"></i>
                    <h5 class="text-muted">Anda tidak memiliki pinjaman aktif.</h5>
                    <div class="mt-3">
                        <a href="daftar_buku.php" class="btn btn-primary">Cari Buku Sekarang</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>
