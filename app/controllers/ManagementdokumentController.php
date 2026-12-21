<?php

class ManagementdokumentController extends Controller {

    private $db;

    public function __construct()
    {

        /* =========================
           LOGIN CHECK
        ========================= */

        if(!isset($_SESSION['login']))
        {

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =========================
           DATABASE
        ========================= */

        $database =
        new Database();

        $this->db =
        $database->connect();

    }

/* =========================
INDEX
========================= */

/* =========================
INDEX
========================= */

public function index()
{


    /* =========================
       READ NOTIFICATION
    ========================= */

    if(isset($_GET['notif']))
    {

        $notifId =
        (int) $_GET['notif'];

        $updateNotif =
        $this->db->prepare(

            "UPDATE notifications

            SET is_read = 1

            WHERE id = ?"

        );

        $updateNotif->execute([

            $notifId

        ]);

    }

    /* =========================
       LIMIT
    ========================= */

    $limit = 5;

    /* =========================
       SEARCH
    ========================= */

    $search =
    trim($_GET['search'] ?? '');

    /* =========================
       GET CATEGORY
    ========================= */

    $categoryQuery =
    $this->db->query(

        "SELECT *

        FROM legal_categories

        ORDER BY category_name ASC"

    );

    $categories =
    $categoryQuery->fetchAll(PDO::FETCH_ASSOC);

    /* =========================
       GROUP DOCUMENTS
    ========================= */

    $groupedDocuments = [];

    foreach($categories as $category)
    {

        $categoryId =
        $category['id'];

        /* =========================
           PAGE PER CATEGORY
        ========================= */

        $pageName =
        'page_' . $categoryId;

        $page =
        isset($_GET[$pageName])
        ? (int) $_GET[$pageName]
        : 1;

        if($page < 1)
        {

            $page = 1;

        }

        $offset =
        ($page - 1) * $limit;

        /* =========================
           COUNT DATA
        ========================= */

        if(!empty($search))
        {

            $count =
            $this->db->prepare(

                "SELECT COUNT(*) total

                FROM legal_documents

                WHERE category_id=?
                AND
                (
                    title LIKE ?
                    OR document_number LIKE ?
                )"

            );

            $count->execute([

                $categoryId,

                "%$search%",

                "%$search%"

            ]);

        }
        else
        {

            $count =
            $this->db->prepare(

                "SELECT COUNT(*) total

                FROM legal_documents

                WHERE category_id=?"

            );

            $count->execute([

                $categoryId

            ]);

        }

        $totalData =
        $count->fetch(PDO::FETCH_ASSOC)['total'];

        $totalPages =
        ceil($totalData / $limit);

        /* =========================
           GET DOCUMENTS
        ========================= */

        if(!empty($search))
        {

            $query =
            $this->db->prepare(

                "SELECT

                ld.*,
                lc.category_name

                FROM legal_documents ld

                LEFT JOIN legal_categories lc
                ON lc.id = ld.category_id

                WHERE ld.category_id=?

                AND
                (
                    ld.title LIKE ?
                    OR ld.document_number LIKE ?
                )

                ORDER BY ld.id DESC

                LIMIT $limit OFFSET $offset"

            );

            $query->execute([

                $categoryId,

                "%$search%",

                "%$search%"

            ]);

        }
        else
        {

            $query =
            $this->db->prepare(

                "SELECT

                ld.*,
                lc.category_name

                FROM legal_documents ld

                LEFT JOIN legal_categories lc
                ON lc.id = ld.category_id

                WHERE ld.category_id=?

                ORDER BY ld.id DESC

                LIMIT $limit OFFSET $offset"

            );

            $query->execute([

                $categoryId

            ]);

        }

        $documents =
        $query->fetchAll(PDO::FETCH_ASSOC);

        /* =========================
           SIMPAN GROUP
        ========================= */

        $groupedDocuments[] = [

            'category' =>
            $category,

            'documents' =>
            $documents,

            'page' =>
            $page,

            'totalPages' =>
            $totalPages,

            'totalData' =>
            $totalData

        ];

    }

    /* =========================
SEARCH RESULT
========================= */

$searchResults = [];

if(!empty($search))
{

    $searchQuery =
    $this->db->prepare(

        "SELECT

        ld.*,
        lc.category_name

        FROM legal_documents ld

        LEFT JOIN legal_categories lc
        ON lc.id = ld.category_id

        WHERE

        ld.title LIKE ?

        OR

        ld.document_number LIKE ?

        ORDER BY ld.id DESC

        LIMIT 20"

    );

    $searchQuery->execute([

        "%$search%",

        "%$search%"

    ]);

    $searchResults =
    $searchQuery->fetchAll(PDO::FETCH_ASSOC);

}

    require_once __DIR__ .
    '/../views/dashboard/managementdokument/index.php';

}

/* =========================
PREVIEW PDF
========================= */

public function preview($id)
{

    /* =========================
       GET DATA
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
       NOT FOUND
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
       CLEAR BUFFER
    ========================= */

    while(ob_get_level())
    {

        ob_end_clean();

    }

    /* =========================
       PDF HEADER
    ========================= */

    header(
    'Content-Type: application/pdf'
    );

    header(

        'Content-Disposition: inline;
        filename="' .

        basename($filePath) .

        '"'

    );

    header(
    'Content-Length: ' .
    filesize($filePath)
    );

    header(
    'Accept-Ranges: bytes'
    );

    readfile($filePath);

    exit;

}
    /* =========================
       DETAIL
    ========================= */

    public function detail($id)
    {

        /* =========================
           UPDATE VIEW
        ========================= */

        $updateView =
        $this->db->prepare(

            "UPDATE legal_documents

            SET total_views =
            total_views + 1

            WHERE id=?"

        );

        $updateView->execute([$id]);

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
            ON lc.id = ld.category_id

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

            header(
            'Location: ' .
            base_url(
            'managementdokumen'
            )
            );

            exit;

        }

        /* =========================
           ACTIVITY LOG
        ========================= */

        activityLog(

            'Melihat dokumen hukum: ' .
            $document['title']

        );

        require_once __DIR__ .
        '/../views/dashboard/managementdokument/detail.php';

    }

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