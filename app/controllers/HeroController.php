<?php

class HeroController extends Controller
{

    private $db;

    public function __construct()
    {

        $database = new Database();

        $this->db =
        $database->connect();

    }

    public function index()
    {

        /* =========================
           TOTAL DOKUMEN
        ========================= */

        $queryDocuments =
        $this->db->query(

            "SELECT COUNT(*) as total
             FROM legal_documents"

        );

        $totalDocuments =
        $queryDocuments->fetch(
            PDO::FETCH_ASSOC
        )['total'] ?? 0;


        /* =========================
           TOTAL KATEGORI
        ========================= */

        $queryCategories =
        $this->db->query(

            "SELECT COUNT(*) as total
             FROM legal_categories"

        );

        $totalCategories =
        $queryCategories->fetch(
            PDO::FETCH_ASSOC
        )['total'] ?? 0;


        /* =========================
           TOTAL VIEW
        ========================= */

        $queryViews =
        $this->db->query(

            "SELECT SUM(total_views) as total
             FROM legal_documents"

        );

        $totalViews =
        $queryViews->fetch(
            PDO::FETCH_ASSOC
        )['total'] ?? 0;


        /* =========================
           TOTAL DOWNLOAD
        ========================= */

        $queryDownloads =
        $this->db->query(

            "SELECT SUM(total_downloads) as total
             FROM legal_documents"

        );

        $totalDownloads =
        $queryDownloads->fetch(
            PDO::FETCH_ASSOC
        )['total'] ?? 0;


        /* =========================
           DATA KATEGORI
        ========================= */

        $queryCategoriesData =
        $this->db->query(

            "SELECT *
             FROM legal_categories
             ORDER BY id DESC"

        );

        $categories =
        $queryCategoriesData->fetchAll(
            PDO::FETCH_ASSOC
        );


        /* =========================
           DOKUMEN PER KATEGORI
        ========================= */

        $queryDocumentsData =
        $this->db->query(

            "SELECT *
             FROM legal_documents
             WHERE status='publish'
             ORDER BY id DESC"

        );

        $documents =
        $queryDocumentsData->fetchAll(
            PDO::FETCH_ASSOC
        );


        $documentsByCategory = [];

        foreach($documents as $doc)
        {

            $documentsByCategory[
                $doc['category_id']
            ][] = $doc;

        }

        /* =========================
   TOTAL EBOOK
========================= */

$queryEbooks =
$this->db->query(

    "SELECT COUNT(*) as total
     FROM ebooks
     WHERE status='publish'"

);

$totalEbooks =
$queryEbooks->fetch(
    PDO::FETCH_ASSOC
)['total'] ?? 0;


/* =========================
   TOTAL KATEGORI EBOOK
========================= */

$queryEbookCategories =
$this->db->query(

    "SELECT COUNT(*) as total
     FROM ebook_categories"

);

$totalEbookCategories =
$queryEbookCategories->fetch(
    PDO::FETCH_ASSOC
)['total'] ?? 0;


/* =========================
   DATA EBOOK
========================= */

$queryEbookData =
$this->db->query(

    "SELECT
     e.*,
     ec.category_name

     FROM ebooks e

     LEFT JOIN ebook_categories ec
     ON ec.id=e.category_id

     WHERE e.status='publish'

     ORDER BY e.id DESC

     LIMIT 8"

);

$ebooks =
$queryEbookData->fetchAll(
    PDO::FETCH_ASSOC
);

        /* =========================
           LOAD VIEW
        ========================= */

        require_once __DIR__ .
        '/../views/frontend/hero.php';

    }

}