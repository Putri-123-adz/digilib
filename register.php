<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Library | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: rgb(116, 6, 83); display: flex; align-items: center; justify-content: center; height: 100vh; margin: 0; }
        .card { width: 100%; max-width: 400px; }
    </style>
</head>
<body>
    <div class="card shadow-lg border-0">
        <div class="card-body p-4 p-md-5 text-dark">
            <h3 class="fw-bold mb-4 text-center">Daftar Anggota</h3>
            <form action="proses_register.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap / Username</label>
                    <input type="text" class="form-control" name="nama" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" required>
                </div>
                <div class="mb-4">
                    <button type="submit" class="btn btn-primary w-100 py-2">Daftar Sekarang</button>
                </div>
                <div class="text-center">
                    <p class="mb-0">Sudah punya akun? <a href="index.php#login" class="text-decoration-none">Login di sini</a></p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
