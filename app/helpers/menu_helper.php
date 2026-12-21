<?php

function getSidebarMenu()
{
    if(!isset($_SESSION['role_id']))
    {
        return [];
    }

    $menuModel = new Menu();

    return $menuModel->getMenuByRole(
        $_SESSION['role_id']
    );
}