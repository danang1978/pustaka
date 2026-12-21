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

            <div class="form-card">

                <div class="page-header">

                    <div>

                        <h2>
                            Profile Saya
                        </h2>

                        <p>
                            Kelola akun dan keamanan profile
                        </p>

                    </div>

                </div>

                <!-- ALERT -->

                <?php if(isset($_SESSION['success'])): ?>

                    <div class="alert-success">

                        <?= $_SESSION['success'] ?>

                    </div>

                    <?php unset($_SESSION['success']); ?>

                <?php endif; ?>

                <?php if(isset($_SESSION['error'])): ?>

                    <div class="alert-danger">

                        <?= $_SESSION['error'] ?>

                    </div>

                    <?php unset($_SESSION['error']); ?>

                <?php endif; ?>

                <!-- PROFILE FORM -->

                <form method="POST"

                action="<?= base_url(
                'profile/update'
                ) ?>"

                enctype="multipart/form-data">

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- FOTO -->

                   <!-- FOTO -->

<div class="profile-photo-wrapper">

    <img

    src="<?= !empty($user['photo'])

    ? base_url(
    'uploads/users/' .
    $user['photo']
    )

    : base_url(
    'assets/img/default.jpg'
    )

    ?>"

    alt="Profile"

    style="
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #e2e8f0;
    display:block;
    margin:auto;
    "

    onerror="
    this.src='<?= base_url(
    'assets/img/default.jpg'
    ) ?>'
    ">

</div>

                    <!-- FULLNAME -->

                    <div class="form-group">

                        <label>
                            Nama Lengkap
                        </label>

                        <input type="text"

                        name="fullname"

                        class="form-control"

                        value="<?= htmlspecialchars(
                        $user['fullname']
                        ) ?>"

                        required>

                    </div>

                    <!-- USERNAME -->

                    <div class="form-group">

                        <label>
                            Username
                        </label>

                        <input type="text"

                        class="form-control"

                        value="<?= htmlspecialchars(
                        $user['username']
                        ) ?>"

                        readonly>

                    </div>

                    <!-- ROLE -->

                    <div class="form-group">

                        <label>
                            Role
                        </label>

                        <input type="text"

                        class="form-control"

                        value="<?= htmlspecialchars(
                        $user['role_name']
                        ?? $_SESSION['role_name']
                        ) ?>"

                        readonly>

                    </div>

                    <!-- FOTO -->

                    <div class="form-group">

                        <label>
                            Ganti Foto Profile
                        </label>

                        <input type="file"

                        name="photo"

                        class="form-control"

                        accept=".jpg,.jpeg,.png,.webp">

                    </div>

                    <!-- BUTTON -->

                    <button type="submit"
                    class="btn-save">

                        <i class="fas fa-save"></i>

                        Simpan Profile

                    </button>

                </form>
<br>
                <!-- SEPARATOR -->

                <hr class="profile-separator">

                <!-- PASSWORD -->

                <div class="page-header">

                    <div>

                        <h2>
                            Ganti Password
                        </h2>

                        <p>
                            Gunakan password yang kuat dan aman
                        </p>

                    </div>

                </div>

                <form method="POST"

                action="<?= base_url(
                'profile/changePassword'
                ) ?>">

                    <input type="hidden"

                    name="csrf_token"

                    value="<?= csrfToken() ?>">

                    <!-- OLD PASSWORD -->

                    <div class="form-group">

                        <label>
                            Password Lama
                        </label>

                        <input type="password"

                        name="old_password"

                        class="form-control"

                        required>

                    </div>

                    <!-- NEW PASSWORD -->

                    <div class="form-group">

                        <label>
                            Password Baru
                        </label>

                        <input type="password"

                        name="new_password"

                        class="form-control"

                        required>

                    </div>

                    <!-- BUTTON -->

                    <button type="submit"
                    class="btn-edit">

                        <i class="fas fa-key"></i>

                        Ganti Password

                    </button>

                </form>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>