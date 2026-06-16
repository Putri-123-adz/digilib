<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$user = $_SESSION['user'];
$role = $user['role'];

// Hanya admin & pustakawan yang boleh akses
if ($role === 'anggota') {
    header("Location: dashboard.php");
    exit;
}

// Filter pencarian
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$filter_user = isset($_GET['filter_user']) ? (int)$_GET['filter_user'] : 0;

// Pagination
$limit = 20;
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$offset = ($page - 1) * $limit;

// Build WHERE clause
$where = "WHERE 1=1";
if ($search !== '') {
    $where .= " AND (la.aktifitas LIKE '%$search%' OR p.nama LIKE '%$search%' OR la.ip_address LIKE '%$search%')";
}
if ($filter_user > 0) {
    $where .= " AND la.id_pengguna = $filter_user";
}

// Count total
$count_query = mysqli_query($conn, "SELECT COUNT(*) as t FROM log_aktivitas la LEFT JOIN pengguna p ON la.id_pengguna = p.id_pengguna $where");
$total_rows = mysqli_fetch_assoc($count_query)['t'];
$total_pages = ceil($total_rows / $limit);

// Fetch logs
$query = "SELECT la.*, p.nama, p.role FROM log_aktivitas la
          LEFT JOIN pengguna p ON la.id_pengguna = p.id_pengguna
          $where ORDER BY la.id_log DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);

// Fetch all users for filter dropdown
$users_result = mysqli_query($conn, "SELECT id_pengguna, nama, role FROM pengguna ORDER BY nama ASC");

// Stats
$stat_total   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM log_aktivitas"))['t'];
$stat_today   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as t FROM log_aktivitas WHERE DATE(FROM_UNIXTIME(created_at)) = CURDATE()"))['t'];
$stat_users   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT id_pengguna) as t FROM log_aktivitas"))['t'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Log Aktivitas | 🎀 E-PERPUS🎀</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="description" content="Halaman log aktivitas pengguna sistem perpustakaan E-PERPUS">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

