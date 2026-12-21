<?php

class MenuController extends Controller {

    private $db;

    public function __construct()
    {

        if(!isset($_SESSION['login']))
        {

            header('Location: ' .
            base_url('auth/login'));

            exit;

        }

        $database = new Database();

        $this->db =
        $database->connect();

    }

    /* =========================
       INDEX
    ========================= */

   public function index()
{

    $query =
    $this->db->query(

        "SELECT *

        FROM menus

        ORDER BY
        parent_id ASC,
        urutan ASC"

    );

    $menuData =
    $query->fetchAll(PDO::FETCH_ASSOC);

    require_once __DIR__ .
    '/../views/dashboard/menu/index.php';

}

    /* =========================
       CREATE
    ========================= */

    public function create()
    {

        $parentMenus =
        $this->db->query(

            "SELECT *

            FROM menus

            WHERE parent_id=0

            ORDER BY urutan ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/menu/create.php';

    }

    /* =========================
       STORE
    ========================= */

   public function store()
{

    verifyCsrf();

    /* =========================
       INSERT MENU
    ========================= */

    $query =
    $this->db->prepare(

        "INSERT INTO menus
        (
            menu_name,
            menu_link,
            menu_icon,
            parent_id,
            urutan,
            is_active,
            created_at
        )

        VALUES
        (
            ?, ?, ?, ?, ?, ?, NOW()
        )"

    );

    $query->execute([

        $_POST['menu_name'],

        $_POST['menu_link'],

        $_POST['menu_icon'],

        $_POST['parent_id'],

        $_POST['urutan'],

        $_POST['is_active']

    ]);

    /* =========================
       GET MENU ID
    ========================= */

    $menuId =
    $this->db->lastInsertId();

    /* =========================
       AUTO RBAC SUPER ADMIN
    ========================= */

    $access =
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

    /* =========================
       ROLE 1 = SUPER ADMIN
    ========================= */

    $access->execute([

        1,
        $menuId

    ]);

    /* =========================
       OPTIONAL:
       ROLE DARI FORM
    ========================= */

    if(!empty($_POST['roles']))
    {

        foreach($_POST['roles'] as $roleId)
        {

            /* SKIP SUPER ADMIN */

            if($roleId == 1)
            {

                continue;

            }

            $insertRole =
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

            $insertRole->execute([

                $roleId,
                $menuId

            ]);

        }

    }

    activityLog(
        'Tambah Menu'
    );

    header('Location: ' .
    base_url('menu'));

}

    /* =========================
       EDIT
    ========================= */

    public function edit($id)
    {

        $query =
        $this->db->prepare(

            "SELECT *
            FROM menus
            WHERE id=?"

        );

        $query->execute([$id]);

        $menu =
        $query->fetch(PDO::FETCH_ASSOC);

        $parentMenus =
        $this->db->query(

            "SELECT *

            FROM menus

            WHERE parent_id=0

            ORDER BY urutan ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/menu/edit.php';

    }

    /* =========================
       UPDATE
    ========================= */

    public function update($id)
    {

        verifyCsrf();

        $query =
        $this->db->prepare(

            "UPDATE menus SET

            menu_name=?,
            menu_link=?,
            menu_icon=?,
            parent_id=?,
            urutan=?,
            is_active=?

            WHERE id=?"

        );

        $query->execute([

            $_POST['menu_name'],

            $_POST['menu_link'],

            $_POST['menu_icon'],

            $_POST['parent_id'],

            $_POST['urutan'],

            $_POST['is_active'],

            $id

        ]);

        activityLog(
            'Edit Menu'
        );

        header('Location: ' .
        base_url('menu'));

    }

    /* =========================
       DELETE
    ========================= */

    public function delete($id)
    {

        $query =
        $this->db->prepare(

            "DELETE
            FROM menus
            WHERE id=?"

        );

        $query->execute([$id]);

        activityLog(
            'Hapus Menu'
        );

        header('Location: ' .
        base_url('menu'));

    }

}