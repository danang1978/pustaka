<!-- =========================================
DETAIL USER
app/views/dashboard/users/detail.php
========================================= -->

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

            <div class="detail-card">

                <div class="page-header">

                    <div>

                        <h2>
                            Detail User
                        </h2>

                        <p>
                            Informasi lengkap user
                        </p>

                    </div>

                </div>

                <div class="detail-profile">

                    <?php if(
    !empty($user['photo'])
): ?>

<img src="<?= base_url(
'uploads/users/' .
$user['photo']
) ?>"

class="detail-photo">

<?php else: ?>

<img src="<?= base_url(
'assets/img/default-user.png'
) ?>"

class="detail-photo">

<?php endif; ?>

                    <div class="detail-info">

                        <h3>
                            <?= $user['fullname'] ?>
                        </h3>

                        <p>
                            @<?= $user['username'] ?>
                        </p>

                    </div>

                </div>

                <table class="detail-table">

                    <tr>

                        <th>Email</th>

                        <td>
                            <?= $user['email'] ?>
                        </td>

                    </tr>

                    <tr>

                        <th>Status</th>

                        <td>
                            <?= $user['status'] ?>
                        </td>

                    </tr>

                    <tr>

                        <th>Role ID</th>

                        <td>
                            <?= $user['role_name'] ?>
                        </td>

                    </tr>

                    <tr>

                        <th>Created</th>

                        <td>
                            <?= $user['created_at'] ?>
                        </td>

                    </tr>

                </table>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>