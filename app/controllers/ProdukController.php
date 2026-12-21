<?php

class ProdukController extends Controller {

    private $db;

    public function __construct()
    {

        $database =
        new Database();

        $this->db =
        $database->connect();

    }

    /* =========================
       LIST PRODUK HUKUM
    ========================= */

    public function index()
    {
        $keyword = trim($_GET['keyword'] ?? '');

        if ($keyword !== '') {
            $query = $this->db->prepare(
                "SELECT
                    ld.*,
                    lc.category_name
                FROM legal_documents ld
                LEFT JOIN legal_categories lc
                    ON lc.id = ld.category_id
                WHERE ld.status = 'publish'
                    AND ld.access_type = 'public'
                    AND (
                        ld.title LIKE :kw
                        OR ld.document_number LIKE :kw
                        OR ld.description LIKE :kw
                        OR lc.category_name LIKE :kw
                    )
                ORDER BY ld.id DESC"
            );
            $query->execute([':kw' => '%' . $keyword . '%']);
        } else {
            $query = $this->db->query(
                "SELECT
                    ld.*,
                    lc.category_name
                FROM legal_documents ld
                LEFT JOIN legal_categories lc
                    ON lc.id = ld.category_id
                WHERE ld.status = 'publish'
                    AND ld.access_type = 'public'
                ORDER BY ld.id DESC"
            );
        }

        $documents = $query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ . '/../views/frontend/documents.php';
    }

    /* =========================
       LIST DOKUMEN PER KATEGORI
    ========================= */

    public function kategori($id)
    {

        /* =========================
           GET CATEGORY
        ========================= */

        $categoryQuery =
        $this->db->prepare(

            "SELECT *

            FROM legal_categories

            WHERE id=?"

        );

        $categoryQuery->execute([$id]);

        $category =
        $categoryQuery->fetch(PDO::FETCH_ASSOC);

        /* =========================
           GET DOCUMENTS
        ========================= */

        $query =
        $this->db->prepare(

            "SELECT

            ld.*,
            lc.category_name

            FROM legal_documents ld

            LEFT JOIN legal_categories lc
            ON lc.id = ld.category_id

            WHERE ld.category_id=?

            AND ld.status='publish'

            AND ld.access_type='public'

            ORDER BY ld.id DESC"

        );

        $query->execute([$id]);

        $documents =
        $query->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/frontend/kategori.php';

    }

    /* =========================
       DETAIL DOKUMEN
    ========================= */

    public function detail($id)
    {

        /* =========================
           UPDATE VIEW
        ========================= */

        $update =
        $this->db->prepare(

            "UPDATE legal_documents

            SET total_views =
            total_views + 1

            WHERE id=?"

        );

        $update->execute([$id]);

        /* =========================
           GET DATA
        ========================= */

        $query =
        $this->db->prepare(

            "SELECT

            ld.*,
            lc.category_name

            FROM legal_documents ld

            LEFT JOIN legal_categories lc
            ON lc.id=ld.category_id

            WHERE ld.id=?"

        );

        $query->execute([$id]);

        $document =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =========================
           DATA NOT FOUND
        ========================= */

        if(!$document)
        {

            exit('Dokumen tidak ditemukan');

        }

        /* =========================
           ACTIVITY LOG
        ========================= */

        if(isset($_SESSION['login']))
        {

            activityLog(

                'Melihat dokumen hukum: ' .
                $document['title']

            );

        }

        require_once __DIR__ .
        '/../views/frontend/detail_document.php';

    }

    /* =========================
       DOWNLOAD FILE
    ========================= */
/* =========================
DOWNLOAD
========================= */
/* =========================
DOWNLOAD
========================= */

public function download($id)
{

    /* =========================
       GET DOCUMENT
    ========================= */

    $query =
    $this->db->prepare(

        "SELECT *

        FROM legal_documents

        WHERE id=?"

    );

    $query->execute([$id]);

    $document =
    $query->fetch(PDO::FETCH_ASSOC);

    /* =========================
       DOCUMENT NOT FOUND
    ========================= */

    if(!$document)
    {

        exit('Dokumen tidak ditemukan');

    }

    /* =========================
       FILE PATH
    ========================= */

    $filePath =

    __DIR__ .
    '/../../public/uploads/documents/' .
    $document['file_document'];

    /* =========================
       FILE NOT FOUND
    ========================= */

    if(!file_exists($filePath))
    {

        exit('File PDF tidak ditemukan');

    }

    /* =========================
       UPDATE DOWNLOAD
    ========================= */

    $update =
    $this->db->prepare(

        "UPDATE legal_documents

        SET total_downloads =
        total_downloads + 1

        WHERE id=?"

    );

    $update->execute([$id]);

    /* =========================
       FORMAT FILE NAME
    ========================= */

    $documentNumber =

    trim(
    $document['document_number']
    ?? ''
    );

    $title =

    trim(
    $document['title']
    ?? ''
    );

    if(empty($documentNumber))
    {

        $documentNumber =
        'dokumen';

    }

    if(empty($title))
    {

        $title =
        'produk_hukum';

    }

    $fileName =

    $documentNumber .
    '_' .
    $title;

    /* SAFE FILE NAME */

    $fileName =

    preg_replace(

        '/[^a-zA-Z0-9-_]/',

        '_',

        strtolower($fileName)

    );

    /* REMOVE DOUBLE UNDERSCORE */

    $fileName =

    preg_replace(

        '/_+/',

        '_',

        $fileName

    );

    /* REMOVE UNDERSCORE START-END */

    $fileName =

    trim(
    $fileName,
    '_'
    );

    /* EXTENSION */

    $fileName .= '.pdf';

    /* =========================
       CLEAR BUFFER
    ========================= */

    if(ob_get_length())
    {

        ob_end_clean();

    }

    /* =========================
       FORCE DOWNLOAD
    ========================= */

    header('Content-Description: File Transfer');

    header('Content-Type: application/octet-stream');

    header('Content-Disposition: attachment; filename="' . $fileName . '"');

    header('Expires: 0');

    header('Cache-Control: must-revalidate');

    header('Pragma: public');

    header('Content-Length: ' . filesize($filePath));

    readfile($filePath);

    /* =========================
       ACTIVITY LOG
    ========================= */

    activityLog(

        'Download dokumen hukum: ' .
        $document['title']

    );

    exit;


}

}