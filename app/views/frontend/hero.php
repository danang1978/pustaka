<section class="hero-exec">

<?php
$totalDocuments = isset($totalDocuments) ? (int)$totalDocuments : 0;
$totalCategories = isset($totalCategories) ? (int)$totalCategories : 0;
$totalViews = isset($totalViews) ? (int)$totalViews : 0;
$totalDownloads = isset($totalDownloads) ? (int)$totalDownloads : 0;
$totalEbooks = isset($totalEbooks) ? (int)$totalEbooks : 0;
$totalEbookCategories = isset($totalEbookCategories) ? (int)$totalEbookCategories : 0;
?>

<div class="hero-grid">

    <div class="hero-copy">

        <span class="hero-eyebrow">
            <i class="fas fa-shield-halved" aria-hidden="true"></i>
            Portal Resmi Pustaka Digital PMI Jawa Tengah
        </span>

        <h2 class="hero-title">
            Dokumentasi Hukum &amp; Pustaka Digital <span>PMI Jawa Tengah</span>
        </h2>

        <p class="hero-lead">
            Akses terpadu untuk peraturan organisasi, surat keputusan, standar operasional prosedur (SOP), perjanjian kerja sama, serta koleksi ebook literasi kepalangmerahan secara cepat dan terverifikasi.
        </p>

        <form action="<?= base_url('produk') ?>" method="GET" class="hero-search" role="search">
            <i class="fas fa-magnifying-glass hero-search-icon" aria-hidden="true"></i>
            <input
                type="search"
                name="keyword"
                placeholder="Cari peraturan, surat keputusan, SOP, atau nomor dokumen..."
                aria-label="Cari produk hukum"
            >
            <button type="submit">Cari Dokumen</button>
        </form>

        <div class="hero-quick-links">
            <span>Akses cepat:</span>
            <a href="#layanan-pustaka" class="hero-quick-pill">
                <i class="fas fa-scale-balanced" aria-hidden="true"></i>
                Kategori Produk Hukum
            </a>
            <a href="#koleksi-ebook" class="hero-quick-pill">
                <i class="fas fa-book-open" aria-hidden="true"></i>
                Koleksi Ebook Digital
            </a>
        </div>

        <div class="hero-trust-row">
            <span><i class="fas fa-circle-check" aria-hidden="true"></i> Dokumen Resmi Terverifikasi</span>
            <span><i class="fas fa-clock" aria-hidden="true"></i> Akses Publik 24/7</span>
            <span><i class="fas fa-file-pdf" aria-hidden="true"></i> Pratinjau &amp; Unduh Langsung</span>
        </div>

    </div>

    <div class="stats-panel" aria-label="Statistik Digital Library">

        <div class="stats-panel-head">
            <div>
                <h3>Statistik Repositori</h3>
                <p>Data publikasi &amp; akses publik terkini</p>
            </div>
            <span class="live-pill">
                <i class="fas fa-circle" aria-hidden="true"></i>
                Aktif
            </span>
        </div>

        <div class="stats-matrix">

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-file-contract" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalDocuments) ?></div>
                    <div class="stat-tile-label">Dokumen Hukum</div>
                </div>
            </div>

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-layer-group" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalCategories) ?></div>
                    <div class="stat-tile-label">Kategori Hukum</div>
                </div>
            </div>

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-book" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalEbooks) ?></div>
                    <div class="stat-tile-label">Koleksi Ebook</div>
                </div>
            </div>

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-bookmark" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalEbookCategories) ?></div>
                    <div class="stat-tile-label">Kategori Ebook</div>
                </div>
            </div>

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-eye" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalViews) ?></div>
                    <div class="stat-tile-label">Total Kunjungan</div>
                </div>
            </div>

            <div class="stat-tile">
                <div class="stat-tile-icon">
                    <i class="fas fa-download" aria-hidden="true"></i>
                </div>
                <div class="stat-tile-body">
                    <div class="stat-tile-value"><?= number_format($totalDownloads) ?></div>
                    <div class="stat-tile-label">Total Unduhan</div>
                </div>
            </div>

        </div>

    </div>

</div>

</section>
