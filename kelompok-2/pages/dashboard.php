<?php
session_start();

// Cek login dulu
if (!isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

// Panggil koneksi database
require_once '../config/database.php';

// Ambil data dari tabel users
$query = mysqli_query($connect, "SELECT * FROM users");

if (!$query) {
    die("Query error: " . mysqli_error($connect));
}

$result = mysqli_fetch_all($query, MYSQLI_ASSOC);

require_once '../includes/header.php';
?>

<!-- Load dashboard-specific CSS -->
<link rel="stylesheet" href="../assets/css/dashboard.css">

<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="dashboard-title">
            <h2>Dashboard <?= ucfirst($_SESSION['role']) ?></h2>
            <p class="small-sub">
                Selamat datang, <?= htmlspecialchars($_SESSION['nama'] ?? '') ?> — ini area kerja Anda.
            </p>
        </div>

        <div class="user-actions">
            <div class="user-info">
                <div class="avatar" aria-hidden="true">
                    <?= strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1)) ?>
                </div>
                <div class="user-meta">
                    <span class="user-name"><?= htmlspecialchars($_SESSION['nama'] ?? '') ?></span>
                    <span class="user-role"><?= ucfirst($_SESSION['role']) ?></span>
                </div>
            </div>

            <div class="header-controls">
                <input id="feature-search" type="search" placeholder="Cari fitur..." aria-label="Cari fitur">

                <button id="theme-toggle" class="icon-btn theme-toggle" title="Ganti tema" aria-pressed="false" aria-label="Toggle light/dark theme">
                    <span class="toggle-icon icon-moon" aria-hidden="true">🌙</span>
                    <span class="toggle-icon icon-sun" aria-hidden="true">☀️</span>
                </button>

                <a href="../logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </a>
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <div class="info-card glass">
            <h3>Informasi Akun</h3>
            <div class="info-grid">
                <div>
                    <small>Username</small>
                    <div class="muted"><?= htmlspecialchars($_SESSION['role'] === 'guru' ? ($_SESSION['nip'] ?? '') : ($_SESSION['nis'] ?? '')) ?></div>
                </div>
                <div>
                    <small>Role</small>
                    <div class="muted"><?= ucfirst($_SESSION['role']) ?></div>
                </div>
                <div>
                    <small>Nama Lengkap</small>
                    <div class="muted"><?= htmlspecialchars($_SESSION['nama']) ?></div>
                </div>
            </div>
        </div>

        <div class="features">
            <table border="1" cellpadding="10" cellspacing="0">
                <tr>
                    <th>username</th>
                    <th>password</th>
                    <th>role</th>
                    <th>jenis_kelamin</th>
                </tr>

                <?php foreach ($result as $siswa) : ?>
                    <tr>
                        <td><?= htmlspecialchars($siswa['username']) ?></td>
                        <td><?= htmlspecialchars($siswa['password']) ?></td>
                        <td><?= htmlspecialchars($siswa['role']) ?></td>
                        <td><?= htmlspecialchars($siswa['jenis_kelamin']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </div>

        <button id="fab" class="fab" title="Tindakan cepat">+</button>
    </div>

    <script src="../assets/js/dashboard.js" defer></script>

    <?php require_once '../includes/footer.php'; ?>