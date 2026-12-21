<?php

function isLoggedIn()
{
    if(!isset($_SESSION['login'])) {

        header("Location: ../auth/login");
        exit;
    }
}

function checkRole($roles = [])
{
    if(!in_array($_SESSION['role_id'], $roles))
    {
        die("Akses ditolak");
    }
}