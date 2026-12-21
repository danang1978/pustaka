<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

class DocumentsController extends Controller {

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

  /* =========================
LIST DOCUMENT
========================= */

public function index()
{

    /* =========================
       PAGINATION
    ========================= */

    $limit = 10;

    $page =
    isset($_GET['page'])
    ? (int) $_GET['page']
    : 1;

    if($page < 1)
    {

        $page = 1;

    }

    $offset =
    ($page - 1) * $limit;

    /* =========================
       SEARCH
    ========================= */

    $search =
    trim($_GET['search'] ?? '');

    /* =========================
       COUNT TOTAL
    ========================= */

    if(!empty($search))
    {

        $countQuery =
        $this->db->prepare(

            "SELECT COUNT(*) total

            FROM legal_documents

            WHERE title LIKE ?"

        );

        $countQuery->execute([

            "%$search%"

        ]);

    }
    else
    {

        $countQuery =
        $this->db->query(

            "SELECT COUNT(*) total

            FROM legal_documents"

        );

    }

    $totalData =
    $countQuery->fetch(PDO::FETCH_ASSOC)['total'];

    $totalPages =
    ceil($totalData / $limit);

    /* =========================
       GET DATA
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

            WHERE ld.title LIKE ?

            ORDER BY ld.id DESC

            LIMIT $limit OFFSET $offset"

        );

        $query->execute([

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

            ORDER BY ld.id DESC

            LIMIT $limit OFFSET $offset"

        );

        $query->execute();

    }

    $documents =
    $query->fetchAll(PDO::FETCH_ASSOC);

    /* =========================
       NUMBERING
    ========================= */

    $startNumber =
    ($page - 1) * $limit + 1;

  

    require_once __DIR__ .
    '/../views/dashboard/documents/index.php';

}

    /* =========================
       CREATE FORM
    ========================= */

    public function create()
    {

        $categories =
        $this->db->query(

            "SELECT *

            FROM legal_categories

            ORDER BY category_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/documents/create.php';

    }

    /* =========================
DOWNLOAD DOCUMENT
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

    realpath(

        __DIR__ .
        '/../../public/uploads/documents/' .
        $document['file_document']

    );

    /* =========================
       FILE NOT FOUND
    ========================= */

    if(
        !$filePath
        ||
        !file_exists($filePath)
    )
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
       ACTIVITY LOG
    ========================= */

    activityLog(

        'Download dokumen hukum: ' .
        $document['title']

    );

    /* =========================
       CLEAN BUFFER
    ========================= */

    while(ob_get_level())
    {

        ob_end_clean();

    }

    /* =========================
       DISABLE ERROR DISPLAY
    ========================= */

    ini_set(
    'display_errors',
    0
    );

    /* =========================
       DOWNLOAD HEADER
    ========================= */

    header(
    'Content-Description: File Transfer'
    );

    header(
    'Content-Type: application/pdf'
    );

    header(

        'Content-Disposition: attachment;
        filename="' .

        basename($filePath) .

        '"'

    );

    header(
    'Content-Transfer-Encoding: binary'
    );

    header(
    'Expires: 0'
    );

    header(
    'Cache-Control: must-revalidate'
    );

    header(
    'Pragma: public'
    );

    header(
    'Content-Length: ' .
    filesize($filePath)
    );

    flush();

    readfile($filePath);

    exit;

}

