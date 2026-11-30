<?php
function e($value): string {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function pageHeader(string $title, string $active = ''): void { ?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> · Orbit Workspace</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/app.css" rel="stylesheet">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" id="sidebar">
        <a class="brand" href="index.php"><span class="brand-mark"><i class="bi bi-layers-fill"></i></span><span>orbit<span class="brand-light">workspace</span></span></a>
        <div class="sidebar-label">WORKSPACE</div>
        <nav class="nav flex-column gap-1">
            <a class="side-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="index.php"><i class="bi bi-grid-1x2"></i> Dashboard</a>
            <a class="side-link <?= $active === 'add' ? 'active' : '' ?>" href="tambah.php"><i class="bi bi-plus-square"></i> Tambah data</a>
        </nav>
        <div class="sidebar-bottom">
            <div class="help-card"><div class="help-icon"><i class="bi bi-stars"></i></div><strong>Keep things organized</strong><p>Kelola semua dokumenmu dalam satu tempat.</p></div>
            <div class="user-mini"><div class="avatar"><?= e(strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1))) ?></div><div class="user-mini-info"><strong><?= e($_SESSION['nama'] ?? 'User') ?></strong><span>Personal workspace</span></div><i class="bi bi-three-dots"></i></div>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar"><button class="btn icon-btn d-lg-none" id="menuToggle" aria-label="Buka menu"><i class="bi bi-list"></i></button><div class="breadcrumb-text">Workspace <i class="bi bi-chevron-right"></i> <strong><?= e($title) ?></strong></div><div class="topbar-actions"><span class="status-pill"><span></span> Workspace aktif</span><div class="avatar avatar-sm"><?= e(strtoupper(substr($_SESSION['nama'] ?? 'U', 0, 1))) ?></div><form action="logout.php" method="POST" class="m-0"><?= csrfField() ?><button class="btn btn-logout" type="submit"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button></form></div></header>
        <div class="content-wrap">
<?php }
function pageFooter(): void { ?>
        </div>
        <footer class="app-footer"><span>© <?= date('Y') ?> Orbit Workspace</span><span>Built for better work <i class="bi bi-heart-fill text-danger"></i></span></footer>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body></html>
<?php }
function authHeader(string $title, string $subtitle): void { ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($title) ?> · Orbit Workspace</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet"><link href="assets/css/app.css" rel="stylesheet"></head><body class="auth-page"><div class="auth-decoration auth-decoration-one"></div><div class="auth-decoration auth-decoration-two"></div><div class="auth-layout"><section class="auth-brand-panel"><a class="brand brand-light-mode" href="login.php"><span class="brand-mark"><i class="bi bi-layers-fill"></i></span><span>orbit<span class="brand-light">workspace</span></span></a><div class="auth-hero"><div class="eyebrow"><span></span> YOUR PERSONAL WORKSPACE</div><h1>Make space for<br><em>great work.</em></h1><p>Tempat sederhana untuk menyimpan, mengatur, dan mengelola semua dokumen pentingmu.</p><div class="auth-preview"><div class="preview-top"><span></span><span></span><span></span><small>workspace overview</small></div><div class="preview-body"><div class="preview-line wide"></div><div class="preview-line"></div><div class="preview-cards"><i></i><i></i><i></i></div><div class="preview-line short"></div></div></div></div><div class="auth-brand-footer">© <?= date('Y') ?> Orbit Workspace. Made for focus.</div></section><section class="auth-form-panel"><div class="auth-form-wrap"><div class="mobile-brand"><span class="brand-mark"><i class="bi bi-layers-fill"></i></span> orbit workspace</div><div class="auth-heading"><div class="auth-icon"><i class="bi bi-shield-check"></i></div><h2><?= e($title) ?></h2><p><?= e($subtitle) ?></p></div>
<?php }
function authFooter(): void { ?>
<div class="auth-terms">Dengan melanjutkan, kamu menyetujui penggunaan workspace ini secara bertanggung jawab.</div></div></section></div><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script></body></html>
<?php }
