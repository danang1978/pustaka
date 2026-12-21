<?php



/* =========================================
   MENU DINAMIS
========================================= */

$menus = $menus ?? [];

/* =========================================
   DATA DASHBOARD DINAMIS
========================================= */

$totalUsers =
$totalUsers ?? 0;

$totalLogin =
$totalLogin ?? 0;

$totalMessages =
$totalMessages ?? 0;

$totalReports =
$totalReports ?? 0;

$activityLogs =
$activityLogs ?? [];

?>

<!DOCTYPE html>
<html lang="id">

<head>

<?php include '../app/views/layouts/head.php'; ?>

</head>

<body>

<div class="layout-container">

    <!-- SIDEBAR -->

    <?php include
    '../app/views/layouts/sidebar.php'; ?>

    <div class="main-wrapper">

        <!-- TOPBAR -->

        <?php include
        '../app/views/layouts/topbar.php'; ?>

        <main class="content-area">

            <!-- =====================================
                 DASHBOARD CARD
            ====================================== -->

       <div class="analytics-grid">

    <!-- EBOOK -->

    <div class="analytics-card">

        <div class="analytics-icon blue">

            <i class="fas fa-book"></i>

        </div>

        <div>

            <p>
                Total Ebook
            </p>

            <h2>

                <?= number_format(
                $totalEbooks
                ) ?>

            </h2>

        </div>

    </div>

    <!-- DOKUMEN -->

    <div class="analytics-card">

        <div class="analytics-icon green">

            <i class="fas fa-scale-balanced"></i>

        </div>

        <div>

            <p>
                Produk Hukum
            </p>

            <h2>

                <?= number_format(
                $totalDocuments
                ) ?>

            </h2>

        </div>

    </div>

    <!-- KATEGORI -->

    <div class="analytics-card">

        <div class="analytics-icon orange">

            <i class="fas fa-layer-group"></i>

        </div>

        <div>

            <p>
                Kategori
            </p>

            <h2>

                <?= number_format(
                $totalCategories
                ) ?>

            </h2>

        </div>

    </div>

    <!-- VIEW -->

    <div class="analytics-card">

        <div class="analytics-icon purple">

            <i class="fas fa-eye"></i>

        </div>

        <div>

            <p>
                Total Dilihat
            </p>

            <h2>

                <?= number_format(
                $totalViews
                ) ?>

            </h2>

        </div>

    </div>

    <!-- DOWNLOAD -->

    <div class="analytics-card">

        <div class="analytics-icon red">

            <i class="fas fa-download"></i>

        </div>

        <div>

            <p>
                Total Download
            </p>

            <h2>

                <?= number_format(
                $totalDownloads
                ) ?>

            </h2>

        </div>

    </div>

</div>


<div class="dashboard-chart-card">

    <div class="table-header">

        <h3>
            Statistik Sistem
        </h3>

    </div>

    <canvas id="dashboardChart"></canvas>

</div>

            <!-- =====================================
                 TABLE LOG
            ====================================== -->

        <div class="activity-card">

    <div class="table-header">

        <h3>
            Aktivitas Terbaru
        </h3>

    </div>

    <?php if(!empty($activityLogs)): ?>

    <?php foreach($activityLogs as $log): ?>

    <div class="activity-item">

        <div class="activity-icon">

            <i class="fas fa-clock"></i>

        </div>

        <div>

            <h4>

                <?= $log['fullname'] ?>

            </h4>

            <p>

                <?= $log['activity'] ?>

            </p>

            <span>

                <?= date(
                'd M Y H:i',
                strtotime(
                $log['created_at']
                )
                ) ?>

            </span>

        </div>

    </div>

    <?php endforeach; ?>

    <?php endif; ?>

</div>

        </main>

    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

const ctx =
document.getElementById(
'dashboardChart'
);

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            'Ebook',
            'Dokumen',
            'Kategori',
            'Dilihat',
            'Download'

        ],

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
                '#dc2626'
            ],

            borderRadius: 10,
            maxBarThickness: 54

        }]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: false

            }

        },

        scales: {
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(15, 23, 42, 0.06)'
                }
            },
            x: {
                grid: {
                    display: false
                }
            }
        }

    }

});

</script>
<?php include
'../app/views/layouts/admin_footer.php'; ?>