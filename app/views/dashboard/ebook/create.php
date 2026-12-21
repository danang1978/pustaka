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

            <!-- PAGE HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Tambah Ebook
                    </h2>

                    <p>
                        Upload ebook digital dan materi PDF
                    </p>

                </div>

            </div>

            <!-- FORM -->

            <div class="form-card">

                <form method="POST"

                enctype="multipart/form-data"

                action="<?= base_url(
                'ebook/store'
                ) ?>"

                class="ebook-form">

                    <!-- CSRF -->

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- GRID -->

                    <div class="ebook-form-grid">

                        <!-- JUDUL -->

                        <div class="form-group">

                            <label>
                                Judul Buku
                            </label>

                            <input type="text"

                            name="title"

                            placeholder="Masukkan judul buku"

                            required>

                        </div>

                        <!-- PENULIS -->

                        <div class="form-group">

                            <label>
                                Penulis
                            </label>

                            <input type="text"

                            name="author"

                            placeholder="Nama penulis">

                        </div>

                        <!-- KATEGORI -->

                        <div class="form-group">

                            <label>
                                Kategori
                            </label>

                            <select name="category_id">

                                <?php foreach(
                                $categories
                                as $cat
                                ): ?>

                                <option value="<?= $cat['id'] ?>">

                                    <?= $cat['category_name'] ?>

                                </option>

                                <?php endforeach; ?>

                            </select>

                        </div>

                        <!-- AKSES -->

                        <div class="form-group">

                            <label>
                                Akses
                            </label>

                            <select name="access_type">

                                <option value="public">

                                    Public

                                </option>

                                <option value="internal">

                                    Internal

                                </option>

                            </select>

                        </div>

                        <!-- STATUS -->

                        <div class="form-group">

                            <label>
                                Status
                            </label>

                            <select name="status">

                                <option value="publish">

                                    Publish

                                </option>

                                <option value="draft">

                                    Draft

                                </option>

                            </select>

                        </div>

                    </div>

                    <!-- DESKRIPSI -->

                    <div class="form-group">

                        <label>
                            Deskripsi
                        </label>

                        <textarea

                        name="description"

                        rows="5"

                        placeholder="Deskripsi ebook..."></textarea>

                    </div>

                    <!-- UPLOAD -->

                    <div class="ebook-upload-grid">

                        <!-- COVER -->

                        <div class="upload-box">

                            <label>
                                Cover Buku
                            </label>

                           <input type="file"

name="cover_image"

id="cover_image"

accept="image/*"

required>

<small
id="coverInfo"

style="
display:block;
margin-top:8px;
color:#64748b;
">

Format cover JPG / PNG / WEBP
(Maksimal 5MB)

</small>
                        </div>

                        <!-- PDF -->

                        <div class="upload-box">

                            <label>
                                File PDF
                            </label>

                           <input type="file"

name="file_pdf"

id="file_pdf"

accept=".pdf"

required>

<small
id="pdfInfo"

style="
display:block;
margin-top:8px;
color:#64748b;
">

Format file harus PDF
(Maksimal 20MB)

</small>

                        </div>

                    </div>

                    <!-- BUTTON -->

                    <div class="form-action">

                        <button type="submit"
                        class="btn-save">

                            <i class="fas fa-save"></i>

                            Simpan Ebook

                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>
<script>

/* =========================
   VALIDASI PDF
========================= */

const pdfInput =
document.getElementById(
'file_pdf'
);

const pdfInfo =
document.getElementById(
'pdfInfo'
);

pdfInput.addEventListener(
'change',
function(){

    const file =
    this.files[0];

    if(!file)
    {

        return;

    }

    /* =========================
       EXTENSION
    ========================= */

    const extension =

    file.name
    .split('.')
    .pop()
    .toLowerCase();

    if(extension !== 'pdf')
    {

        Swal.fire({

            icon:'error',

            title:'Format Salah',

            text:'File ebook harus PDF',

            confirmButtonColor:'#dc2626'

        });

        this.value = '';

        pdfInfo.innerHTML =

        'Format file harus PDF';

        return;

    }

    /* =========================
       SIZE 20MB
    ========================= */

    const maxSize =
    20 * 1024 * 1024;

    if(file.size > maxSize)
    {

        Swal.fire({

            icon:'warning',

            title:'File Terlalu Besar',

            text:'Ukuran PDF maksimal 20MB',

            confirmButtonColor:'#f59e0b'

        });

        this.value = '';

        pdfInfo.innerHTML =

        'Ukuran file terlalu besar';

        return;

    }

    /* =========================
       FILE INFO
    ========================= */

    const sizeMB =

    (file.size / 1024 / 1024)
    .toFixed(2);

    pdfInfo.innerHTML =

    '<b>' +

    file.name +

    '</b> (' +

    sizeMB +

    ' MB)';

});

/* =========================
   VALIDASI COVER
========================= */

const coverInput =
document.getElementById(
'cover_image'
);

const coverInfo =
document.getElementById(
'coverInfo'
);

coverInput.addEventListener(
'change',
function(){

    const file =
    this.files[0];

    if(!file)
    {

        return;

    }

    /* =========================
       SIZE 5MB
    ========================= */

    const maxSize =
    5 * 1024 * 1024;

    if(file.size > maxSize)
    {

        Swal.fire({

            icon:'warning',

            title:'Cover Terlalu Besar',

            text:'Ukuran cover maksimal 5MB',

            confirmButtonColor:'#f59e0b'

        });

        this.value = '';

        coverInfo.innerHTML =

        'Ukuran cover terlalu besar';

        return;

    }

    /* =========================
       FILE INFO
    ========================= */

    const sizeMB =

    (file.size / 1024 / 1024)
    .toFixed(2);

    coverInfo.innerHTML =

    '<b>' +

    file.name +

    '</b> (' +

    sizeMB +

    ' MB)';

});

</script>
</body>
<?php include '../app/views/layouts/admin_footer.php'; ?>
</html>