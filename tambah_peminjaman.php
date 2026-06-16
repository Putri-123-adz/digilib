<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

if(isset($_POST['simpan'])){

    $id_pengguna = $_POST['id_pengguna'];
    $id_buku = $_POST['id_buku'];
    $tgl_pinjam = date('Y-m-d');
    $tgl_kembali = $_POST['tanggal_kembali'];

    // cek stok
    $buku = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM buku WHERE id_buku='$id_buku'"));

    if($buku['jumlah_tersedia'] <= 0){
        echo "<script>alert('Stok buku habis!');</script>";
    } else {

        mysqli_query($conn, "INSERT INTO pinjam 
        (id_pengguna,id_buku,tanggal_pinjam,tanggal_kembali,status)
        VALUES ('$id_pengguna','$id_buku','$tgl_pinjam','$tgl_kembali','dipinjam')");

        // kurangi stok
        mysqli_query($conn, "UPDATE buku 
        SET jumlah_tersedia = jumlah_tersedia - 1 
        WHERE id_buku='$id_buku'");

        echo "<script>alert('Berhasil dipinjam'); window.location='peminjaman.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Tambah Peminjaman</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter&display=swap" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>
body {
    font-family: 'Inter', sans-serif;
    background: #f4f4f4;
}

/* SIDEBAR */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(to bottom, #1c1c2b, #2c2c54);
    color: white;
    padding: 20px;
}
.sidebar h4 { color: gold; }

.sidebar a {
    display: flex;
    gap: 10px;
    padding: 10px;
    color: #dcdcdc;
    text-decoration: none;
    border-radius: 8px;
}
.sidebar a:hover { background: #3b3b6d; }

/* HEADER */
.header-box {
    background: white;
    padding: 20px;
    border-left: 6px solid #800000;
    border-radius: 12px;
}

/* CARD */
.card-custom {
    background: white;
    border-radius: 15px;
    padding: 25px;
}

/* BUTTON */
.btn-primary {
    background: #1e40af;
    border: none;
}
.btn-primary:hover {
    background: #1e3a8a;
}
</style>
</head>

<body>
<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar">
    <h4><i class="fa fa-book"></i> E-PERPUS</h4>
    <hr>

    <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
    <a href="buku.php"><i class="fa fa-book"></i> Buku</a>
    <a href="anggota.php"><i class="fa fa-users"></i> Anggota</a>
    <a href="peminjaman.php"><i class="fa fa-handshake"></i> Peminjaman</a>
    <a href="log.php"><i class="fa fa-clock"></i> Log</a>

    <hr>
    <a href="logout.php" class="text-warning">
        <i class="fa fa-sign-out"></i> Logout
    </a>
</div>

<!-- CONTENT -->
<div class="col-md-10 p-4">

    <!-- HEADER -->
    <div class="header-box mb-4">
        <h4><i class="fa fa-plus"></i> Tambah Peminjaman</h4>
        <small>Input data peminjaman buku</small>
    </div>

    <!-- FORM -->
    <div class="card-custom shadow">

        <form method="POST">

            <div class="row">

                <!-- ANGGOTA -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-secondary">Pilih Anggota</label>
                    <select name="id_pengguna" class="form-select" required>
                        <option value="">-- Pilih Anggota --</option>
                        <?php
                        $u = mysqli_query($conn,"SELECT * FROM pengguna WHERE role='anggota'");
                        while($d=mysqli_fetch_assoc($u)){
                            echo "<option value='{$d['id_pengguna']}'>{$d['nama']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- BUKU -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-secondary">Pilih Buku</label>
                    <select name="id_buku" class="form-select" required>
                        <option value="">-- Pilih Buku --</option>
                        <?php
                        $b = mysqli_query($conn,"SELECT * FROM buku");
                        while($d=mysqli_fetch_assoc($b)){
                            echo "<option value='{$d['id_buku']}'>{$d['judul']}</option>";
                        }
                        ?>
                    </select>
                </div>

                <!-- TANGGAL -->
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold text-secondary">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" class="form-control" required>
                </div>

            </div>

            <hr>

            <div class="d-flex gap-2">
                <button type="submit" name="simpan" class="btn btn-primary px-4">
                    <i class="fa fa-save"></i> Simpan
                </button>

                <a href="peminjaman.php" class="btn btn-secondary px-4">
                    <i class="fa fa-arrow-left"></i> Kembali
                </a>
            </div>

        </form>

    </div>

</div>
</div>
</div>

</body>
</html>