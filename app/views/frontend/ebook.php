<section class="section-block bg-white" id="koleksi-ebook">

    <div class="wrap">

        <div class="section-head">
            <div class="section-head-copy">
                <span class="section-kicker">Pustaka Digital</span>
                <h2>Koleksi Ebook &amp; Modul Pembelajaran</h2>
                <p>Publikasi digital, pedoman teknis, modul pelatihan, dan materi literasi kepalangmerahan yang dapat dibaca langsung maupun diunduh.</p>
            </div>
        </div>

        <div class="ebook-grid-modern">

            <?php if (!empty($ebooks)): ?>

                <?php foreach ($ebooks as $ebook): ?>

                <a href="<?= base_url('frontendebook/detail/' . $ebook['id']) ?>" class="ebook-card-modern">

                    <div class="ebook-cover-frame">
                        <?php if (!empty($ebook['category_name'])): ?>
                            <span class="ebook-cat-badge">
                                <?= htmlspecialchars($ebook['category_name']) ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($ebook['cover_image'])): ?>
                            <img
                                src="<?= base_url('uploads/ebook_cover/' . $ebook['cover_image']) ?>"
                                alt="<?= htmlspecialchars($ebook['title']) ?>"
                                loading="lazy"
                                onerror="this.src='<?= base_url('assets/img/no-cover.png') ?>'"
                            >
                        <?php else: ?>
                            <div class="ebook-cover-placeholder">
                                <i class="fas fa-book-open" aria-hidden="true"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="ebook-card-body">
                        <h3><?= htmlspecialchars($ebook['title']) ?></h3>
                        <p class="ebook-author-line">
                            <i class="fas fa-user-pen" aria-hidden="true"></i>
                            <span><?= htmlspecialchars($ebook['author'] ?: 'PMI Jawa Tengah') ?></span>
                        </p>

                        <div class="ebook-card-cta">
                            <span>Baca &amp; Unduh</span>
                            <i class="fas fa-arrow-right" aria-hidden="true"></i>
                        </div>
                    </div>

                </a>

                <?php endforeach; ?>

            <?php else: ?>

                <div class="empty-data">
                    Belum ada koleksi ebook yang dipublikasikan.
                </div>

            <?php endif; ?>

        </div>

    </div>

</section>
