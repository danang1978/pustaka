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

<div class="form-card">

<h2>
Edit Menu
</h2>

<form method="POST"

action="<?= base_url(
'menu/update/' .
$menu['id']
) ?>">

<input type="hidden"

name="csrf_token"

value="<?= csrfToken() ?>">

<div class="form-group">

<label>
Nama Menu
</label>

<input type="text"

name="menu_name"

class="form-control"

value="<?= $menu['menu_name'] ?>">

</div>

<div class="form-group">

<label>
Menu Link
</label>

<input type="text"

name="menu_link"

class="form-control"

value="<?= $menu['menu_link'] ?>">

</div>

<div class="form-group">

<label>
Pilih Icon
</label>

<input type="hidden"

name="menu_icon"

id="menuIcon"

value="<?= $menu['menu_icon'] ?>">

<?php

$icons = [

'fa-solid fa-house',
'fa-solid fa-users',
'fa-solid fa-user-lock',
'fa-solid fa-gear',
'fa-solid fa-bars',
'fa-solid fa-folder-open',
'fa-solid fa-scale-balanced',
'fa-solid fa-book',
'fa-solid fa-chart-line',
'fa-solid fa-database',
'fa-solid fa-envelope',
'fa-solid fa-image',
'fa-solid fa-file-pdf',
'fa-solid fa-list-check',
'fa-solid fa-circle-info',
'fa-solid fa-folder',
'fa-solid fa-server',
'fa-solid fa-lock',
'fa-solid fa-desktop',
'fa-solid fa-globe'

];

?>

<div class="icon-grid">

<?php foreach($icons as $icon): ?>

<div class="icon-item

<?= ($menu['menu_icon']
== $icon)

? 'active-icon'
: '' ?>"

data-icon="<?= $icon ?>">

<i class="<?= $icon ?>"></i>

</div>

<?php endforeach; ?>

</div>

<!-- PREVIEW -->

<div class="selected-icon-preview">

<i id="previewIcon"

class="<?= $menu['menu_icon'] ?>"></i>

<span id="previewText">

<?= $menu['menu_icon'] ?>

</span>

</div>

</div>

<div class="form-group">

<label>
Parent Menu
</label>

<select name="parent_id"
class="form-control">

<option value="0">
Parent Menu
</option>

<?php foreach($parentMenus as $parent): ?>

<option value="<?= $parent['id'] ?>"

<?= ($parent['id'] ==
$menu['parent_id'])

? 'selected'
: '' ?>>

<?= $parent['menu_name'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div class="form-group">

<label>
Urutan
</label>

<input type="number"

name="urutan"

class="form-control"

value="<?= $menu['urutan'] ?>">

</div>

<div class="form-group">

<label>
Status
</label>

<select name="is_active"
class="form-control">

<option value="yes"

<?= ($menu['is_active']
== 'yes')

? 'selected'
: '' ?>>

Active

</option>

<option value="no"

<?= ($menu['is_active']
== 'no')

? 'selected'
: '' ?>>

Non Active

</option>

</select>

</div>

<button type="submit"
class="btn-save">

Update Menu

</button>

</form>

</div>

</main>

</div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>