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

<div class="page-header">

<div>

<h2>
Kategori Hukum
</h2>

<p>
Data kategori dokumen hukum
</p>

</div>

<a href="<?= base_url(
'category/create'
) ?>"
class="btn-add">

Tambah Kategori

</a>

</div>

<div class="table-card">

<table>

<thead>

<tr>

<th>No</th>

<th>Nama Kategori</th>

<th>Deskripsi</th>

<th>Tanggal</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php if(!empty($categories)): ?>

<?php $no = 1; ?>

<?php foreach($categories as $category): ?>

<tr>

<td>

<?= $no++ ?>

</td>

<td>

<?= $category['category_name'] ?>

</td>

<td>

<?= $category['description'] ?>

</td>

<td>

<?= date(
'd M Y',
strtotime(
$category['created_at']
)
) ?>

</td>

<td>

<a href="<?= base_url(
'category/edit/' .
$category['id']
) ?>"
class="btn-edit">

Edit

</a>

<a href="<?= base_url(
'category/delete/' .
$category['id']
) ?>"

onclick="return confirm(
'Yakin hapus kategori?'
)"

class="btn-delete">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="5"
style="text-align:center">

Belum ada kategori

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</main>

</div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>