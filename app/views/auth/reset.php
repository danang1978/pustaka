<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password — Pustaka PMI JATENG</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo/favicon.png') ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/frontend.modern.css') ?>">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<div class="auth-wrapper">

    <div class="auth-card">

        <div class="auth-form-brand">
            <img src="<?= base_url('assets/img/logo/logo.png') ?>" alt="Logo PMI Jawa Tengah">
            <div>
                <strong>PUSTAKA <span>PMI JATENG</span></strong>
                <small>Palang Merah Indonesia Provinsi Jawa Tengah</small>
            </div>
        </div>

        <h1>Reset Password</h1>
        <p>Masukkan kode OTP yang dikirim ke email Anda dan buat password baru.</p>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert-danger" role="alert"><?= $_SESSION['error']; ?></div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert-success" role="status"><?= $_SESSION['success']; ?></div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <form method="POST" action="<?= base_url('auth/updatePassword') ?>">
            <div class="auth-form-group">
                <input
                    type="text"
                    name="otp"
                    inputmode="numeric"
                    autocomplete="one-time-code"
                    placeholder="Masukkan Kode OTP"
                    required
                >
            </div>

            <div class="auth-form-group">
                <input
                    type="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Password Baru"
                    required
                >
            </div>

            <button type="submit" class="btn-auth">
                Simpan Password Baru
            </button>
        </form>

        <div class="auth-link">
            <a href="<?= base_url('auth/login') ?>">
                <i class="fas fa-arrow-left" aria-hidden="true"></i>
                Kembali ke Login
            </a>
        </div>

    </div>

</div>

</body>
</html>
