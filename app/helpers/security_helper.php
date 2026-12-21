<?php

function csrfToken()
{
    if(empty($_SESSION['csrf_token']))
    {
        $_SESSION['csrf_token'] =
        bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function verifyCsrf()
{
    if(
        !isset($_POST['csrf_token']) ||
        $_POST['csrf_token'] !== $_SESSION['csrf_token']
    )
    {
        die('CSRF TOKEN INVALID');
    }
}