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

<!-- HEADER -->

<div class="page-header">

<div>

<h2>
Management Ebook
</h2>

<p>
Kelola ebook digital
</p>

</div>

<a href="<?= base_url(
'ebook/create'
) ?>"
class="btn-add">

<i class="fas fa-plus"></i>

Tambah Ebook

</a>

</div>

<!-- SEARCH -->

<div class="management-search-box">

<i class="fas fa-search"></i>

<input type="text"

id="searchInput"

placeholder="Cari ebook...">

</div>

<!-- TABLE -->

<div class="table-card">

<table id="ebookTable">

<thead>

<tr>

<th>No</th>

<th>Cover</th>

<th>Judul</th>

<th>Kategori</th>

<th>Author</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php if(!empty($ebooks)): ?>

<?php $no = 1; ?>

<?php foreach($ebooks as $ebook): ?>

<tr>

<td>

<?= $no++ ?>

</td>

<!-- COVER -->

<td>

<img

src="<?= base_url(
'uploads/ebook_cover/' .
$ebook['cover_image']
) ?>"

class="table-cover"

onerror="
this.src='<?= base_url(
'assets/img/no-cover.png'
) ?>'
">

</td>

<!-- TITLE -->

<td>

<div class="ebook-table-title">

<h4>

<?= $ebook['title'] ?>

</h4>

<span>

<?= $ebook['total_views'] ?>

views

•

<?= $ebook['total_downloads'] ?>

download

</span>

</div>

</td>

<!-- CATEGORY -->

<td>

<?= $ebook['category_name'] ?>

</td>

<!-- AUTHOR -->

<td>

<?= $ebook['author'] ?>

</td>

<!-- STATUS -->

<td>

<span class="
status-badge
<?= $ebook['status'] ?>
">

<?= $ebook['status'] ?>

</span>

</td>

<!-- ACTION -->

<td>

<div class="table-action">

<!-- DETAIL -->

<a href="<?= base_url(
'ebook/detail/' .
$ebook['id']
) ?>"

 class="btn-table-action
                                        btn-view">

                                            <i class="fas fa-eye"></i>


</a>

<!-- EDIT -->

<a href="<?= base_url(
'managementebook/edit/' .
$ebook['id']
) ?>"

class="btn-edit">

<i class="fas fa-pen"></i>

</a>

<!-- DELETE -->

<a href="<?= base_url(
'managementebook/delete/' .
$ebook['id']
) ?>"

onclick="return confirm(
'Yakin hapus ebook?'
)"

class="btn-delete">

<i class="fas fa-trash"></i>

</a>

</div>

</td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

</tbody>

</table>

</div>

</main>

</div>

</div>
<?php include '../app/views/layouts/admin_footer.php'; ?>
<script>

document.addEventListener(

'DOMContentLoaded',

function(){

    const search =
    document.getElementById(
    'searchInput'
    );

    if(search)
    {

        search.addEventListener(

        'keyup',

        function(){

            const keyword =
            this.value.toLowerCase();

            const rows =
            document.querySelectorAll(
            '#ebookTable tbody tr'
            );

            rows.forEach(function(row){

                const text =
                row.innerText.toLowerCase();

                row.style.display =

                text.includes(keyword)
                ? ''
                : 'none';

            });

        });

    }

});

</script>

</body>
</html>