  public function store()
{

    /* =========================
       FILE TOO LARGE
    ========================= */

    if(
        empty($_POST)
        &&
        empty($_FILES)
    )
    {

        $_SESSION['error'] =

        'Ukuran file terlalu besar';

        header(
        'Location: ' .
        base_url('documents/create')
        );

        exit;

    }

    /* =========================
       CSRF
    ========================= */

    verifyCsrf();

    /* =========================
       FORM DATA
    ========================= */

    $category_id =
    isset($_POST['category_id'])
    ? $_POST['category_id']
    : '';

    $title =
    isset($_POST['title'])
    ? htmlspecialchars($_POST['title'])
    : '';

    $document_number =
    isset($_POST['document_number'])
    ? htmlspecialchars($_POST['document_number'])
    : '';

    $publish_year =
    isset($_POST['publish_year'])
    ? htmlspecialchars($_POST['publish_year'])
    : '';

    $description =
    isset($_POST['description'])
    ? htmlspecialchars($_POST['description'])
    : '';

    $document_type =
    isset($_POST['document_type'])
    ? htmlspecialchars($_POST['document_type'])
    : '';

    $publisher =
    isset($_POST['publisher'])
    ? htmlspecialchars($_POST['publisher'])
    : '';

    $status =
    isset($_POST['status'])
    ? htmlspecialchars($_POST['status'])
    : 'draft';

    $access_type =
    isset($_POST['access_type'])
    ? htmlspecialchars($_POST['access_type'])
    : 'public';

    /* =========================
       FILE
    ========================= */

    $fileName = '';

    if(
        isset($_FILES['file_document'])
        &&
        $_FILES['file_document']['name']
    )
    {

        $file =
        $_FILES['file_document'];

        /* ERROR */

        if($file['error'] != 0)
        {

            $_SESSION['error'] =
            'Upload file gagal';

            header(
            'Location: ' .
            base_url('documents/create')
            );

            exit;

        }

        /* EXTENSION */

        $extension =
        strtolower(

            pathinfo(
                $file['name'],
                PATHINFO_EXTENSION
            )

        );

        if($extension != 'pdf')
        {

            $_SESSION['error'] =
            'Format file harus PDF';

            header(
            'Location: ' .
            base_url('documents/create')
            );

            exit;

        }

        /* SIZE */

        $maxSize =
        20 * 1024 * 1024;

        if($file['size'] > $maxSize)
        {

            $_SESSION['error'] =
            'Ukuran PDF maksimal 20MB';

            header(
            'Location: ' .
            base_url('documents/create')
            );

            exit;

        }

        /* FOLDER */

        $uploadDir =

        __DIR__ .
        '/../../public/uploads/documents/';

        if(!is_dir($uploadDir))
        {

            mkdir(
                $uploadDir,
                0777,
                true
            );

        }

        /* FILE NAME */

        $fileName =

        time() .
        '_' .
        rand(1000,9999) .
        '.pdf';

        /* UPLOAD */

        $uploadPath =
        $uploadDir . $fileName;

        if(
            !move_uploaded_file(
                $file['tmp_name'],
                $uploadPath
            )
        )
        {

            $_SESSION['error'] =
            'Gagal upload file';

            header(
            'Location: ' .
            base_url('documents/create')
            );

            exit;

        }

    }

    /* =========================
       CREATED BY
    ========================= */

    $created_by = 0;

    if(isset($_SESSION['user_id']))
    {

        $created_by =
        $_SESSION['user_id'];

    }

    /* =========================
       INSERT DATABASE
    ========================= */

    $query =
    $this->db->prepare(

        "INSERT INTO legal_documents
        (
            category_id,
            title,
            document_number,
            publish_year,
            description,
            file_document,
            document_type,
            publisher,
            status,
            access_type,
            created_by,
            created_at
        )

        VALUES
        (
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, NOW()
        )"

    );

    $insert =
    $query->execute(array(

        $category_id,
        $title,
        $document_number,
        $publish_year,
        $description,
        $fileName,
        $document_type,
        $publisher,
        $status,
        $access_type,
        $created_by

    ));

    /* =========================
       ERROR DATABASE
    ========================= */

    if(!$insert)
    {

        echo "<pre>";

        print_r(
            $query->errorInfo()
        );

        exit;

    }

    /* =========================
       NOTIFICATION
    ========================= */

    $documentId =
    $this->db->lastInsertId();

    $notif =
    $this->db->prepare(

        "INSERT INTO notifications
        (
            role_target,
            title,
            message,
            link,
            type,
            is_read,
            created_at
        )

        VALUES
        (
            ?, ?, ?, ?, ?, 0, NOW()
        )"

    );

    $notif->execute(array(

        'user',
        'Dokumen Baru',
        $title . ' telah dipublish',
        'managementdokument/' . $documentId,
        'managementdokument'

    ));

    /* =========================
       ACTIVITY LOG
    ========================= */

    if(function_exists('activityLog'))
    {

        activityLog(
            'Tambah Produk Hukum'
        );

    }

    /* =========================
       SUCCESS
    ========================= */

    $_SESSION['success'] =
    'Dokumen berhasil ditambahkan';

    header(
    'Location: ' .
    base_url('documents')
    );

    exit;

}

    /* =========================
       EDIT FORM
    ========================= */

