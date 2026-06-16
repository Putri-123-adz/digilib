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

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id_buku = mysqli_real_escape_string($conn, $_GET['id']);
$query_lama = mysqli_query($conn, "SELECT * FROM buku WHERE id_buku = '$id_buku'");
$data = mysqli_fetch_assoc($query_lama);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location='buku.php';</script>";
    exit;
}

if (isset($_POST['update'])) {
    $isbn           = mysqli_real_escape_string($conn, $_POST['isbn']);
    $judul          = mysqli_real_escape_string($conn, $_POST['judul']);
    $pengarang      = mysqli_real_escape_string($conn, $_POST['pengarang']);
    $penerbit       = mysqli_real_escape_string($conn, $_POST['penerbit']);
    $tahun_terbit   = mysqli_real_escape_string($conn, $_POST['tahun_terbit']);
    $kategori       = mysqli_real_escape_string($conn, $_POST['kategori']);
    $jumlah_total   = mysqli_real_escape_string($conn, $_POST['jumlah_total']);
    $jumlah_tersedia = $jumlah_total; 

    // --- UPDATE FILE PDF ---
    $file_pdf = $data['file_pdf']; // Nama file lama
    if (isset($_FILES['file_pdf']) && $_FILES['file_pdf']['error'] == 0) {
        $pdf_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['file_pdf']['name']);
        if (move_uploaded_file($_FILES['file_pdf']['tmp_name'], 'uploads/pdf/' . $pdf_name)) {
            // Hapus file fisik lama jika ada
            if ($file_pdf && file_exists('uploads/pdf/' . $file_pdf)) unlink('uploads/pdf/' . $file_pdf);
            $file_pdf = $pdf_name;
        }
    }

    // --- UPDATE COVER BUKU ---
    $cover_buku = $data['cover_buku']; // Nama file lama
    if (isset($_FILES['cover_buku']) && $_FILES['cover_buku']['error'] == 0) {
        $img_name = time() . '_' . preg_replace("/[^a-zA-Z0-9.]/", "_", $_FILES['cover_buku']['name']);
        if (move_uploaded_file($_FILES['cover_buku']['tmp_name'], 'uploads/cover/' . $img_name)) {
            // Hapus file fisik lama jika ada
            if ($cover_buku && file_exists('uploads/cover/' . $cover_buku)) unlink('uploads/cover/' . $cover_buku);
            $cover_buku = $img_name;
        }
    }

    $sql_update = "UPDATE buku SET 
                    isbn = '$isbn', 
                    judul = '$judul', 
                    pengarang = '$pengarang', 
                    penerbit = '$penerbit', 
                    tahun_terbit = '$tahun_terbit', 
                    kategori = '$kategori', 
                    jumlah_total = '$jumlah_total',
                    jumlah_tersedia = '$jumlah_tersedia',
                    file_pdf = '$file_pdf',
                    cover_buku = '$cover_buku'
                   WHERE id_buku = '$id_buku'";

    if (mysqli_query($conn, $sql_update)) {
        echo "<script>alert('Data buku berhasil diperbarui!'); window.location='buku.php';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku | E-PERPUS</title>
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
h3, h4, h5 {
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

/* Label */
.form-label {
    color:#d63384 !important;
}

/* Preview Cover */
.preview-img {
    width: 100px;
    height: 130px;
    object-fit: cover;
    border-radius: 10px;
    margin-top: 10px;
    border: 2px solid #ffc2d1;
    box-shadow: 0 4px 10px rgba(255,105,180,0.2);
}

/* Garis */
hr {
    border-color:#ffb6d9;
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
            <div class="d-flex justify-content-between align-items-center">
                <h3><i class="fa fa-edit"></i> Edit Data Buku</h3>
                <a href="dashboard.php" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> Batal</a>
            </div>

            <div class="card mt-4 p-4 shadow-sm">
                <form action="" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="<?php echo $data['isbn']; ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Judul Buku</label>
                            <input type="text" name="judul" class="form-control" value="<?php echo htmlspecialchars($data['judul']); ?>" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Pengarang</label>
                            <input type="text" name="pengarang" class="form-control" value="<?php echo htmlspecialchars($data['pengarang']); ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label text-secondary small fw-bold">Penerbit</label>
                            <input type="text" name="penerbit" class="form-control" value="<?php echo htmlspecialchars($data['penerbit']); ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Tahun Terbit</label>
                            <input type="number" name="tahun_terbit" class="form-control" value="<?php echo $data['tahun_terbit']; ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Kategori</label>
                            <select name="kategori" class="form-select">
                                <?php 
                                $kategori_list = ['Sains', 'Teknologi', 'Sastra', 'Sejarah', 'Umum'];
                                foreach($kategori_list as $kat) {
                                    $selected = ($data['kategori'] == $kat) ? 'selected' : '';
                                    echo "<option value='$kat' $selected>$kat</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label text-secondary small fw-bold">Jumlah Stok</label>
                            <input type="number" name="jumlah_total" class="form-control" value="<?php echo $data['jumlah_total']; ?>" min="0">
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Ganti File PDF</label>
                            <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                            <?php if($data['file_pdf']): ?>
                                <small class="text-success"><i class="fa fa-file-pdf"></i> File saat ini: <?php echo $data['file_pdf']; ?></small>
                            <?php endif; ?>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-primary">Ganti Cover</label>
                            <input type="file" name="cover_buku" class="form-control" accept="image/*">
                            <?php if($data['cover_buku']): ?>
                                <div>
                                    <img src="uploads/cover/<?php echo $data['cover_buku']; ?>" class="preview-img">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <hr>
                    <button type="submit" name="update" class="btn btn-warning px-4 fw-bold shadow-sm">
                        <i class="fa fa-save"></i> Perbarui Data & File
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
