<?php
$menus          = $menus ?? [];
$totalEbooks    = (int)($totalEbooks ?? 0);
$totalDocuments = (int)($totalDocuments ?? 0);
$totalCategories = (int)($totalCategories ?? 0);
$totalViews     = (int)($totalViews ?? 0);
$totalDownloads = (int)($totalDownloads ?? 0);
$activityLogs   = $activityLogs ?? [];
$adminName      = htmlspecialchars($_SESSION['fullname'] ?? 'Administrator');
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <?php include '../app/views/layouts/head.php'; ?>
</head>

<body>

<div class="layout-container">

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <div class="main-wrapper">

        <?php include '../app/views/layouts/topbar.php'; ?>

        <main class="content-area">

            <!-- WELCOME BANNER -->
            <div class="dash-welcome">
                <div class="dash-welcome-copy">
                    <h1>Selamat Datang, <?= $adminName ?></h1>
                    <p>Ringkasan repositori dokumen hukum, koleksi ebook digital, dan aktivitas sistem Pustaka PMI Jawa Tengah.</p>
                </div>
                <div class="dash-quick-actions">
                    <a href="<?= base_url('sync/office') ?>" class="dash-btn-outline" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Menyinkronkan...'">
                        <i class="fas fa-rotate" aria-hidden="true"></i>
                        Sync Office Literasi
                    </a>
                    <a href="<?= base_url('documents/create') ?>" class="dash-btn-primary">
                        <i class="fas fa-plus" aria-hidden="true"></i>
                        Tambah Dokumen
                    </a>
                    <a href="<?= base_url('ebook/create') ?>" class="dash-btn-outline">
                        <i class="fas fa-book-medical" aria-hidden="true"></i>
                        Tambah Ebook
                    </a>
                </div>
            </div>

            <!-- KPI CARDS -->
            <div class="analytics-grid">

                <div class="analytics-card">
                    <div class="analytics-icon blue">
                        <i class="fas fa-book" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p>Total Ebook</p>
                        <h2><?= number_format($totalEbooks) ?></h2>
                    </div>
                </div>

                <div class="analytics-card">
                    <div class="analytics-icon green">
                        <i class="fas fa-scale-balanced" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p>Produk Hukum</p>
                        <h2><?= number_format($totalDocuments) ?></h2>
                    </div>
                </div>

                <div class="analytics-card">
                    <div class="analytics-icon orange">
                        <i class="fas fa-layer-group" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p>Kategori</p>
                        <h2><?= number_format($totalCategories) ?></h2>
                    </div>
                </div>

                <div class="analytics-card">
                    <div class="analytics-icon purple">
                        <i class="fas fa-eye" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p>Total Dilihat</p>
                        <h2><?= number_format($totalViews) ?></h2>
                    </div>
                </div>

                <div class="analytics-card">
                    <div class="analytics-icon red">
                        <i class="fas fa-download" aria-hidden="true"></i>
                    </div>
                    <div>
                        <p>Total Unduhan</p>
                        <h2><?= number_format($totalDownloads) ?></h2>
                    </div>
                </div>

            </div>

            <!-- 2-COLUMN CHART & ACTIVITY TIMELINE -->
            <div class="dash-main-grid">

                <div class="dashboard-chart-card">
                    <div class="table-header">
                        <div>
                            <h3>Statistik Repositori</h3>
                            <span class="card-subtitle">Distribusi konten &amp; interaksi publik</span>
                        </div>
                    </div>
                    <canvas id="dashboardChart" height="125"></canvas>
                </div>

                <div class="activity-card">
                    <div class="table-header">
                        <div>
                            <h3>Aktivitas Terbaru</h3>
                            <span class="card-subtitle">Log tindakan pengguna terbaru</span>
                        </div>
                    </div>

                    <div class="activity-list">
                        <?php if (!empty($activityLogs)): ?>
                            <?php foreach ($activityLogs as $log): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <i class="fas fa-clock" aria-hidden="true"></i>
                                    </div>
                                    <div>
                                        <h4><?= htmlspecialchars($log['fullname'] ?? 'Sistem') ?></h4>
                                        <p><?= htmlspecialchars($log['activity'] ?? '') ?></p>
                                        <span><?= date('d M Y, H:i', strtotime($log['created_at'])) ?></span>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="card-subtitle">Belum ada aktivitas tercatat.</p>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </main>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
(function () {
    var ctx = document.getElementById('dashboardChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Ebook', 'Dokumen', 'Kategori', 'Dilihat', 'Unduhan'],
            datasets: [{
                label: 'Total',
                data: [
                    <?= $totalEbooks ?>,
                    <?= $totalDocuments ?>,
                    <?= $totalCategories ?>,
                    <?= $totalViews ?>,
                    <?= $totalDownloads ?>
                ],
                backgroundColor: [
                    '#2563eb',
                    '#059669',
                    '#ea580c',
                    '#7c3aed',
                    '#c81e1e'
                ],
                borderRadius: 8,
                maxBarThickness: 46
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    padding: 10,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(15, 23, 42, 0.06)' },
                    ticks: { color: '#64748b', font: { size: 12 } }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#334155', font: { size: 12, weight: '600' } }
                }
            }
        }
    });
})();
</script>

<?php include '../app/views/layouts/admin_footer.php'; ?>
</body>
</html>
