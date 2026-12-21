<section class="section-block bg-subtle" id="layanan-pustaka">

    <div class="wrap">

        <div class="section-head">
            <div class="section-head-copy">
                <span class="section-kicker">Direktori Regulasi</span>
                <h2>Layanan Produk Hukum Pustaka</h2>
                <p>Pilih kategori untuk menelusuri dokumen hukum, pedoman resmi, dan arsip regulasi PMI Provinsi Jawa Tengah.</p>
            </div>
            <a href="<?= base_url('produk') ?>" class="section-action-link">
                Semua Produk Hukum
                <i class="fas fa-arrow-right" aria-hidden="true"></i>
            </a>
        </div>

        <?php
        $features = [];

        foreach ($categories as $category) {
            $icon = 'fas fa-folder-open';

            if (stripos($category['category_name'], 'peraturan') !== false) {
                $icon = 'fas fa-scale-balanced';
            } elseif (stripos($category['category_name'], 'keputusan') !== false) {
                $icon = 'fas fa-gavel';
            } elseif (stripos($category['category_name'], 'surat') !== false) {
                $icon = 'fas fa-envelope-open-text';
            } elseif (stripos($category['category_name'], 'sop') !== false) {
                $icon = 'fas fa-list-check';
            } elseif (stripos($category['category_name'], 'mou') !== false) {
                $icon = 'fas fa-handshake';
            }

            $totalDocuments = count($documentsByCategory[$category['id']] ?? []);

            $features[] = [
                'id'    => $category['id'],
                'icon'  => $icon,
                'title' => $category['category_name'],
                'desc'  => $category['description'],
                'total' => $totalDocuments
            ];
        }
        ?>

        <div class="category-grid">

            <?php foreach ($features as $feature): ?>

            <a href="<?= base_url('produk/kategori/' . $feature['id']) ?>" class="category-card">

                <div class="category-card-head">
                    <div class="category-icon">
                        <i class="<?= $feature['icon'] ?>" aria-hidden="true"></i>
                    </div>
                    <span class="category-count">
                        <?= number_format($feature['total']) ?> Dokumen
                    </span>
                </div>

                <h3><?= htmlspecialchars($feature['title']) ?></h3>
                <p><?= htmlspecialchars($feature['desc']) ?></p>

                <div class="category-card-foot">
                    <span>Telusuri Dokumen</span>
                    <i class="fas fa-arrow-right" aria-hidden="true"></i>
                </div>

            </a>

            <?php endforeach; ?>

        </div>

    </div>

</section>
