<?php

class CategoryController extends Controller {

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

            FROM legal_categories

            ORDER BY id DESC"

        );

        $categories =
        $query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/categories/index.php';

    }

    /* =========================
       CREATE
    ========================= */

    public function create()
    {

        require_once __DIR__ .
        '/../views/dashboard/categories/create.php';

    }

    /* =========================
       STORE
    ========================= */

    public function store()
    {

        verifyCsrf();

        $query =
        $this->db->prepare(

            "INSERT INTO legal_categories
            (
                category_name,
                description,
                created_at
            )

            VALUES
            (
                ?, ?, NOW()
            )"

        );

        $query->execute([

            $_POST['category_name'],

            $_POST['description']

        ]);

        activityLog(
            'Tambah Kategori Hukum'
        );

        header('Location: ' .
        base_url('category'));

    }

    /* =========================
       EDIT
    ========================= */

    public function edit($id)
    {

        $query =
        $this->db->prepare(

            "SELECT *

            FROM legal_categories

            WHERE id=?"

        );

        $query->execute([$id]);

        $category =
        $query->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/categories/edit.php';

    }

    /* =========================
       UPDATE
    ========================= */

    public function update($id)
    {

        verifyCsrf();

        $query =
        $this->db->prepare(

            "UPDATE legal_categories SET

            category_name=?,
            description=?

            WHERE id=?"

        );

        $query->execute([

            $_POST['category_name'],

            $_POST['description'],

            $id

        ]);

        activityLog(
            'Edit Kategori Hukum'
        );

        header('Location: ' .
        base_url('category'));

    }

    /* =========================
       DELETE
    ========================= */

    public function delete($id)
    {

        $query =
        $this->db->prepare(

            "DELETE

            FROM legal_categories

            WHERE id=?"

        );

        $query->execute([$id]);

        activityLog(
            'Hapus Kategori Hukum'
        );

        header('Location: ' .
        base_url('category'));

    }

}