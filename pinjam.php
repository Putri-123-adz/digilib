<?php
session_start();
include 'koneksi.php';

// =====================================
// PROTEKSI LOGIN
// =====================================

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];

$id_pengguna = $user['id_pengguna'];
$role        = $user['role'];

// =====================================
// AMBIL DATA PINJAMAN
// =====================================

$query = mysqli_query($conn, "
    SELECT 
        p.*,
        b.judul,
        b.pengarang,
        b.cover,
        b.file_pdf
    FROM pinjam p
    JOIN buku b 
        ON p.id_buku = b.id_buku
    WHERE p.id_pengguna = '$id_pengguna'
    AND p.status != 'dikembalikan'
    ORDER BY p.tanggal_pinjam DESC
");

$total_pinjam = mysqli_num_rows($query);

?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<title>Buku Dipinjam | E-PERPUS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

body{
    background:#edf5ef;
    font-family:Arial, sans-serif;
}

/* SIDEBAR */

.sidebar{
    min-height:100vh;
    background:linear-gradient(to bottom,#1b4332,#2d6a4f);
    padding:20px;
    color:white;
}

.sidebar h4{
    font-weight:bold;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:12px;
    margin-bottom:8px;
    text-decoration:none;
    color:#d8f3dc;
    border-radius:10px;
    transition:0.3s;
}

.sidebar a:hover{
    background:#40916c;
    color:white;
}

.sidebar .active{
    background:#52b788;
    color:white;
}

/* HEADER */

.header-box{
    background:white;
    padding:20px;
    border-radius:14px;
    border-left:5px solid #2d6a4f;
}

/* CARD */

.custom-card{
    background:white;
    border-radius:16px;
    padding:18px;
    transition:0.3s;
    height:100%;
}

.custom-card:hover{
    transform:translateY(-3px);
}

/* COVER */

.img-buku{
    width:85px;
    height:115px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 5px 15px rgba(0,0,0,0.1);
}

/* STATUS */

.badge-status{
    padding:7px 14px;
    border-radius:20px;
    font-size:12px;
    font-weight:bold;
}

.status-pinjam{
    background:#ffe066;
    color:#5c4700;
}

.status-terlambat{
    background:#ff6b6b;
    color:white;
}

/* BUTTON */

.btn-custom{
    border-radius:10px;
    font-weight:bold;
}

/* EMPTY */

.empty-box{
    background:white;
    border-radius:16px;
    padding:60px 20px;
}

</style>

</head>
<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">

        <h4>📚 E-PERPUS</h4>
        <hr>

        <a href="dashboard.php">
            <i class="fa fa-home"></i>
            Dashboard
        </a>

        <a href="daftar_buku.php">
            <i class="fa fa-book"></i>
            Daftar Buku
        </a>

        <a href="buku_pinjam.php" class="active">
            <i class="fa fa-folder-open"></i>
            Buku Dipinjam
        </a>

        <hr>

        <a href="logout.php" class="text-warning">
            <i class="fa fa-sign-out"></i>
            Logout
        </a>

    </div>

    <!-- CONTENT -->
    <div class="col-md-10 p-4">

        <!-- HEADER -->
        <div class="header-box shadow-sm mb-4">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div>

                    <h4 class="fw-bold text-success mb-1">
                        📖 Buku yang Sedang Dipinjam
                    </h4>

                    <small class="text-muted">
                        Daftar buku yang sedang Anda pinjam saat ini
                    </small>

                </div>

                <div class="badge bg-success px-4 py-3 fs-6">
                    Total : <?= $total_pinjam; ?> Buku
                </div>

            </div>

        </div>

        <!-- DATA -->
        <?php if($total_pinjam > 0): ?>

            <div class="row g-4">

                <?php while($row = mysqli_fetch_assoc($query)): ?>

                    <?php
                        $status = strtolower($row['status']);

                        if($status == 'terlambat'){
                            $badge = 'status-terlambat';
                        } else {
                            $badge = 'status-pinjam';
                        }
                    ?>

                    <div class="col-md-6">

                        <div class="custom-card shadow-sm">

                            <div class="d-flex gap-3">

                                <!-- COVER -->
                                <div>

                                    <?php if(!empty($row['cover'])): ?>

                                        <img 
                                            src="uploads/cover/<?= htmlspecialchars($row['cover']); ?>" 
                                            class="img-buku"
                                        >

                                    <?php else: ?>

                                        <img 
                                            src="https://via.placeholder.com/85x115?text=No+Cover"
                                            class="img-buku"
                                        >

                                    <?php endif; ?>

                                </div>

                                <!-- DETAIL -->
                                <div class="flex-grow-1">

                                    <div class="d-flex justify-content-between align-items-start mb-2">

                                        <div>

                                            <h5 class="fw-bold mb-1">
                                                <?= htmlspecialchars($row['judul']); ?>
                                            </h5>

                                            <small class="text-muted">
                                                <?= htmlspecialchars($row['pengarang']); ?>
                                            </small>

                                        </div>

                                        <span class="badge-status <?= $badge; ?>">
                                            <?= ucfirst($row['status']); ?>
                                        </span>

                                    </div>

                                    <hr>

                                    <div class="row mb-3">

                                        <div class="col-6">

                                            <small class="text-muted d-block">
                                                Tanggal Pinjam
                                            </small>

                                            <strong>
                                                <?= date('d M Y', strtotime($row['tanggal_pinjam'])); ?>
                                            </strong>

                                        </div>

                                        <div class="col-6">

                                            <small class="text-muted d-block">
                                                Tanggal Kembali
                                            </small>

                                            <strong class="text-danger">
                                                <?= date('d M Y', strtotime($row['tanggal_kembali'])); ?>
                                            </strong>

                                        </div>

                                    </div>

                                    <!-- BUTTON -->
                                    <div class="d-flex flex-wrap gap-2">

                                        <?php if(!empty($row['file_pdf']) && file_exists('uploads/file_pdf/'.$row['file_pdf'])): ?>

                                            <a 
                                                href="uploads/file_pdf/<?= $row['file_pdf']; ?>" 
                                                target="_blank"
                                                class="btn btn-danger btn-sm btn-custom"
                                            >

                                                <i class="fa fa-file-pdf"></i>
                                                Baca PDF

                                            </a>

                                        <?php else: ?>

                                            <button 
                                                class="btn btn-secondary btn-sm btn-custom"
                                                disabled
                                            >

                                                <i class="fa fa-times-circle"></i>
                                                PDF Tidak Ada

                                            </button>

                                        <?php endif; ?>

                                        <a 
                                            href="proses_kembali.php?id_pinjam=<?= $row['id_pinjam']; ?>&id_buku=<?= $row['id_buku']; ?>"
                                            class="btn btn-success btn-sm btn-custom"
                                            onclick="return confirm('Yakin ingin mengembalikan buku ini?')"
                                        >

                                            <i class="fa fa-rotate-left"></i>
                                            Kembalikan

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <!-- EMPTY -->
            <div class="empty-box shadow-sm text-center">

                <i class="fa fa-folder-open fa-5x text-success mb-4"></i>

                <h4 class="fw-bold text-secondary">
                    Tidak Ada Pinjaman Aktif
                </h4>

                <p class="text-muted">
                    Anda belum memiliki buku yang sedang dipinjam
                </p>

                <a href="daftar_buku.php" class="btn btn-success px-4 py-2 mt-2">

                    <i class="fa fa-book"></i>
                    Cari Buku

                </a>

            </div>

        <?php endif; ?>

    </div>

</div>
</div>

</body>
</html>