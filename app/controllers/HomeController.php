<?php

class HomeController extends Controller {

    private $db;

    public function __construct()
    {

        $database =
        new Database();

        $this->db =
        $database->connect();

    }

    public function index()
    {

        /* =====================================
           KATEGORI HUKUM
        ====================================== */

        $categoryQuery =
        $this->db->query(

            "SELECT *

            FROM legal_categories

            ORDER BY category_name ASC"

        );

        $categories =
        $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

        /* =====================================
           DOKUMEN BERDASARKAN KATEGORI
        ====================================== */

        $documentsByCategory = [];

        foreach($categories as $category)
        {

            $docQuery =
            $this->db->prepare(

                "SELECT *

                FROM legal_documents

                WHERE category_id=?
                AND status='publish'
                AND access_type='public'

                ORDER BY id DESC

                LIMIT 6"

            );

            $docQuery->execute([

                $category['id']

            ]);

            $documentsByCategory[
                $category['id']
            ] =

            $docQuery->fetchAll(
                PDO::FETCH_ASSOC
            );

        }

        /* =====================================
           EBOOK
        ====================================== */

        $ebookQuery =
        $this->db->query(

            "SELECT

            e.*,
            ec.category_name

            FROM ebooks e

            LEFT JOIN ebook_categories ec
            ON ec.id = e.category_id

            WHERE e.status='publish'
            AND e.access_type='public'

            ORDER BY e.id DESC

            LIMIT 8"

        );

        $ebooks =
        $ebookQuery->fetchAll(PDO::FETCH_ASSOC);

        /* =====================================
           EBOOK CATEGORY
        ====================================== */

        $ebookCategoryQuery =
        $this->db->query(

            "SELECT *

            FROM ebook_categories

            ORDER BY category_name ASC"

        );

        $ebookCategories =
        $ebookCategoryQuery->fetchAll(PDO::FETCH_ASSOC);

        /* =====================================
           EBOOK BY CATEGORY
        ====================================== */

        $ebooksByCategory = [];

        foreach($ebookCategories as $ebookCategory)
        {

            $ebookByCat =
            $this->db->prepare(

                "SELECT *

                FROM ebooks

                WHERE category_id=?
                AND status='publish'
                AND access_type='public'

                ORDER BY id DESC

                LIMIT 6"

            );

            $ebookByCat->execute([

                $ebookCategory['id']

            ]);

            $ebooksByCategory[
                $ebookCategory['id']
            ] =

            $ebookByCat->fetchAll(
                PDO::FETCH_ASSOC
            );

        }

        /* =====================================
           TOTAL DOKUMEN
        ====================================== */

        $totalDocuments =
        $this->db->query(

            "SELECT COUNT(*) total

            FROM legal_documents

            WHERE status='publish'
            AND access_type='public'"

        )->fetch(PDO::FETCH_ASSOC)['total'];

        /* =====================================
           TOTAL KATEGORI HUKUM
        ====================================== */

        $totalCategories =
        $this->db->query(

            "SELECT COUNT(*) total

            FROM legal_categories"

        )->fetch(PDO::FETCH_ASSOC)['total'];

        /* =====================================
           TOTAL VIEW
        ====================================== */

        $totalViews =
        $this->db->query(

            "SELECT
            SUM(total_views)
            total

            FROM legal_documents"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL DOWNLOAD
        ====================================== */

        $totalDownloads =
        $this->db->query(

            "SELECT
            SUM(total_downloads)
            total

            FROM legal_documents"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL EBOOK
        ====================================== */

        $totalEbooks =
        $this->db->query(

            "SELECT COUNT(*) total

            FROM ebooks

            WHERE status='publish'
            AND access_type='public'"

        )->fetch(PDO::FETCH_ASSOC)['total'];

        /* =====================================
           TOTAL KATEGORI EBOOK
        ====================================== */

        $totalEbookCategories =
        $this->db->query(

            "SELECT COUNT(*) total

            FROM ebook_categories"

        )->fetch(PDO::FETCH_ASSOC)['total'];

        /* =====================================
           LOAD VIEW
        ====================================== */

        require_once __DIR__ .
        '/../views/frontend/home.php';

    }

     public function tentang()
    {

        require_once __DIR__ .
        '/../views/frontend/tentang.php';

    }

    public function fitur()
    {

        require_once __DIR__ .
        '/../views/frontend/fitur.php';

    }

    public function kontak()
    {

        require_once __DIR__ .
        '/../views/frontend/kontak.php';

    }


}