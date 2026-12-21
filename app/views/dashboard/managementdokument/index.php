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

            <!-- PAGE HEADER -->
            <div class="page-header">
                <div>
                    <h2>Management Dokumen</h2>
                    <p>Kelola dan telusuri seluruh dokumen hukum internal dan publik berdasarkan kategori.</p>
                </div>

                <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
                    <a href="<?= base_url('sync/office') ?>" class="dash-btn-outline" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Menyinkronkan...'">
                        <i class="fas fa-rotate" aria-hidden="true"></i>
                        Sync Office Literasi
                    </a>
                    <a href="<?= base_url('documents/create') ?>" class="btn-add">
                        <i class="fas fa-plus" aria-hidden="true"></i>
                        Tambah Dokumen
                    </a>
                </div>
            </div>

            <!-- SEARCH TOOLBAR -->
            <div class="mgmt-toolbar">
                <form method="GET" action="<?= base_url('managementdokument') ?>" class="mgmt-search-form">
                    <div class="mgmt-search-input">
                        <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                        <input
                            type="text"
                            name="search"
                            placeholder="Cari judul, nomor dokumen, atau kategori..."
                            value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                        >
                    </div>
                    <button type="submit" class="mgmt-search-btn">Cari</button>
                    <?php if (!empty($search)): ?>
                        <a href="<?= base_url('managementdokument') ?>" class="dash-btn-outline">Reset</a>
                    <?php endif; ?>
                </form>
            </div>

            <!-- SEARCH RESULTS -->
            <?php if (!empty($search)): ?>

                <div class="mgmt-cat-card">
                    <div class="mgmt-cat-card-head">
                        <div class="mgmt-cat-title">
                            <div class="mgmt-cat-icon">
                                <i class="fas fa-magnifying-glass" aria-hidden="true"></i>
                            </div>
                            <div>
                                <h3>Hasil Pencarian: "<?= htmlspecialchars($search) ?>"</h3>
                                <p>Menampilkan dokumen yang cocok dengan kata kunci</p>
                            </div>
                        </div>
                        <span class="mgmt-count-badge"><?= count($searchResults) ?> Dokumen</span>
                    </div>

                    <?php if (!empty($searchResults)): ?>
                        <div class="mgmt-table-wrap">
                            <table class="mgmt-table">
                                <thead>
                                    <tr>
                                        <th style="width:56px;">No</th>
                                        <th>Judul Dokumen</th>
                                        <th>Kategori</th>
                                        <th style="width:90px;">Tahun</th>
                                        <th style="width:100px;">Dilihat</th>
                                        <th style="width:110px;">Unduhan</th>
                                        <th style="width:110px; text-align:right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($searchResults as $doc): ?>
                                        <tr>
                                            <td><?= $no++ ?></td>
                                            <td>
                                                <div class="mgmt-doc-title">
                                                    <strong><?= htmlspecialchars($doc['title']) ?></strong>
                                                    <?php if (!empty($doc['document_number'])): ?>
                                                        <small><?= htmlspecialchars($doc['document_number']) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td><span class="mgmt-year-badge"><?= htmlspecialchars($doc['category_name'] ?? '-') ?></span></td>
                                            <td><span class="mgmt-year-badge"><?= htmlspecialchars($doc['publish_year'] ?? '-') ?></span></td>
                                            <td>
                                                <span class="mgmt-metric">
                                                    <i class="fas fa-eye" aria-hidden="true"></i>
                                                    <?= number_format((int)$doc['total_views']) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="mgmt-metric">
                                                    <i class="fas fa-download" aria-hidden="true"></i>
                                                    <?= number_format((int)$doc['total_downloads']) ?>
                                                </span>
                                            </td>
                                            <td style="text-align:right;">
                                                <div class="mgmt-actions">
                                                    <a href="<?= base_url('managementdokument/detail/' . $doc['id']) ?>" class="mgmt-action-btn view" title="Lihat Detail & Preview">
                                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                                    </a>
                                                    <a href="<?= base_url('managementdokument/download/' . $doc['id']) ?>" class="mgmt-action-btn download" title="Unduh PDF">
                                                        <i class="fas fa-download" aria-hidden="true"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div style="padding:2.5rem; text-align:center; color:#64748b;">
                            Dokumen dengan kata kunci tersebut tidak ditemukan.
                        </div>
                    <?php endif; ?>
                </div>

            <?php endif; ?>

            <!-- CATEGORY QUICK-JUMP PILLS & GROUPED TABLES -->
            <?php if (empty($search) && !empty($groupedDocuments)): ?>

                <div class="mgmt-cat-pills" aria-label="Navigasi Kategori">
                    <?php foreach ($groupedDocuments as $group): ?>
                        <a href="#cat-<?= (int)$group['category']['id'] ?>" class="mgmt-cat-pill">
                            <?= htmlspecialchars($group['category']['category_name']) ?>
                            <span><?= number_format((int)$group['totalData']) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>

                <?php foreach ($groupedDocuments as $group): ?>
                    <?php
                    $category   = $group['category'];
                    $documents  = $group['documents'];
                    $page       = (int)$group['page'];
                    $totalPages = (int)$group['totalPages'];
                    $totalData  = (int)$group['totalData'];
                    ?>

                    <div class="mgmt-cat-card" id="cat-<?= (int)$category['id'] ?>">

                        <div class="mgmt-cat-card-head">
                            <div class="mgmt-cat-title">
                                <div class="mgmt-cat-icon">
                                    <i class="fas fa-folder-open" aria-hidden="true"></i>
                                </div>
                                <div>
                                    <h3><?= htmlspecialchars($category['category_name']) ?></h3>
                                    <?php if (!empty($category['description'])): ?>
                                        <p><?= htmlspecialchars($category['description']) ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <span class="mgmt-count-badge"><?= number_format($totalData) ?> Dokumen</span>
                        </div>

                        <div class="mgmt-table-wrap">
                            <table class="mgmt-table">
                                <thead>
                                    <tr>
                                        <th style="width:56px;">No</th>
                                        <th>Judul &amp; Nomor Dokumen</th>
                                        <th style="width:92px;">Tahun</th>
                                        <th style="width:100px;">Dilihat</th>
                                        <th style="width:110px;">Unduhan</th>
                                        <th style="width:110px; text-align:right;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($documents)): ?>
                                        <?php $no = (($page - 1) * 5) + 1; ?>
                                        <?php foreach ($documents as $doc): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td>
                                                    <div class="mgmt-doc-title">
                                                        <strong><?= htmlspecialchars($doc['title']) ?></strong>
                                                        <?php if (!empty($doc['document_number'])): ?>
                                                            <small><?= htmlspecialchars($doc['document_number']) ?></small>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                                <td><span class="mgmt-year-badge"><?= htmlspecialchars($doc['publish_year'] ?? '-') ?></span></td>
                                                <td>
                                                    <span class="mgmt-metric">
                                                        <i class="fas fa-eye" aria-hidden="true"></i>
                                                        <?= number_format((int)$doc['total_views']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="mgmt-metric">
                                                        <i class="fas fa-download" aria-hidden="true"></i>
                                                        <?= number_format((int)$doc['total_downloads']) ?>
                                                    </span>
                                                </td>
                                                <td style="text-align:right;">
                                                    <div class="mgmt-actions">
                                                        <a href="<?= base_url('managementdokument/detail/' . $doc['id']) ?>" class="mgmt-action-btn view" title="Lihat Detail & Preview">
                                                            <i class="fas fa-eye" aria-hidden="true"></i>
                                                        </a>
                                                        <a href="<?= base_url('managementdokument/download/' . $doc['id']) ?>" class="mgmt-action-btn download" title="Unduh PDF">
                                                            <i class="fas fa-download" aria-hidden="true"></i>
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" style="text-align:center; padding:2rem; color:#64748b;">
                                                Belum ada dokumen pada kategori ini.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($totalPages > 1): ?>
                            <div class="mgmt-cat-foot">
                                <span class="mgmt-page-info">Halaman <?= $page ?> dari <?= $totalPages ?></span>
                                <div class="mgmt-pagination">
                                    <?php if ($page > 1): ?>
                                        <a href="?page_<?= (int)$category['id'] ?>=<?= $page - 1 ?>&search=<?= urlencode($_GET['search'] ?? '') ?>#cat-<?= (int)$category['id'] ?>">Prev</a>
                                    <?php endif; ?>

                                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                                        <a href="?page_<?= (int)$category['id'] ?>=<?= $i ?>&search=<?= urlencode($_GET['search'] ?? '') ?>#cat-<?= (int)$category['id'] ?>" class="<?= $i === $page ? 'active-page' : '' ?>">
                                            <?= $i ?>
                                        </a>
                                    <?php endfor; ?>

                                    <?php if ($page < $totalPages): ?>
                                        <a href="?page_<?= (int)$category['id'] ?>=<?= $page + 1 ?>&search=<?= urlencode($_GET['search'] ?? '') ?>#cat-<?= (int)$category['id'] ?>">Next</a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            <?php endif; ?>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>
