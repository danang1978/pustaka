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

            <?php
            $ebooks = $ebooks ?? [];
            $uniqueCategories = [];
            foreach ($ebooks as $eb) {
                $c = trim((string)($eb['category_name'] ?? ''));
                if ($c !== '' && !in_array($c, $uniqueCategories, true)) {
                    $uniqueCategories[] = $c;
                }
            }
            sort($uniqueCategories);
            ?>

            <!-- HEADER -->
            <div class="page-header">
                <div>
                    <h2>Koleksi Ebook Digital</h2>
                    <p>Jelajahi, baca, dan kelola koleksi buku digital serta modul pembelajaran PMI Jawa Tengah.</p>
                </div>

                <a href="<?= base_url('ebook/create') ?>" class="btn-add">
                    <i class="fas fa-plus" aria-hidden="true"></i>
                    Tambah Ebook
                </a>
            </div>

            <!-- TOOLBAR: SEARCH + CATEGORY FILTER -->
            <div class="ebook-shelf-toolbar">
                <div class="ebook-shelf-search">
                    <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                    <input type="text" id="searchEbook" placeholder="Cari judul ebook atau penulis...">
                </div>

                <?php if (!empty($uniqueCategories)): ?>
                    <div class="ebook-filter-pills" id="ebookCategoryFilter">
                        <button type="button" class="ebook-filter-pill active" data-cat="all">
                            Semua (<?= count($ebooks) ?>)
                        </button>
                        <?php foreach ($uniqueCategories as $catName): ?>
                            <button type="button" class="ebook-filter-pill" data-cat="<?= htmlspecialchars(strtolower($catName)) ?>">
                                <?= htmlspecialchars($catName) ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- COMPACT HORIZONTAL SHELF GRID -->
            <div class="ebook-shelf-grid" id="ebookShelfGrid">

                <?php if (!empty($ebooks)): ?>
                    <?php foreach ($ebooks as $ebook): ?>
                        <?php
                        $catLabel = trim((string)($ebook['category_name'] ?? 'Ebook'));
                        $coverImg = trim((string)($ebook['cover_image'] ?? ''));
                        ?>
                        <article
                            class="ebook-shelf-card ebook-item"
                            data-cat="<?= htmlspecialchars(strtolower($catLabel)) ?>"
                        >
                            <div class="ebook-shelf-cover">
                                <?php if ($coverImg !== ''): ?>
                                    <img
                                        src="<?= base_url('uploads/ebook_cover/' . rawurlencode($coverImg)) ?>"
                                        alt="<?= htmlspecialchars($ebook['title']) ?>"
                                        loading="lazy"
                                        onerror="this.src='<?= base_url('assets/img/no-cover.png') ?>'"
                                    >
                                <?php else: ?>
                                    <div class="ebook-shelf-cover-empty">
                                        <i class="fas fa-book-open" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="ebook-shelf-info">
                                <span class="ebook-shelf-cat"><?= htmlspecialchars($catLabel) ?></span>
                                <h3><?= htmlspecialchars($ebook['title']) ?></h3>
                                <p class="ebook-shelf-author">
                                    <i class="fas fa-user-pen" aria-hidden="true"></i>
                                    <?= htmlspecialchars($ebook['author'] ?: 'PMI Jawa Tengah') ?>
                                </p>

                                <div class="ebook-shelf-foot">
                                    <div class="ebook-shelf-stats">
                                        <span title="Dilihat">
                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                            <?= number_format((int)$ebook['total_views']) ?>
                                        </span>
                                        <span title="Diunduh">
                                            <i class="fas fa-download" aria-hidden="true"></i>
                                            <?= number_format((int)$ebook['total_downloads']) ?>
                                        </span>
                                    </div>

                                    <a href="<?= base_url('ebook/detail/' . $ebook['id']) ?>" class="ebook-shelf-btn">
                                        <span>Baca</span>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-data" style="grid-column:1/-1; text-align:center; padding:3rem; background:#fff; border:1px dashed #cbd5e1; border-radius:16px; color:#64748b;">
                        Belum ada koleksi ebook.
                    </div>
                <?php endif; ?>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

<script>
(function () {
    var searchInput = document.getElementById('searchEbook');
    var pills = document.querySelectorAll('#ebookCategoryFilter .ebook-filter-pill');
    var items = document.querySelectorAll('#ebookShelfGrid .ebook-item');
    var activeCat = 'all';

    function applyFilter() {
        var kw = searchInput ? searchInput.value.trim().toLowerCase() : '';
        items.forEach(function (item) {
            var itemCat = item.getAttribute('data-cat') || '';
            var matchCat = (activeCat === 'all' || itemCat === activeCat);
            var matchKw = (kw === '' || item.innerText.toLowerCase().indexOf(kw) !== -1);
            item.style.display = (matchCat && matchKw) ? '' : 'none';
        });
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    pills.forEach(function (pill) {
        pill.addEventListener('click', function () {
            pills.forEach(function (p) { p.classList.remove('active'); });
            pill.classList.add('active');
            activeCat = pill.getAttribute('data-cat') || 'all';
            applyFilter();
        });
    });
})();
</script>

</body>
</html>
