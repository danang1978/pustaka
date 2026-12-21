<?php

class EbookcategoryController extends Controller {

    private $db;

    public function __construct()
    {

        if(!isset($_SESSION['login']))
        {

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        $database =
        new Database();

        $this->db =
        $database->connect();

    }

    /* =====================================
       INDEX
    ====================================== */

    public function index()
    {

        $query =
        $this->db->query(

            "SELECT *

            FROM ebook_categories

            ORDER BY id DESC"

        );

        $categories =
        $query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/ebookcategory/index.php';

    }

    /* =====================================
       CREATE
    ====================================== */

    public function create()
    {

        require_once __DIR__ .
        '/../views/dashboard/ebookcategory/create.php';

    }

    /* =====================================
       STORE
    ====================================== */

    public function store()
    {

        verifyCsrf();

        $categoryName =
        trim($_POST['category_name']);

        $query =
        $this->db->prepare(

            "INSERT INTO ebook_categories
            (
                category_name,
                created_at
            )

            VALUES
            (
                ?, NOW()
            )"

        );

        $query->execute([

            $categoryName

        ]);

        /* =====================================
           ACTIVITY LOG
        ====================================== */

        activityLog(

            'Menambahkan kategori ebook: ' .
            $categoryName

        );

        header(
        'Location: ' .
        base_url('ebookcategory')
        );

        exit;

    }

    /* =====================================
       EDIT
    ====================================== */

    public function edit($id)
    {

        $query =
        $this->db->prepare(

            "SELECT *

            FROM ebook_categories

            WHERE id=?"

        );

        $query->execute([$id]);

        $category =
        $query->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/ebookcategory/edit.php';

    }

    /* =====================================
       UPDATE
    ====================================== */

    public function update($id)
    {

        verifyCsrf();

        /* =====================================
           GET OLD DATA
        ====================================== */

        $oldQuery =
        $this->db->prepare(

            "SELECT category_name

            FROM ebook_categories

            WHERE id=?"

        );

        $oldQuery->execute([$id]);

        $oldCategory =
        $oldQuery->fetch(PDO::FETCH_ASSOC);

        $newCategory =
        trim($_POST['category_name']);

        /* =====================================
           UPDATE
        ====================================== */

        $query =
        $this->db->prepare(

            "UPDATE ebook_categories

            SET

            category_name=?

            WHERE id=?"

        );

        $query->execute([

            $newCategory,

            $id

        ]);

        /* =====================================
           ACTIVITY LOG
        ====================================== */

        activityLog(

            'Mengubah kategori ebook: ' .
            $oldCategory['category_name'] .
            ' menjadi ' .
            $newCategory

        );

        header(
        'Location: ' .
        base_url('ebookcategory')
        );

        exit;

    }

    /* =====================================
       DELETE
    ====================================== */

    public function delete($id)
    {

        /* =====================================
           GET DATA
        ====================================== */

        $getQuery =
        $this->db->prepare(

            "SELECT category_name

            FROM ebook_categories

            WHERE id=?"

        );

        $getQuery->execute([$id]);

        $category =
        $getQuery->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           DELETE
        ====================================== */

        $query =
        $this->db->prepare(

            "DELETE FROM ebook_categories

            WHERE id=?"

        );

        $query->execute([$id]);

        /* =====================================
           ACTIVITY LOG
        ====================================== */

        activityLog(

            'Menghapus kategori ebook: ' .
            $category['category_name']

        );

        header(
        'Location: ' .
        base_url('ebookcategory')
        );

        exit;

    }

}