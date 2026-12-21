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
Edit Kategori Hukum
</h2>

<form method="POST"

action="<?= base_url(
'category/update/' .
$category['id']
) ?>">

<input type="hidden"

name="csrf_token"

value="<?= csrfToken() ?>">

<div class="form-group">

<label>
Nama Kategori
</label>

<input type="text"

name="category_name"

class="form-control"

value="<?= $category['category_name'] ?>"

required>

</div>

<div class="form-group">

<label>
Deskripsi
</label>

<textarea name="description"

class="form-control"

rows="5"><?= $category['description'] ?></textarea>

</div>

<button type="submit"
class="btn-save">

Update Kategori

</button>

</form>

</div>

</main>

</div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>