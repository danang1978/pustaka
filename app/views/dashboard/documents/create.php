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
                        Tambah Produk Hukum
                    </h2>

                    <p>
                        Tambahkan dokumen hukum Pustaka
                    </p>

                </div>

                <a href="<?= base_url('documents') ?>"
                class="btn-back">

                    <i class="fas fa-arrow-left"></i>

                    Kembali

                </a>

            </div>

            <!-- FORM -->

            <div class="form-card">

                <form method="POST"
                id="uploadForm"

                action="<?= base_url(
                'documents/store'
                ) ?>"

                enctype="multipart/form-data">

                    <!-- CSRF -->

                    <input type="hidden"
                    name="csrf_token"
                    value="<?= csrfToken() ?>">

                    <!-- CATEGORY -->

                    <div class="form-group">

                        <label>
                            Kategori
                        </label>

                        <select name="category_id"
                        class="form-control"
                        required>

                            <option value="">
                                -- Pilih Kategori --
                            </option>

                            <?php foreach($categories as $cat): ?>

                            <option value="<?= $cat['id'] ?>">

                                <?= $cat['category_name'] ?>

                            </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <!-- TITLE -->

                    <div class="form-group">

                        <label>
                            Judul Produk Hukum
                        </label>

                        <input type="text"
                        name="title"
                        class="form-control"
                        placeholder="Masukan judul dokumen"
                        required>

                    </div>

                    <!-- NUMBER -->

                    <div class="form-group">

                        <label>
                            Nomor Dokumen
                        </label>

                        <input type="text"
                        name="document_number"
                        class="form-control"
                        placeholder="Contoh: 01 Tahun 2026">

                    </div>

                    <!-- YEAR -->

                    <div class="form-group">

                        <label>
                            Tahun Publish
                        </label>

                        <input type="text"
                        name="publish_year"
                        class="form-control"
                        placeholder="2026">

                    </div>

                    <!-- TYPE -->

                    <div class="form-group">

                        <label>
                            Jenis Dokumen
                        </label>

                        <input type="text"
                        name="document_type"
                        class="form-control"
                        placeholder="Peraturan / Keputusan">

                    </div>

                    <!-- PUBLISHER -->

                    <div class="form-group">

                        <label>
                            Penerbit
                        </label>

                        <input type="text"
                        name="publisher"
                        class="form-control"
                        placeholder="Nama Instansi">

                    </div>

                    <!-- DESCRIPTION -->

                    <div class="form-group">

                        <label>
                            Deskripsi
                        </label>

                        <textarea name="description"
                        class="form-control"
                        rows="6"
                        placeholder="Deskripsi dokumen hukum"></textarea>

                    </div>

                    <!-- FILE -->

                    <div class="form-group">

                        <label>
                            Upload File PDF
                        </label>

                        <input type="file"

name="file_document"

id="file_document"

accept=".pdf"

class="form-upload"

required>

<small
id="fileInfo"

style="
display:block;
margin-top:8px;
color:#64748b;
">

Format file harus PDF
(Maksimal 20MB)

</small>

                    </div>

                    <!-- STATUS -->

                    <div class="form-group">

                        <label>
                            Status Publish
                        </label>

                        <select name="status"
                        class="form-control">

                            <option value="publish">
                                Publish
                            </option>

                            <option value="draft">
                                Draft
                            </option>

                        </select>

                    </div>


                    <div class="form-group">

<label>
Akses Dokumen
</label>

<select
name="access_type"
class="form-control">

<option value="public">
Publik
</option>

<option value="internal">
Internal
</option>

</select>

</div>

                    <!-- BUTTON -->

                    <div class="form-action">

                        <button type="reset"
                        class="btn-reset">

                            Reset

                        </button>

                        <button type="submit"
                        class="btn-save">

                            <i class="fas fa-save"></i>

                            Simpan Dokumen

                        </button>

                    </div>

                </form>

            </div>

        </main>

    </div>

</div>

<script>

document.getElementById(
'uploadForm'
).addEventListener(
'submit',
function(){

    Swal.fire({

        title:'Mengupload Dokumen...',

        text:'Mohon tunggu',

        allowOutsideClick:false,

        allowEscapeKey:false,

        didOpen: () => {

            Swal.showLoading();

        }

    });

});

</script>
<script>

/* =========================
   VALIDASI FILE PDF
========================= */

const fileInput =
document.getElementById(
'file_document'
);

const fileInfo =
document.getElementById(
'fileInfo'
);

fileInput.addEventListener(
'change',
function(){

    const file =
    this.files[0];

    if(!file)
    {

        return;

    }

    /* =========================
       VALIDASI EXTENSION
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

            text:'File harus format PDF',

            confirmButtonColor:'#dc2626'

        });

        this.value = '';

        fileInfo.innerHTML =

        'Format file harus PDF';

        return;

    }

    /* =========================
       VALIDASI SIZE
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

        fileInfo.innerHTML =

        'Ukuran file terlalu besar';

        return;

    }

    /* =========================
       FILE INFO
    ========================= */

    const sizeMB =

    (file.size / 1024 / 1024)
    .toFixed(2);

    fileInfo.innerHTML =

    '<b>' +

    file.name +

    '</b> (' +

    sizeMB +

    ' MB)';

});

</script>
<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>