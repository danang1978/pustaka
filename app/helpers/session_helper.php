<?php

function checkSessionTimeout()
{

    $timeout = 1800;

    if(
        isset($_SESSION['last_activity'])
        &&
        (
            time() -
            $_SESSION['last_activity']
        ) > $timeout
    )
    {

        session_unset();

        session_destroy();

        header(
        'Location: ' .
        base_url('auth/login')
        );

        exit;

    }

    $_SESSION['last_activity'] =
    time();

}