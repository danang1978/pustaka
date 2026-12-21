<?php

$menus = getSidebarMenu();

$currentUrl =
trim(
$_GET['url'] ?? 'dashboard',
'/'
);

/* =====================================
PARENT MENU
===================================== */

$parentMenus =
array_filter(

    $menus,

    function($menu){

        return
        $menu['parent_id'] == 0;

    }

);

?>

<div
class="sidebar-overlay"
id="sidebarOverlay">
</div>

<aside class="sidebar-admin"
id="sidebar">

    <!-- =====================================
         LOGO
    ====================================== -->

    <div class="sidebar-logo">

        <div class="sidebar-logo-image">

            <img

            src="<?= base_url(
            'assets/img/logo/logo.png'
            ) ?>"

            alt="Logo">

        </div>

        <div class="sidebar-text">

            <h3>
                PUSTAKA SYSTEM
            </h3>

            <p>
                PMI Jawa Tengah
            </p>

        </div>

    </div>

    <!-- =====================================
         MENU
    ====================================== -->

    <ul class="sidebar-menu">

        <?php foreach($parentMenus as $parent): ?>

        <?php

        /* =====================================
           SUBMENU
        ====================================== */

        $children =
        array_filter(

            $menus,

            function($child)
            use ($parent){

                return
                $child['parent_id']
                ==
                $parent['id'];

            }

        );

        /* =====================================
           ACTIVE PARENT
        ====================================== */

        $activeParent = false;

        if(!empty($children))
        {

            foreach($children as $child)
            {

                $childUrl =
                trim(
                $child['menu_link'],
                '/'
                );

                if(
                    $currentUrl ===
                    $childUrl
                )
                {

                    $activeParent = true;

                }

            }

        }
        else
        {

            $parentUrl =
            trim(
            $parent['menu_link'],
            '/'
            );

            if(
                $currentUrl ===
                $parentUrl
            )
            {

                $activeParent = true;

            }

        }

        ?>

        <!-- =====================================
             MENU ITEM
        ====================================== -->

        <li class="menu-item
        <?= $activeParent
        ? 'submenu-open'
        : '' ?>">

            <!-- =====================================
                 MENU WITH SUBMENU
            ====================================== -->

            <?php if(!empty($children)): ?>

            <a href="#"

            class="menu-parent
            <?= $activeParent
            ? 'active-menu'
            : '' ?>">

                <div class="menu-left">

                    <i class="<?= $parent['menu_icon'] ?>"></i>

                    <span>

                        <?= $parent['menu_name'] ?>

                    </span>

                </div>

                <i class="fas fa-chevron-down menu-arrow"></i>

            </a>

            <!-- =====================================
                 SUBMENU
            ====================================== -->

            <ul class="submenu">

                <?php foreach($children as $child): ?>

                <?php

                $childUrl =
                trim(
                $child['menu_link'],
                '/'
                );

                $activeChild =

                ($currentUrl ===
                $childUrl)

                ? 'active-menu'
                : '';

                ?>

                <li>

                    <a href="<?= base_url(
                    $childUrl
                    ) ?>"

                    class="<?= $activeChild ?>">

                        <div class="menu-left">

                            <i class="<?= $child['menu_icon'] ?>"></i>

                            <span>

                                <?= $child['menu_name'] ?>

                            </span>

                        </div>

                    </a>

                </li>

                <?php endforeach; ?>

            </ul>

            <?php else: ?>

            <!-- =====================================
                 NORMAL MENU
            ====================================== -->

            <a href="<?= base_url(
            trim(
            $parent['menu_link'],
            '/'
            )
            ) ?>"

            class="<?= $activeParent
            ? 'active-menu'
            : '' ?>">

                <div class="menu-left">

                    <i class="<?= $parent['menu_icon'] ?>"></i>

                    <span>

                        <?= $parent['menu_name'] ?>

                    </span>

                </div>

            </a>

            <?php endif; ?>

        </li>

        <?php endforeach; ?>

    </ul>

</aside>