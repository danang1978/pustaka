<?php

class RoleController extends Controller {

    private $db;

    public function __construct()
    {

        if(!isset($_SESSION['login']))
        {

            header('Location: ' .
            base_url(
            'index.php?url=auth/login'
            ));

            exit;

        }

        $database = new Database();

        $this->db =
        $database->connect();

    }

    /* =========================
       LIST ROLE
    ========================= */

    public function index()
    {

        $query =
        $this->db->query(

            "SELECT *
            FROM roles
            ORDER BY id ASC"

        );

        $roles =
        $query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/roles/index.php';

    }

    /* =========================
       ACCESS MENU
    ========================= */

    public function access($id)
    {

        /* =========================
           ROLE
        ========================= */

        $roleQuery =
        $this->db->prepare(

            "SELECT *
            FROM roles
            WHERE id=?"

        );

        $roleQuery->execute([$id]);

        $role =
        $roleQuery->fetch(PDO::FETCH_ASSOC);

        /* =========================
           SEMUA MENU
        ========================= */

        $menuQuery =
        $this->db->query(

            "SELECT *

            FROM menus

            WHERE is_active='yes'

            ORDER BY urutan ASC"

        );

        $menus =
        $menuQuery->fetchAll(PDO::FETCH_ASSOC);

        /* =========================
           MENU YANG DICENTANG
        ========================= */

        $accessQuery =
        $this->db->prepare(

            "SELECT menu_id

            FROM role_menu_access

            WHERE role_id=?"

        );

        $accessQuery->execute([$id]);

        $access =
        $accessQuery->fetchAll(PDO::FETCH_COLUMN);

        require_once __DIR__ .
        '/../views/dashboard/roles/access.php';

    }

    /* =========================
       UPDATE ACCESS
    ========================= */

    public function updateAccess($id)
    {

        verifyCsrf();

        $menus =
        $_POST['menus'] ?? [];

        /* =========================
           HAPUS ACCESS LAMA
        ========================= */

        $delete =
        $this->db->prepare(

            "DELETE
            FROM role_menu_access
            WHERE role_id=?"

        );

        $delete->execute([$id]);

        /* =========================
           INSERT ACCESS BARU
        ========================= */

        if(!empty($menus))
        {

            foreach($menus as $menu_id)
            {

                $insert =
                $this->db->prepare(

                    "INSERT INTO role_menu_access
                    (
                        role_id,
                        menu_id,
                        created_at
                    )

                    VALUES
                    (
                        ?, ?, NOW()
                    )"

                );

                $insert->execute([

                    $id,
                    $menu_id

                ]);

            }

        }

        activityLog(
            'Update Hak Akses Role'
        );

        header('Location: ' .
        base_url(
        'index.php?url=role'
        ));

        exit;

    }

}