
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

// Ambil ID dari URL
if (!isset($_GET['id'])) {
    header("Location: daftar_buku.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);

// Query data buku
$query = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$data  = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>alert('Buku tidak ditemukan!'); window.location='daftar_buku.php';</script>";
    exit;
}

// Logika Proses Pinjam (Sama seperti sebelumnya)
if (isset($_POST['konfirmasi_pinjam'])) {
    if ($data['jumlah_tersedia'] > 0) {
        $tgl_pinjam = date('Y-m-d');
        $tgl_kembali = date('Y-m-d', strtotime('+7 days'));

        mysqli_begin_transaction($conn);
        try {
            mysqli_query($conn, "INSERT INTO pinjam (id_pengguna, id_buku, tanggal_pinjam, tanggal_kembali, status) 
                                 VALUES ('$id_pengguna', '$id_buku', '$tgl_pinjam', '$tgl_kembali', 'dipinjam')");
            mysqli_query($conn, "UPDATE buku SET jumlah_tersedia = jumlah_tersedia - 1 WHERE id_buku = '$id_buku'");
            
            mysqli_commit($conn);
            echo "<script>alert('Peminjaman berhasil!'); window.location='buku_pinjam.php';</script>";
        } catch (Exception $e) {
            mysqli_rollback($conn);
            echo "<script>alert('Gagal memproses peminjaman.');</script>";
        }
    } else {
        echo "<script>alert('Maaf, stok sudah habis.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pinjam Buku | E-PERPUS</title>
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
        .card-detail { border: none; border-radius: 15px; background: white; }
        .cover-preview { width: 100%; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .info-label { color: #64748b; font-weight: 600; font-size: 0.85rem; text-transform: uppercase; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h4><i class="fa fa-book"></i> E-PERPUS</h4>
            <hr>
            <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
            <a href="daftar_buku.php" class="bg-primary text-white"><i class="fa fa-search"></i> Katalog Buku</a>
            <a href="buku_pinjam.php"><i class="fa fa-book-reader"></i> Buku Dipinjam</a>
            <hr>
            <a href="logout.php" class="text-danger"><i class="fa fa-sign-out"></i> Logout</a>
        </div>

        <div class="col-md-10 p-4">
            <div class="mb-4">
                <a href="daftar_buku.php" class="btn btn-outline-secondary btn-sm">
                    <i class="fa fa-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>

            <div class="card card-detail shadow-sm p-4">
                <div class="row">
                    <div class="col-md-4 text-center border-end">
                        <?php if(!empty($data['cover_buku']) && file_exists('uploads/cover/'.$data['cover_buku'])): ?>
                            <img src="uploads/cover/<?php echo $data['cover_buku']; ?>" class="cover-preview mb-3" alt="Cover">
                        <?php else: ?>
                            <div class="bg-light rounded p-5 mb-3"><i class="fa fa-image fa-5x text-muted"></i></div>
                        <?php endif; ?>
                        
                        <h5 class="fw-bold mb-0"><?php echo htmlspecialchars($data['judul']); ?></h5>
                        <p class="text-muted small">ISBN: <?php echo htmlspecialchars($data['isbn'] ?: '-'); ?></p>
                    </div>

                    <div class="col-md-8 ps-md-5">
                        <h4 class="text-primary fw-bold mb-4">Konfirmasi Peminjaman</h4>
                        
                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <p class="info-label mb-1">Pengarang</p>
                                <p class="fw-medium"><?php echo htmlspecialchars($data['pengarang'] ?: '-'); ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="info-label mb-1">Kategori</p>
                                <p><span class="badge bg-info text-dark"><?php echo htmlspecialchars($data['kategori']); ?></span></p>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-sm-6">
                                <p class="info-label mb-1">Stok Tersedia Saat Ini</p>
                                <p class="fw-bold text-success"><?php echo $data['jumlah_tersedia']; ?> Buku</p>
                            </div>
                            <div class="col-sm-6">
                                <p class="info-label mb-1">Batas Waktu Pinjam</p>
                                <p class="text-danger fw-bold">7 Hari (Hingga <?php echo date('d M Y', strtotime('+7 days')); ?>)</p>
                            </div>
                        </div>

                        <hr>

                        <div class="alert alert-info border-0 shadow-sm">
                            <i class="fa fa-info-circle"></i> Dengan meminjam, Anda setuju untuk tidak membajak buku dan mengembalikannya tepat waktu.
                        </div>

                        <form action="" method="POST">
                            <?php if($data['jumlah_tersedia'] > 0): ?>
                                <button type="submit" name="konfirmasi_pinjam" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                    <i class="fa fa-check-circle"></i> Setujui & Pinjam Buku
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-danger px-5 py-2 fw-bold" disabled>
                                    <i class="fa fa-times-circle"></i> Stok Tidak Tersedia
                                </button>
                            <?php endif; ?>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Script tambahan untuk sidebar mobile jika diperlukan
    function toggleSidebar(){
        document.querySelector('.sidebar').classList.toggle('active');
    }
</script>
</body>
</html>
