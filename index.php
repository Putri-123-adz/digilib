<?php
include 'koneksi.php';

// Mengambil data dari tabel 'buku'
$query = "SELECT * FROM buku ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library | Welcome</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: rgb(207, 79, 149); }
        .hero-section { background: linear-gradient(rgba(83, 7, 54, 0.6), rgba(230, 174, 206, 0.6)), url('img/library-bg.jpg'); background-size: cover; color: white; padding: 100px 0; }
        .card-book img { height: 300px; object-fit: cover; }
        .btn-pink {  background: linear-gradient(45deg, #ff6fa5, #ff9ecf);
         border: none;
         color: white;
        font-weight: bold;
        border-radius: 25px;
        transition: 0.3s;}
.btn-pink:hover {
    background: linear-gradient(45deg, #ff4d94, #ff85b3);
    transform: scale(1.05);
}
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">🎀 E-PERPUS 🎀</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="#katalog">Katalog</a></li>
                <li class="nav-item"><a class="btn btn-primary ms-lg-3" href="#login">Mulai Membaca</a></li>
            </ul>
        </div>
    </div>
</nav>
<section class="hero-section" id="login">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0 text-center text-lg-start">
                <h1 class="display-4 fw-bold">Akses Ribuan Buku dalam Genggaman.</h1>
                <p class="lead">Pinjam buku favoritmu secara digital dengan cepat, mudah, dan legal.</p>
            </div>
            <div class="col-lg-5 offset-lg-1">
                <div class="card shadow-lg border-0">
                    <div class="card-body p-5 text-dark">
                        <h3 class="fw-bold mb-4 text-center">Login Anggota</h3>
                        <form action="proses_login.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <div class="mb-3">
                            <button type="submit" class="btn btn-pink w-100 py-2">💖 Login Sekarang Yuk 🎀</button>
                            </div>
                                <a href="register.php" class="btn btn-pink w-100 py-2">Daftar</a>
                            
                            

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5" id="katalog">
    <div class="container">
        <h2 class="fw-bold mb-4 text-center">Katalog Buku Terbaru</h2>
        <div class="row g-4">
            <?php 
            if(mysqli_num_rows($result) > 0):
                while($row = mysqli_fetch_assoc($result)): 
                    // Mengambil nama file dari kolom cover_buku
                    $nama_file = !empty($row['cover_buku']) ? $row['cover_buku'] : 'default.jpg';
            ?>
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card h-100 card-book border-0 shadow-sm">
                    <img src="uploads/cover/<?php echo htmlspecialchars($nama_file); ?>" 
                         class="card-img-top" 
                         alt="Cover <?php echo htmlspecialchars($row['judul']); ?>"
                         onerror="this.onerror=null;this.src='https://via.placeholder.com/300x400?text=No+Cover';">
                         
                    <div class="card-body">
                        <h6 class="fw-bold mb-1"><?php echo htmlspecialchars($row['judul']); ?></h6>
                        <p class="text-kecil small mb-2">Penulis: <?php echo htmlspecialchars($row['pengarang']); ?></p>
                        
                        <?php if($row['jumlah_tersedia'] > 0): ?>
                            <span class="badge bg-success mb-2">Tersedia: <?php echo $row['jumlah_tersedia']; ?></span>
                        <?php else: ?>
                            <span class="badge bg-danger mb-2">Kosong</span>
                        <?php endif; ?>
                        
                        <a href="detail_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn btn-outline-primary btn-sm d-block">Detail Buku</a>
                    </div>
                </div>
            </div>
            <?php 
                endwhile; 
            else:
            ?>
            <div class="col-12 text-center">
                <p class="text-kecil">Belum ada koleksi buku saat ini.</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<footer class="bg-dark text-white py-4 mt-5">
    <div class="container text-center">
        <p class="mb-0">&copy; 2026 E-Perpus Digital. All rights reserved.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
</body>
</html>
