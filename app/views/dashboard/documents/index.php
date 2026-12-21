<!DOCTYPE html>
<html lang="id">

<head>

<?php include '../app/views/layouts/head.php'; ?>

</head>

<body>

<div class="layout-container">

    <!-- SIDEBAR -->

    <?php include '../app/views/layouts/sidebar.php'; ?>

    <!-- MAIN -->

    <div class="main-wrapper">

        <!-- TOPBAR -->

        <?php include '../app/views/layouts/topbar.php'; ?>

        <!-- CONTENT -->

        <main class="content-area">

            <div class="page-header">

                <div>

                    <h2>
                        Produk Hukum
                    </h2>

                    <p>
                        Data dokumen hukum Pustaka
                    </p>

                </div>

                <div style="display:flex; gap:10px; flex-wrap:wrap;">
                    <a href="<?= base_url('sync/office') ?>" class="dash-btn-outline" onclick="this.innerHTML='<i class=\'fas fa-spinner fa-spin\'></i> Menyinkronkan...'">
                        <i class="fas fa-rotate" aria-hidden="true"></i>
                        Sync Office
                    </a>
                    <a href="<?= base_url(
                    'documents/create'
                    ) ?>"
                    class="btn-add">

                        <i class="fas fa-plus"></i>

                        Tambah Dokumen

                    </a>
                </div>

            </div>

            <!-- TABLE -->

            <div class="table-card">
<form method="GET"

class="table-search-form">

    <input type="text"

    name="search"

    placeholder="Cari dokumen..."

    value="<?= htmlspecialchars(
    $_GET['search'] ?? ''
    ) ?>">

    <button type="submit">

        Cari

    </button>

</form>
                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Judul</th>

                            <th>Nomor</th>

                            <th>Tahun</th>

                            <th>File</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($documents)): ?>

                        <?php $no = $startNumber; ?>

                        <?php foreach($documents as $doc): ?>

                        <tr>

                            <td>
                                <?= $no++ ?>
                            </td>

                            <td>
                                <?= $doc['title'] ?>
                            </td>

                            <td>
                                <?= $doc['document_number'] ?>
                            </td>

                            <td>
                                <?= $doc['publish_year'] ?>
                            </td>

                            <td>

                                <?php if($doc['file_document']): ?>

                                <a href="<?= base_url(
                                'uploads/documents/' .
                                $doc['file_document']
                                ) ?>"
                                target="_blank">

                                    PDF

                                </a>

                                <?php endif; ?>

                            </td>

                            <td>

    <a href="<?= base_url(
    'documents/edit/' .
    $doc['id']
    ) ?>"
    class="btn-edit">

        Edit

    </a>

    <a href="<?= base_url(
    'documents/delete/' .
    $doc['id']
    ) ?>"

    onclick="return confirm(
    'Yakin hapus dokumen?'
    )"

    class="btn-delete">

        Hapus

    </a>

</td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="6"
                            style="text-align:center">

                                Belum ada dokumen

                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
<div class="pagination-wrapper">

<?php if($page > 1): ?>

<a href="?page=<?= $page - 1 ?>
&search=<?= urlencode($search) ?>">

    Prev

</a>

<?php endif; ?>

<?php for($i=1; $i <= $totalPages; $i++): ?>

<a href="?page=<?= $i ?>
&search=<?= urlencode($search) ?>"

class="
<?= $i == $page
? 'active-page'
: ''
?>">

<?= $i ?>

</a>

<?php endfor; ?>

<?php if($page < $totalPages): ?>

<a href="?page=<?= $page + 1 ?>
&search=<?= urlencode($search) ?>">

    Next

</a>

<?php endif; ?>

</div>
            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>