    public function edit($id)
    {

        $query =
        $this->db->prepare(

            "SELECT *

            FROM legal_documents

            WHERE id=?"

        );

        $query->execute([$id]);

        $document =
        $query->fetch(PDO::FETCH_ASSOC);

        $categories =
        $this->db->query(

            "SELECT *

            FROM legal_categories

            ORDER BY category_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/documents/edit.php';

    }

    /* =========================
       UPDATE
    ========================= */

    public function update($id)
    {

        verifyCsrf();

        /* =========================
           FORM DATA
        ========================= */

        $category_id =
        $_POST['category_id'];

        $title =
        htmlspecialchars(
            $_POST['title']
        );

        $document_number =
        htmlspecialchars(
            $_POST['document_number']
        );

        $publish_year =
        htmlspecialchars(
            $_POST['publish_year']
        );

        $description =
        htmlspecialchars(
            $_POST['description']
        );

        $document_type =
        htmlspecialchars(
            $_POST['document_type']
        );

        $publisher =
        htmlspecialchars(
            $_POST['publisher']
        );

        $status =
        htmlspecialchars(
            $_POST['status']
        );

        $access_type =
        htmlspecialchars(
            $_POST['access_type']
        );

        /* =========================
           OLD FILE
        ========================= */

        $oldQuery =
        $this->db->prepare(

            "SELECT file_document

            FROM legal_documents

            WHERE id=?"

        );

        $oldQuery->execute([$id]);

        $old =
        $oldQuery->fetch(PDO::FETCH_ASSOC);

        $fileName =
        $old['file_document'];

        /* =========================
           UPLOAD FILE BARU
        ========================= */

        if(
            isset($_FILES['file_document'])
            &&
            $_FILES['file_document']['name']
        )
        {

            $file =
            $_FILES['file_document'];

            $extension =
            strtolower(

                pathinfo(
                    $file['name'],
                    PATHINFO_EXTENSION
                )

            );

            if($extension == 'pdf')
            {

                /* DELETE OLD FILE */

                if(
                    $old['file_document']
                    &&
                    file_exists(

                        __DIR__ .
                        '/../../public/uploads/documents/' .
                        $old['file_document']

                    )
                )
                {

                    unlink(

                        __DIR__ .
                        '/../../public/uploads/documents/' .
                        $old['file_document']

                    );

                }

                /* NEW FILE */

                $fileName =
                time() .
                '_' .
                rand(1000,9999) .
                '.pdf';

                move_uploaded_file(

                    $file['tmp_name'],

                    __DIR__ .
                    '/../../public/uploads/documents/' .
                    $fileName

                );

            }

        }

        /* =========================
           UPDATE DATABASE
        ========================= */

        $query =
        $this->db->prepare(

            "UPDATE legal_documents

            SET

            category_id=?,
            title=?,
            document_number=?,
            publish_year=?,
            description=?,
            file_document=?,
            document_type=?,
            publisher=?,
            status=?,
            access_type=?

            WHERE id=?"

        );

        $query->execute([

            $category_id,
            $title,
            $document_number,
            $publish_year,
            $description,
            $fileName,
            $document_type,
            $publisher,
            $status,
            $access_type,
            $id

        ]);

        activityLog(
            'Edit Produk Hukum'
        );

        header(
        'Location: ' .
        base_url('documents')
        );

        exit;

    }

    /* =========================
       DELETE
    ========================= */

    public function delete($id)
    {

        $query =
        $this->db->prepare(

            "SELECT file_document

            FROM legal_documents

            WHERE id=?"

        );

        $query->execute([$id]);

        $document =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =========================
           DELETE FILE
        ========================= */

        if(
            $document['file_document']
            &&
            file_exists(

                __DIR__ .
                '/../../public/uploads/documents/' .
                $document['file_document']

            )
        )
        {

            unlink(

                __DIR__ .
                '/../../public/uploads/documents/' .
                $document['file_document']

            );

        }

        /* =========================
           DELETE DATABASE
        ========================= */

        $delete =
        $this->db->prepare(

            "DELETE

            FROM legal_documents

            WHERE id=?"

        );

        $delete->execute([$id]);

        activityLog(
            'Hapus Produk Hukum'
        );

        header(
        'Location: ' .
        base_url('documents')
        );

        exit;

    }

    /* =========================
   DETAIL DOCUMENT
========================= */

public function detail($id)
{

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

    require_once __DIR__ .
    '/../views/dashboard/documents/detail.php';

}

}