<style>
* { font-family: 'Inter', sans-serif; }
body { background: #f1f5f9; transition: background 0.3s, color 0.3s; }

/* Dark Mode */
body.dark-mode { background: #0f172a; color: #e2e8f0; }
body.dark-mode .sidebar { background: linear-gradient(180deg,#1e293b,#0f172a); }
body.dark-mode .card { background: #1e293b; color: #e2e8f0; border-color: #334155; }
body.dark-mode .table { color: #e2e8f0; }
body.dark-mode .table-light th { background: #334155 !important; color: #e2e8f0; }
body.dark-mode .form-control, body.dark-mode .form-select { background: #334155; color: #e2e8f0; border-color: #475569; }
body.dark-mode .log-item { background: #0f172a; border-color: #334155 !important; }
body.dark-mode .text-muted { color: #94a3b8 !important; }
body.dark-mode .page-link { background: #1e293b; border-color: #334155; color: #e2e8f0; }

/* Sidebar */
.sidebar {
    min-height: 100vh;
    background: linear-gradient(180deg,#1e293b,#0f172a);
    color: white;
    padding: 20px;
    position: relative;
    z-index: 100;
    transition: background 0.3s;
}
.sidebar .brand {
    display: flex; align-items: center; gap: 10px;
    padding: 5px 0 15px; font-size: 1.2rem; font-weight: 700;
}
.sidebar .brand i { color: #818cf8; font-size: 1.4rem; }
.sidebar a {
    display: flex; align-items: center; gap: 10px;
    padding: 10px 12px; color: #94a3b8; text-decoration: none;
    border-radius: 10px; transition: all 0.2s; font-size: 0.9rem; margin-bottom: 2px;
}
.sidebar a:hover { background: #334155; color: white; }
.sidebar a.active { background: linear-gradient(135deg,#6366f1,#4f46e5); color: white; box-shadow: 0 4px 15px rgba(99,102,241,0.3); }
.sidebar .menu-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 1px; color: #475569; margin: 15px 12px 5px; font-weight: 600; }
.sidebar hr { border-color: #334155; }

/* Cards */
.card { border: none; border-radius: 16px; box-shadow: 0 2px 15px rgba(0,0,0,0.06); }
.stat-card { border-radius: 16px; padding: 20px; color: white; position: relative; overflow: hidden; }
.stat-card::after { content: ''; position: absolute; right: -15px; top: -15px; width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.15); }
.stat-card i { font-size: 2rem; opacity: 0.9; }
.stat-card .number { font-size: 2rem; font-weight: 700; }
.stat-card .label { font-size: 0.85rem; opacity: 0.85; }
.stat-indigo  { background: linear-gradient(135deg, #6366f1, #4f46e5); }
.stat-emerald { background: linear-gradient(135deg, #10b981, #059669); }
.stat-sky     { background: linear-gradient(135deg, #0ea5e9, #0284c7); }

/* Timeline Log */
.log-timeline { position: relative; padding-left: 20px; }
.log-timeline::before { content: ''; position: absolute; left: 7px; top: 0; bottom: 0; width: 2px; background: #e2e8f0; }
body.dark-mode .log-timeline::before { background: #334155; }

.log-item {
    position: relative; background: white; border: 1px solid #e2e8f0;
    border-radius: 12px; padding: 14px 16px; margin-bottom: 10px;
    transition: box-shadow 0.2s, transform 0.2s;
}
.log-item:hover { box-shadow: 0 4px 15px rgba(0,0,0,0.08); transform: translateY(-1px); }
.log-dot {
    position: absolute; left: -27px; top: 18px;
    width: 14px; height: 14px; border-radius: 50%;
    background: #6366f1; border: 2px solid white;
    box-shadow: 0 0 0 2px #6366f1;
}

/* Table style */
.table-card { border-radius: 16px; overflow: hidden; }
.table th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; padding: 12px 16px; }
.table td { padding: 12px 16px; vertical-align: middle; font-size: 0.88rem; }
.table tbody tr { transition: background 0.15s; }

/* Badge role */
.badge-role { padding: 4px 10px; border-radius: 20px; font-size: 0.74rem; font-weight: 600; }
.badge-admin     { background: #fee2e2; color: #dc2626; }
.badge-pustakawan{ background: #fef3c7; color: #d97706; }
.badge-anggota   { background: #d1fae5; color: #059669; }
body.dark-mode .badge-admin      { background: rgba(239,68,68,0.2);   color: #f87171; }
body.dark-mode .badge-pustakawan { background: rgba(245,158,11,0.2);  color: #fbbf24; }
body.dark-mode .badge-anggota   { background: rgba(16,185,129,0.2);  color: #34d399; }

/* Search */
.search-wrapper { position: relative; }
.search-wrapper .fa-search { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94a3b8; }
.search-wrapper input { padding-left: 36px; border-radius: 10px; border: 1px solid #e2e8f0; }

/* Topbar */
.topbar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }

/* Pagination */
.page-link { border-radius: 8px !important; margin: 0 2px; }

@media(max-width:768px){
    .sidebar { position:fixed; left:-260px; width:260px; transition:0.3s; z-index:1000; }
    .sidebar.active { left:0; }
}
</style>
</head>
<body>
<div class="container-fluid">
<div class="row">

<!-- Sidebar -->
<div class="col-md-2 sidebar" id="sidebar">
    <div class="brand"><i class="fa fa-book"></i> E-PERPUS</div>
    <hr>
    <span class="menu-label">Menu Utama</span>
    <a href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>

    <?php if ($role=='admin' || $role=='pustakawan'): ?>
        <a href="buku.php"><i class="fa fa-book"></i> Buku</a>
        <a href="pinjam.php"><i class="fa fa-handshake"></i> Pinjam</a>
        <a href="log_aktivitas.php" class="active"><i class="fa fa-history"></i> Log Aktivitas</a>
    <?php endif; ?>

    <?php if ($role=='admin'): ?>
        <a href="kelola_pengguna.php"><i class="fa fa-user-cog"></i> Kelola Pengguna</a>
    <?php endif; ?>

    <?php if ($role=='anggota'): ?>
        <a href="daftar_buku.php"><i class="fa fa-book"></i> Buku</a>
        <a href="buku_pinjam.php"><i class="fa fa-book-reader"></i> Dipinjam</a>
    <?php endif; ?>

    <hr>
    <a href="logout.php" style="color:#f87171;"><i class="fa fa-sign-out"></i> Logout</a>
</div>

<!-- Main Content -->
<div class="col-md-10 p-4">

    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-dark d-md-none" onclick="toggleSidebar()"><i class="fa fa-bars"></i></button>
            <div>
                <h4 class="mb-0 fw-bold"><i class="fa fa-history me-2 text-primary"></i>Log Aktivitas</h4>
                <small class="text-muted">Rekam jejak aktivitas seluruh pengguna sistem</small>
            </div>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-secondary rounded-circle" onclick="toggleDark()" id="darkBtn" title="Toggle Dark Mode" style="width:40px;height:40px;">
                <i class="fa fa-moon" id="darkIcon"></i>
            </button>
            <?php if ($role === 'admin'): ?>
            <button class="btn btn-danger d-flex align-items-center gap-2" onclick="konfirmasiHapusSemua()" style="border-radius:10px;">
                <i class="fa fa-trash"></i> Hapus Semua Log
            </button>
            <?php endif; ?>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4">
            <div class="card stat-card stat-indigo">
                <i class="fa fa-list mb-2"></i>
                <div class="number"><?php echo number_format($stat_total); ?></div>
                <div class="label">Total Log</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card stat-card stat-emerald">
                <i class="fa fa-calendar-day mb-2"></i>
                <div class="number"><?php echo number_format($stat_today); ?></div>
                <div class="label">Aktivitas Hari Ini</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="card stat-card stat-sky">
                <i class="fa fa-users mb-2"></i>
                <div class="number"><?php echo number_format($stat_users); ?></div>
                <div class="label">Pengguna Tercatat</div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4 p-3">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="search-wrapper">
                    <i class="fa fa-search"></i>
                    <input type="text" name="search" class="form-control" id="searchInput"
                           placeholder="Cari aktivitas, nama, IP address..."
                           value="<?php echo htmlspecialchars($search); ?>">
                </div>
            </div>
            <div class="col-md-4">
                <select name="filter_user" class="form-select" style="border-radius:10px;" onchange="this.form.submit()">
                    <option value="0">-- Semua Pengguna --</option>
                    <?php
                    while ($u = mysqli_fetch_assoc($users_result)):
                        $sel = ($filter_user == $u['id_pengguna']) ? 'selected' : '';
                    ?>
                    <option value="<?php echo $u['id_pengguna']; ?>" <?php echo $sel; ?>>
                        <?php echo htmlspecialchars($u['nama']); ?> (<?php echo $u['role']; ?>)
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1" style="border-radius:10px;">
                    <i class="fa fa-filter me-1"></i> Filter
                </button>
                <a href="log_aktivitas.php" class="btn btn-outline-secondary" style="border-radius:10px;" title="Reset">
                    <i class="fa fa-redo"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Log Table -->
    <div class="card table-card">
        <div class="pt-4 px-4 pb-0">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="mb-0 fw-semibold"><i class="fa fa-table me-2 text-primary"></i>Daftar Log</h5>
                    <small class="text-muted">
                        Menampilkan <?php echo $total_rows > 0 ? ($offset + 1) : 0; ?>–<?php echo min($offset + $limit, $total_rows); ?>
                        dari <?php echo number_format($total_rows); ?> aktivitas
                    </small>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Pengguna</th>
                        <th>Aktivitas</th>
                        <th>IP Address</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $no = $offset + 1;
                if ($result && mysqli_num_rows($result) > 0):
                    while ($row = mysqli_fetch_assoc($result)):
                        $roleClass = 'badge-anggota';
                        if ($row['role'] === 'admin') $roleClass = 'badge-admin';
                        elseif ($row['role'] === 'pustakawan') $roleClass = 'badge-pustakawan';

                        // Format waktu: created_at disimpan sebagai int (unix timestamp)
                        $waktu = is_numeric($row['created_at'])
                            ? date('d M Y, H:i', $row['created_at'])
                            : date('d M Y, H:i', strtotime($row['created_at']));

                        // Icon aktivitas
                        $akt = strtolower($row['aktifitas']);
                        $icon = 'fa-circle-dot';
                        $iconColor = '#6366f1';
                        if (strpos($akt, 'login') !== false) {
    $icon = 'fa-right-to-bracket';
    $iconColor = '#10b981';
}
elseif (strpos($akt, 'logout') !== false) {
    $icon = 'fa-right-from-bracket';
    $iconColor = '#ef4444';
}
elseif (strpos($akt, 'tambah') !== false || strpos($akt, 'daftar') !== false) {
    $icon = 'fa-plus-circle';
    $iconColor = '#0ea5e9';
}
elseif (strpos($akt, 'hapus') !== false || strpos($akt, 'delete') !== false) {
    $icon = 'fa-trash';
    $iconColor = '#f59e0b';
}
elseif (
    strpos($akt, 'edit') !== false ||
    strpos($akt, 'ubah') !== false ||
    strpos($akt, 'update') !== false
) {
    $icon = 'fa-pen-to-square';
    $iconColor = '#8b5cf6';
}
elseif (strpos($akt, 'pinjam') !== false) {
    $icon = 'fa-book-open';
    $iconColor = '#06b6d4';
}
elseif (strpos($akt, 'kembali') !== false) {
    $icon = 'fa-rotate-left';
    $iconColor = '#84cc16';
}
                ?>
                    <tr>
                        <td class="text-muted"><?php echo $no++; ?></td>
                        <td>
                            <div class="fw-semibold"><?php echo htmlspecialchars(isset($row['nama']) ? $row['nama'] : 'Sistem'); ?></div>
                            <?php if (!empty($row['role'])): ?>
                            <span class="badge-role <?php echo $roleClass; ?>"><?php echo ucfirst($row['role']); ?></span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <i class="fa <?php echo $icon; ?>" style="color:<?php echo $iconColor; ?>;width:18px;"></i>
                                <span><?php echo htmlspecialchars($row['aktifitas']); ?></span>
                            </div>
                        </td>
                        <td>
                            <code class="small" style="background:rgba(99,102,241,0.08);padding:3px 8px;border-radius:6px;color:#6366f1;">
                                <?php echo htmlspecialchars(isset($row['ip_address']) ? $row['ip_address'] : '-'); ?>
                            </code>
                        </td>
                        <td>
                            <span class="text-muted small"><?php echo $waktu; ?></span>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="fa fa-inbox fa-3x mb-3 d-block" style="opacity:0.3;"></i>
                            <?php echo $search ? "Tidak ada log yang cocok dengan pencarian <strong>".htmlspecialchars($search)."</strong>." : "Belum ada data log aktivitas."; ?>
                        </td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <?php if ($total_pages > 1): ?>
        <div class="p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <small class="text-muted">Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?></small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item <?php echo $page <= 1 ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&filter_user=<?php echo $filter_user; ?>">
                            <i class="fa fa-chevron-left fa-xs"></i>
                        </a>
                    </li>
                    <?php for ($i = max(1,$page-2); $i <= min($total_pages,$page+2); $i++): ?>
                    <li class="page-item <?php echo $i==$page?'active':''; ?>">
                        <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&filter_user=<?php echo $filter_user; ?>"><?php echo $i; ?></a>
                    </li>
                    <?php endfor; ?>
                    <li class="page-item <?php echo $page >= $total_pages ? 'disabled' : ''; ?>">
                        <a class="page-link" href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&filter_user=<?php echo $filter_user; ?>">
                            <i class="fa fa-chevron-right fa-xs"></i>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <?php endif; ?>
    </div>
</div>
</div>
</div>

<!-- Modal Konfirmasi Hapus Semua -->
<div class="modal fade" id="modalHapusSemua" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border:none;border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#ef4444,#dc2626);color:white;border:none;">
                <h5 class="modal-title"><i class="fa fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Semua Log</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" style="filter:invert(1);"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <div style="width:70px;height:70px;background:#fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                    <i class="fa fa-trash fa-2x text-danger"></i>
                </div>
                <p class="mb-1">Anda yakin ingin menghapus <strong>seluruh</strong> log aktivitas?</p>
                <p class="text-muted mt-2 mb-0 small">Tindakan ini tidak dapat dibatalkan!</p>
            </div>
            <div class="modal-footer" style="border-top:1px solid #e2e8f0;">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <a href="hapus_log.php?confirm=1" class="btn btn-danger">
                    <i class="fa fa-trash me-1"></i> Ya, Hapus Semua
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Dark mode
function toggleDark() {
    const isDark = document.body.classList.toggle('dark-mode');
    document.getElementById('darkIcon').className = isDark ? 'fa fa-sun' : 'fa fa-moon';
    localStorage.setItem('darkMode', isDark ? '1' : '0');
}
if (localStorage.getItem('darkMode') === '1') {
    document.body.classList.add('dark-mode');
    document.getElementById('darkIcon').className = 'fa fa-sun';
}

// Sidebar
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
}

// Konfirmasi hapus semua
function konfirmasiHapusSemua() {
    new bootstrap.Modal(document.getElementById('modalHapusSemua')).show();
}

// Live search debounce
let searchTimer;
document.getElementById('searchInput').addEventListener('input', function() {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => this.closest('form').submit(), 450);
});
</script>
</body>
</html>