<?php include '../app/views/frontend/layouts/header.php'; ?>

<section class="page-banner">
    <div class="page-banner-content">
        <div class="page-breadcrumb">
            <a href="<?= base_url() ?>">Beranda</a>
            <i class="fas fa-chevron-right" style="font-size:0.65rem;" aria-hidden="true"></i>
            <span>Kontak</span>
        </div>
        <h1>Kontak Kami</h1>
        <p>Hubungi tim pengelola Pustaka Digital &amp; INFOKOM PMI Provinsi Jawa Tengah.</p>
    </div>
</section>

<section class="frontend-page-section">
    <div class="frontend-container">
        <div class="contact-grid">

            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fas fa-envelope" aria-hidden="true"></i>
                </div>
                <h3>Email Resmi</h3>
                <p>Kirimkan pertanyaan, permintaan dokumen, atau masukan melalui email resmi INFOKOM PMI Jawa Tengah.</p>
                <a href="mailto:infokompmijateng@gmail.com" class="contact-cta">
                    infokompmijateng@gmail.com
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fab fa-whatsapp" aria-hidden="true"></i>
                </div>
                <h3>Layanan WhatsApp</h3>
                <p>Hubungi admin pengelola untuk bantuan akses dokumen maupun koordinasi informasi secara cepat.</p>
                <a href="https://wa.me/62818296667" target="_blank" rel="noopener noreferrer" class="contact-cta">
                    Chat 081 829 6667
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>

            <div class="contact-card">
                <div class="contact-card-icon">
                    <i class="fas fa-location-dot" aria-hidden="true"></i>
                </div>
                <h3>Markas PMI Provinsi Jawa Tengah</h3>
                <p>Jl. Arumsari RT 11 RW 02, Sambiroto, Kec. Tembalang, Kota Semarang, Jawa Tengah.</p>
                <span class="contact-cta" style="color:var(--ink-500);">
                    <i class="fas fa-clock" aria-hidden="true"></i>
                    Senin – Jumat, 08.00 – 16.00 WIB
                </span>
            </div>

        </div>
    </div>
</section>

<?php include '../app/views/frontend/layouts/footer.php'; ?>
