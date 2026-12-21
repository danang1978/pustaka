<script>

document.addEventListener(

'DOMContentLoaded',

function(){

    try{

        /* =====================================
           SIDEBAR TOGGLE
        ====================================== */

        const toggleSidebar =
        document.getElementById(
        'toggleSidebar'
        );

        const sidebar =
        document.getElementById(
        'sidebar'
        );

        if(toggleSidebar && sidebar)
        {

            toggleSidebar.addEventListener(

            'click',

            function(){

                sidebar.classList.toggle(
                'sidebar-hide'
                );

            });

        }

        /* =====================================
           PROFILE DROPDOWN
        ====================================== */

        const profileToggle =
        document.getElementById(
        'profileToggle'
        );

        const dropdownMenu =
        document.getElementById(
        'dropdownMenu'
        );

        if(profileToggle && dropdownMenu)
        {

            profileToggle.addEventListener(

            'click',

            function(e){

                e.stopPropagation();

                dropdownMenu.classList.toggle(
                'show'
                );

            });

            document.addEventListener(

            'click',

            function(){

                dropdownMenu.classList.remove(
                'show'
                );

            });

        }

        /* =====================================
           SUBMENU
        ====================================== */

        const parents =

        document.querySelectorAll(
        '.sidebar-menu > li'
        );

        parents.forEach(function(item){

            const parentLink =
            item.querySelector(':scope > a');

            const submenu =
            item.querySelector('.submenu');

            if(submenu && parentLink)
            {

                const activeChild =

                submenu.querySelector(
                '.active-menu'
                );

                if(activeChild)
                {

                    submenu.style.display =
                    'block';

                    item.classList.add(
                    'submenu-open'
                    );

                }
                else
                {

                    submenu.style.display =
                    'none';

                }

                parentLink.addEventListener(

                'click',

                function(e){

                    e.preventDefault();

                    const opened =

                    submenu.style.display
                    === 'block';

                    document
                    .querySelectorAll(
                    '.submenu'
                    )

                    .forEach(function(sub){

                        sub.style.display =
                        'none';

                    });

                    document
                    .querySelectorAll(
                    '.submenu-open'
                    )

                    .forEach(function(el){

                        el.classList.remove(
                        'submenu-open'
                        );

                    });

                    if(!opened)
                    {

                        submenu.style.display =
                        'block';

                        item.classList.add(
                        'submenu-open'
                        );

                    }

                });

            }

        });

        /* =====================================
           ICON PICKER
        ====================================== */

        const iconItems =
        document.querySelectorAll(
        '.icon-item'
        );

        const menuIcon =
        document.getElementById(
        'menuIcon'
        );

        const previewIcon =
        document.getElementById(
        'previewIcon'
        );

        const previewText =
        document.getElementById(
        'previewText'
        );

        if(
            iconItems.length > 0
            &&
            menuIcon
            &&
            previewIcon
            &&
            previewText
        )
        {

            iconItems.forEach(function(item){

                item.addEventListener(

                'click',

                function(){

                    iconItems.forEach(function(el){

                        el.classList.remove(
                        'active-icon'
                        );

                    });

                    this.classList.add(
                    'active-icon'
                    );

                    const icon =
                    this.dataset.icon;

                    menuIcon.value =
                    icon;

                    previewIcon.className =
                    icon;

                    previewText.innerText =
                    icon;

                });

            });

        }

    }
    catch(error)
    {

        console.log(
        'Footer JS Error:',
        error
        );

    }

});

</script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<?php if(isset($_SESSION['success'])): ?>

<script>

Swal.fire({

    icon:'success',

    title:'Berhasil',

    text:'<?= $_SESSION['success'] ?>',

    confirmButtonColor:'#2563eb'

});

</script>

<?php unset($_SESSION['success']); ?>

<?php endif; ?>

<?php if(isset($_SESSION['error'])): ?>

<script>

Swal.fire({

    icon:'error',

    title:'Oops...',

    text:'<?= $_SESSION['error'] ?>',

    confirmButtonColor:'#dc2626'

});

</script>

<?php unset($_SESSION['error']); ?>

<?php endif; ?>

<script>

/* =====================================
   SIDEBAR MOBILE
===================================== */

document.addEventListener(
'DOMContentLoaded',
function(){

    const toggleSidebar =

    document.getElementById(
    'toggleSidebar'
    );

    const sidebar =

    document.getElementById(
    'sidebar'
    );

    const overlay =

    document.getElementById(
    'sidebarOverlay'
    );

    if(toggleSidebar)
    {

        toggleSidebar.addEventListener(
        'click',
        function(e){

            e.preventDefault();

            /* OPEN */

            if(
                !sidebar.classList.contains(
                'show-sidebar'
                )
            )
            {

                sidebar.classList.add(
                'show-sidebar'
                );

                overlay.classList.add(
                'show'
                );

            }

            /* CLOSE */

            else
            {

                sidebar.classList.remove(
                'show-sidebar'
                );

                overlay.classList.remove(
                'show'
                );

            }

        });

    }

    /* CLOSE CLICK OVERLAY */

    if(overlay)
    {

        overlay.addEventListener(
        'click',
        function(){

            sidebar.classList.remove(
            'show-sidebar'
            );

            overlay.classList.remove(
            'show'
            );

        });

    }

});

</script>