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
Tambah Menu
</h2>

<form method="POST"

action="<?= base_url(
'menu/store'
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

required>

</div>

<div class="form-group">

<label>
Menu Link
</label>

<input type="text"

name="menu_link"

class="form-control">

</div>

<div class="form-group">

<label>
Pilih Icon
</label>

<input type="hidden"

name="menu_icon"

id="menuIcon"

value="fas fa-home">

<div class="icon-grid">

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
    'fa-solid fa-user',
    'fa-solid fa-lock',
    'fa-solid fa-folder',
    'fa-solid fa-server',
    'fa-solid fa-desktop',
    'fa-solid fa-globe'

];

    ?>

    <?php foreach($icons as $icon): ?>

    <div class="icon-item
    <?= ($icon ==
    'fas fa-home')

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
    class="fas fa-home"></i>

    <span id="previewText">

        fas fa-home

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

<option value="<?= $parent['id'] ?>">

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

value="0">

</div>

<div class="form-group">

<label>
Status
</label>

<select name="is_active"
class="form-control">

<option value="yes">
Active
</option>

<option value="no">
Non Active
</option>

</select>

</div>

<button type="submit"
class="btn-save">

Simpan Menu

</button>

</form>

</div>

</main>

</div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>