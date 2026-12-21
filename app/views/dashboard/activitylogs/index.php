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

            <!-- HEADER -->

            <div class="page-header">

                <div>

                    <h2>
                        Activity Logs
                    </h2>

                    <p>
                        Aktivitas pengguna sistem
                    </p>

                </div>

            </div>

            <!-- TABLE -->

            <div class="table-card">

                <table>

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>User</th>

                            <th>Aktivitas</th>

                            <th>IP Address</th>

                            <th>User Agent</th>

                            <th>Waktu</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if(!empty($logs)): ?>

                        <?php $no = $offset + 1; ?>

                        <?php foreach($logs as $log): ?>

                        <tr>

                            <td>

                                <?= $no++ ?>

                            </td>

                            <td>

                                <?= $log['fullname'] ?>

                            </td>

                            <td>

                                <?= $log['activity'] ?>

                            </td>

                            <td>

                                <?= $log['ip_address'] ?>

                            </td>

                            <td style="max-width:300px">

                                <?= $log['user_agent'] ?>

                            </td>

                            <td>

                                <?= date(
                                'd M Y H:i',
                                strtotime(
                                $log['created_at']
                                )
                                ) ?>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                        <?php else: ?>

                        <tr>

                            <td colspan="6"
                            style="text-align:center">

                                Belum ada aktivitas

                            </td>

                        </tr>

                        <?php endif; ?>

                    </tbody>

                </table>
                <!-- PAGINATION -->

<div class="pagination">

<?php if($page > 1): ?>

<a href="?page=<?= $page - 1 ?>">

    Prev

</a>

<?php endif; ?>

<?php for($i=1; $i <= $totalPages; $i++): ?>

<a href="?page=<?= $i ?>"

class="<?= $i == $page
? 'active-page'
: '' ?>">

    <?= $i ?>

</a>

<?php endfor; ?>

<?php if($page < $totalPages): ?>

<a href="?page=<?= $page + 1 ?>">

    Next

</a>

<?php endif; ?>

</div>

            </div>

        </main>

    </div>

</div>

<?php include '../app/views/layouts/admin_footer.php'; ?>

</body>
</html>