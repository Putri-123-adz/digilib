<?php
session_start();
include 'koneksi.php';

// Proteksi Login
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
    <title>Katalog Buku | E-PERPUS</title>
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
        .card-buku { 
            border: none; border-radius: 15px; overflow: hidden; 
            transition: transform 0.3s; background: white;
        }
        .card-buku:hover { transform: translateY(-5px); }
        .cover-img { height: 250px; object-fit: cover; width: 100%; }
        .no-cover { 
            height: 250px; background: #e2e8f0; 
            display: flex; align-items: center; justify-content: center; color: #94a3b8; 
        }
        .badge-kategori { position: absolute; top: 10px; right: 10px; }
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
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3><i class="fa fa-layer-group text-primary"></i> Katalog Buku Tersedia</h3>
                <form action="" method="GET" class="d-flex gap-2">
                    <input type="text" name="cari" class="form-control" placeholder="Cari judul atau pengarang..." value="<?php echo isset($_GET['cari']) ? $_GET['cari'] : ''; ?>"
                     type="submit" class="btn btn-primary"><i class="fa fa-search"></i></button>
                </form>
            </div>

            <div class="row g-4">
                <?php
                // Logika Pencarian
                $where = "";
                if(isset($_GET['cari'])){
                    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
                    $where = "WHERE judul LIKE '%$cari%' OR pengarang LIKE '%$cari%'";
                }

                $query = mysqli_query($conn, "SELECT * FROM buku $where ORDER BY judul ASC");
                if(mysqli_num_rows($query) == 0){
                    echo "<div class='col-12 text-center mt-5'><p class='text-muted'>Buku tidak ditemukan.</p></div>";
                }

                while($row = mysqli_fetch_assoc($query)):
                ?>
                <div class="col-md-3">
                    <div class="card card-buku shadow-sm h-100 position-relative">
                        <span class="badge bg-dark badge-kategori"><?php echo htmlspecialchars($row['kategori']); ?></span>
                        
                        <?php if(!empty($row['cover_buku']) && file_exists('uploads/cover/'.$row['cover_buku'])): ?>
                            <img src="uploads/cover/<?php echo $row['cover_buku']; ?>" class="cover-img" alt="Cover">
                        <?php else: ?>
                            <div class="no-cover"><i class="fa fa-image fa-3x"></i></div>
                        <?php endif; ?>

                        <div class="card-body d-flex flex-column">
                            <h6 class="fw-bold mb-1 text-truncate"><?php echo htmlspecialchars($row['judul']); ?></h6>
                            <p class="text-muted small mb-2">Oleh: <?php echo htmlspecialchars($row['pengarang'] ?: '-'); ?></p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="small text-secondary">Tersedia: <strong><?php echo $row['jumlah_tersedia']; ?></strong></span>
                                    <?php if($row['jumlah_tersedia'] > 0): ?>
                                        <span class="badge bg-success small">Ready</span>
                                    <?php else: ?>
                                        <span class="badge bg-danger small">Habis</span>
                                    <?php endif; ?>
                                </div>
                                
                              <a href="view_pinjam.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-primary btn-sm w-100">
                                <i class="fa fa-handshake"></i> Pinjam Buku
                            </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>
</div>
</body>
</html>
