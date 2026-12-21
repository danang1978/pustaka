<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-content">
        <div class="page-breadcrumb">
            <a href="<?= base_url() ?>">Beranda</a>
            <i class="fas fa-chevron-right" style="font-size:0.65rem;" aria-hidden="true"></i>
            <span>Fitur</span>
        </div>
        <h1>Fitur Sistem</h1>
        <p>Layanan dan kapabilitas modern Pustaka Digital PMI Provinsi Jawa Tengah.</p>
    </div>
</section>

<section class="frontend-page-section">
    <div class="frontend-container">
        <div class="feature-page-grid">

            <div class="feature-page-card">
                <i class="fas fa-scale-balanced" aria-hidden="true"></i>
                <h3>Direktori Produk Hukum</h3>
                <p>Pengelompokan arsip peraturan organisasi, surat keputusan, SOP, dan pedoman secara terstruktur per kategori.</p>
            </div>

            <div class="feature-page-card">
                <i class="fas fa-book-open" aria-hidden="true"></i>
                <h3>Koleksi Ebook Digital</h3>
                <p>Pustaka buku digital, modul pelatihan, dan materi literasi kepalangmerahan siap baca langsung di browser.</p>
            </div>

            <div class="feature-page-card">
                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                <h3>Pencarian Instan</h3>
                <p>Temukan dokumen hukum maupun nomor peraturan dengan cepat melalui kolom pencarian terpadu.</p>
            </div>

            <div class="feature-page-card">
                <i class="fas fa-file-arrow-down" aria-hidden="true"></i>
                <h3>Pratinjau &amp; Unduh PDF</h3>
                <p>Baca dokumen langsung tanpa perlu aplikasi tambahan atau unduh file PDF asli secara langsung.</p>
            </div>

        </div>
    </div>
</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>
