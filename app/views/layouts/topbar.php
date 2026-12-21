
<?php

$database =
new Database();

$db =
$database->connect();

$userRole =
trim(
strtolower(
$_SESSION['role_name'] ?? 'user'
)
);

$notifQuery =
$db->prepare(

    "SELECT *

    FROM notifications

    WHERE
    LOWER(role_target) = :role

    AND is_read = 0

    ORDER BY id DESC

    LIMIT 10"

);

$notifQuery->execute([

    ':role' => $userRole

]);

$notifications =
$notifQuery->fetchAll(
PDO::FETCH_ASSOC
);

$totalNotif =
count($notifications);

?>


<header class="topbar-admin">

    <div class="topbar-left">

        <button id="toggleSidebar"
        class="toggle-sidebar">

            <i class="fas fa-bars"></i>

        </button>

        <div>

            <h3>
                Dashboard
            </h3>

            <p>
                Management System
            </p>

        </div>

    </div>

    <div class="topbar-right">

        <a href="<?= base_url() ?>" target="_blank" rel="noopener noreferrer" class="topbar-public-link" title="Buka Portal Publik">
            <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
            <span>Lihat Portal</span>
        </a>

        <!-- NOTIFICATION -->

        <div class="notif-wrapper">

            <div class="notif-box"
            id="notifToggle">

                <i class="fas fa-bell"></i>

                <?php if(!empty($totalNotif)): ?>

                    <span>
                        <?= $totalNotif ?>
                    </span>

                <?php endif; ?>

            </div>

            <!-- NOTIF MENU -->

            <div class="notif-dropdown"
            id="notifMenu">

                <?php if(!empty($notifications)): ?>

                    <?php foreach($notifications as $notif): ?>

                        <a href="<?= base_url(
                        $notif['link']
                        ) ?>?notif=<?= $notif['id'] ?>">

                            <?php if($notif['type'] == 'user'): ?>

                                <i class="fas fa-user-plus"></i>

                            <?php elseif($notif['type'] == 'ebook'): ?>

                                <i class="fas fa-book"></i>

                            <?php else: ?>

                                <i class="fas fa-bell"></i>

                            <?php endif; ?>

                            <div>

                                <strong>

                                    <?= htmlspecialchars(
                                    $notif['title']
                                    ) ?>

                                </strong>

                                <br>

                                <small>

                                    <?= htmlspecialchars(
                                    $notif['message']
                                    ) ?>

                                </small>

                            </div>

                        </a>

                    <?php endforeach; ?>

                <?php else: ?>

                    <a href="#">

                        <i class="fas fa-info-circle"></i>

                        <span>
                            Tidak ada notifikasi
                        </span>

                    </a>

                <?php endif; ?>

            </div>

        </div>

        <!-- PROFILE -->

        <div class="profile-dropdown">

            <div class="profile-box"
            id="profileToggle">

               <img

src="<?= !empty($_SESSION['photo'])

? base_url(
'uploads/users/' .
$_SESSION['photo']
)

: base_url(
'assets/img/default.jpg'
)

?>"

alt="Profile"

onerror="
this.src='<?= base_url(
'assets/img/default.jpg'
) ?>'
">

                <div class="profile-info">

                   <h4>
                        <?= htmlspecialchars(
                        $_SESSION['fullname']
                        ?? 'Administrator'
                        ) ?>
                    </h4>

                    <p>
                        <?= htmlspecialchars(
                        $_SESSION['role_name']
                        ?? 'Administrator'
                        ) ?>
                    </p>

                </div>

                <i class="fas fa-chevron-down arrow-down"></i>

            </div>

            <!-- PROFILE MENU -->

            <div class="dropdown-menu"
            id="dropdownMenu">

                <a href="<?= base_url('profile') ?>">

    <i class="fas fa-user"></i>

    <span>Profile</span>

</a>

                

                <a href="<?= base_url('auth/logout') ?>"
                class="logout-link">

                    <i class="fas fa-sign-out-alt"></i>

                    <span>Logout</span>

                </a>

            </div>

        </div>

    </div>

</header>

<script>

/* =========================================
NOTIFICATION
========================================= */

const notifToggle =
document.getElementById(
'notifToggle'
);

const notifMenu =
document.getElementById(
'notifMenu'
);

notifToggle.addEventListener(
'click',
function(e){

    e.stopPropagation();

    notifMenu.classList.toggle(
    'show-notif'
    );

});

/* =========================================
CLOSE NOTIF
========================================= */

document.addEventListener(
'click',
function(){

    notifMenu.classList.remove(
    'show-notif'
    );

});

</script>