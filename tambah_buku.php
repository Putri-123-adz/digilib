<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

// Proteksi: Hanya Admin dan Pustakawan
if ($role == 'anggota') {
    header("Location: dashboard.php");
    exit;
}

// Proses Simpan Data
if (isset($_POST['submit'])) {

    $isbn            = mysqli_real_escape_string($conn, $_POST['isbn']);
    $judul           = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang       = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit        = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit    = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $kategori        = mysqli_real_escape_string($conn, $_POST['kategori']);
    $jumlah_total    = mysqli_real_escape_string($conn, $_POST['jumlah_total']);
    $jumlah_tersedia = $jumlah_total;

    // Upload PDF
    $file_pdf = null;

    if ($_FILES['file_pdf']['error'] == 0) {
        $pdf_name = time() . '_' . $_FILES['file_pdf']['name'];
        $pdf_tmp  = $_FILES['file_pdf']['tmp_name'];

        move_uploaded_file($pdf_tmp, 'uploads/pdf/' . $pdf_name);

        $file_pdf = $pdf_name;
    }

    // Upload Cover
    $cover_buku = null;

    if ($_FILES['cover_buku']['error'] == 0) {
        $img_name = time() . '_' . $_FILES['cover_buku']['name'];
        $img_tmp  = $_FILES['cover_buku']['tmp_name'];

        move_uploaded_file($img_tmp, 'uploads/cover/' . $img_name);

        $cover_buku = $img_name;
    }

    // Simpan ke database
    $query = "INSERT INTO buku 
    (isbn, judul, pengarang, penerbit, tahun_terbit, kategori, jumlah_total, jumlah_tersedia, file_pdf, cover_buku)
    
    VALUES 
    ('$isbn', '$judul', '$pengarang', '$penerbit', '$tahun_terbit', '$kategori', '$jumlah_total', '$jumlah_tersedia', '$file_pdf', '$cover_buku')";

    $result = mysqli_query($conn, $query);

    // Log aktivitas
    $id_user = $user['id_pengguna'];
    $ip      = $_SERVER['REMOTE_ADDR'];
    $waktu   = time();

    mysqli_query($conn,
        "INSERT INTO log_aktivitas 
        (id_pengguna, aktifitas, ip_address, created_at)

        VALUES 
        ('$id_user', 'Menambah buku baru: $judul', '$ip', '$waktu')"
    );

    if ($result) {
        echo "<script>alert('Buku berhasil ditambahkan!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Gagal menambah buku: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Buku | E-PERPUS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#ffe4ec;
    font-family:'Segoe UI',sans-serif;
    transition:.3s;
}

/* SIDEBAR */

.sidebar{
    min-height:100vh;
    background:linear-gradient(180deg,#ff9ecf,#ff6fa5);
    color:white;
    padding:20px;
}

.sidebar h4{
    font-weight:bold;
}

.sidebar a{
    display:flex;
    align-items:center;
    gap:10px;
    padding:10px;
    color:#fff;
    text-decoration:none;
    border-radius:15px;
    transition:.2s;
    margin-bottom:5px;
}

.sidebar a:hover,
.sidebar .active{
    background:#ffb6d9;
    color:white;
}

/* HEADER */

.header-box{
    background:white;
    padding:20px;
    border-radius:20px;
    box-shadow:0 5px 15px rgba(255,105,180,.2);
    border:none;
}

.header-box h4{
    color:#d63384;
}

/* CARD */

.custom-card{
    background:white;
    border-radius:20px;
    padding:18px;
    box-shadow:0 5px 15px rgba(255,105,180,.2);
    border:none;
    transition:.3s;
    height:100%;
}

.custom-card:hover{
    transform:translateY(-5px);
}
</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<div class="col-md-2 sidebar">
    <h4>🎀 E-PERPUS🎀</h4>
    <hr>

    <?php if ($role == 'admin' || $role == 'pustakawan'): ?>
        <a href="anggota.php"><i class="fa fa-users"></i> Anggota</a>
        <a href="dashboard.php"><i class="fa fa-book"></i> Buku</a>
        <a href="pinjam.php"><i class="fa fa-handshake"></i> Pinjam</a>
        <a href="log.php"><i class="fa fa-clock"></i> Log</a>
    <?php endif; ?>

    <hr>

    <a href="logout.php" class="text-danger">
        <i class="fa fa-sign-out"></i> Logout
    </a>
</div>

<div class="col-md-10 p-4">

    <div class="d-flex justify-content-between align-items-center">
        <h3><i class="fa fa-plus-circle"></i> Tambah Koleksi Buku</h3>

        <a href="buku.php" class="btn btn-secondary btn-sm">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card mt-4 p-4 shadow-sm">

        <form action="" method="POST" enctype="multipart/form-data">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">ISBN</label>
                    <input type="text" name="isbn" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Buku</label>
                    <input type="text" name="judul" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pengarang</label>
                    <input type="text" name="pengarang" class="form-control">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Penerbit</label>
                    <input type="text" name="penerbit" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" class="form-control">
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Kategori</label>

                    <select name="kategori" class="form-select">
                        <option value="Sains">Sains</option>
                        <option value="Teknologi">Teknologi</option>
                        <option value="Sastra">Sastra</option>
                        <option value="Sejarah">Sejarah</option>
                        <option value="Umum">Umum</option>
                    </select>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Jumlah Total</label>
                    <input type="number" name="jumlah_total" class="form-control" value="1">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Upload PDF</label>
                    <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Upload Cover</label>
                    <input type="file" name="cover_buku" class="form-control" accept="image/*">
                </div>

            </div>

            <hr>

            <button type="submit" name="submit" class="btn btn-primary">
                <i class="fa fa-save"></i> Simpan
            </button>

            <button type="reset" class="btn btn-secondary">
                Reset
            </button>

        </form>

    </div>
</div>

</div>
</div>

</body>
</html>