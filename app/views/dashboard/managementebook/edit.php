<!DOCTYPE html>
<html lang="id">

<head>

<meta charset="UTF-8">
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
Edit Ebook
</h2>

<p>
Update data ebook
</p>

</div>

</div>

<div class="form-card">

<form method="POST"

enctype="multipart/form-data"

action="<?= base_url(
'managementebook/update/' .
$ebook['id']
) ?>"

class="ebook-form">

<input type="hidden"

name="csrf_token"

value="<?= csrfToken() ?>">

<!-- TITLE -->

<div class="form-group">

<label>
Judul Buku
</label>

<input type="text"

name="title"

value="<?= $ebook['title'] ?>"

required>

</div>

<!-- AUTHOR -->

<div class="form-group">

<label>
Penulis
</label>

<input type="text"

name="author"

value="<?= $ebook['author'] ?>">

</div>

<!-- CATEGORY -->

<div class="form-group">

<label>
Kategori
</label>

<select name="category_id">

<?php foreach($categories as $cat): ?>

<option

value="<?= $cat['id'] ?>"

<?=

$ebook['category_id']
==
$cat['id']

?

'selected'

:

''

?>>

<?= $cat['category_name'] ?>

</option>

<?php endforeach; ?>

</select>

</div>

<!-- DESCRIPTION -->

<div class="form-group">

<label>
Deskripsi
</label>

<textarea

name="description"

rows="6"><?= $ebook['description'] ?></textarea>

</div>

<!-- COVER -->

<div class="form-group">

<label>
Cover
</label>

<img

src="<?= base_url(
'uploads/ebook_cover/' .
$ebook['cover_image']
) ?>"

class="preview-cover"

onerror="
this.src='<?= base_url(
'assets/img/no-cover.png'
) ?>'
">

<input type="file"

name="cover_image">

</div>

<!-- PDF -->

<div class="form-group">

<label>
PDF
</label>

<input type="file"

name="file_pdf">

</div>

<!-- STATUS -->

<div class="form-group">

<label>
Status
</label>

<select name="status">

<option

value="publish"

<?=

$ebook['status']
==
'publish'

?

'selected'

:

''

?>>

Publish

</option>

<option

value="draft"

<?=

$ebook['status']
==
'draft'

?

'selected'

:

''

?>>

Draft

</option>

</select>

</div>

<button type="submit"
class="btn-save">

Update Ebook

</button>

</form>

</div>

</main>

</div>

</div>

</body>
</html>