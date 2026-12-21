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
Management Menu
</h2>

<p>
Data menu sidebar aplikasi
</p>

</div>

<a href="<?= base_url(
'menu/create'
) ?>"
class="btn-add">

<i class="fas fa-plus"></i>

Tambah Menu

</a>

</div>

<div class="table-card">

<table>

<thead>

<tr>

<th>No</th>

<th>Nama Menu</th>

<th>Link</th>

<th>Icon</th>

<th>Parent</th>

<th>Urutan</th>

<th>Status</th>

<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php if(!empty($menuData)): ?>

<?php

/* =========================================
PARENT MENU
========================================= */

$parentMenus =
array_filter(

    $menuData,

    function($menu){

        return
        $menu['parent_id'] == 0;

    }

);

?>

<?php $no = 1; ?>

<?php foreach($parentMenus as $parent): ?>

<!-- =====================================
PARENT ROW
===================================== -->

<tr class="parent-row">

<td>

<?= $no++ ?>

</td>

<td>

<strong>

<i class="<?= $parent['menu_icon'] ?>"></i>

<?= $parent['menu_name'] ?>

</strong>

</td>

<td>

<?= $parent['menu_link'] ?>

</td>

<td>

<?= $parent['menu_icon'] ?>

</td>

<td>

-

</td>

<td>

<?= $parent['urutan'] ?>

</td>

<td>

<?= $parent['is_active'] ?>

</td>

<td>

<a href="<?= base_url(
'menu/edit/' .
$parent['id']
) ?>"
class="btn-edit">

Edit

</a>

<a href="<?= base_url(
'menu/delete/' .
$parent['id']
) ?>"

onclick="return confirm(
'Yakin hapus menu?'
)"

class="btn-delete">

Hapus

</a>

</td>

</tr>

<!-- =====================================
SUBMENU
===================================== -->

<?php

$children =
array_filter(

    $menuData,

    function($child)
    use ($parent){

        return
        $child['parent_id']
        ==
        $parent['id'];

    }

);

?>

<?php if(!empty($children)): ?>

<?php foreach($children as $child): ?>

<tr class="child-row">

<td>

</td>

<td style="padding-left:40px;">

<i class="<?= $child['menu_icon'] ?>"></i>

└──

<?= $child['menu_name'] ?>

</td>

<td>

<?= $child['menu_link'] ?>

</td>

<td>

<?= $child['menu_icon'] ?>

</td>

<td>

<?= $parent['menu_name'] ?>

</td>

<td>

<?= $child['urutan'] ?>

</td>

<td>

<?= $child['is_active'] ?>

</td>

<td>

<a href="<?= base_url(
'menu/edit/' .
$child['id']
) ?>"
class="btn-edit">

Edit

</a>

<a href="<?= base_url(
'menu/delete/' .
$child['id']
) ?>"

onclick="return confirm(
'Yakin hapus menu?'
)"

class="btn-delete">

Hapus

</a>

</td>

</tr>

<?php endforeach; ?>

<?php endif; ?>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="8"
style="text-align:center">

Belum ada menu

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