<?php

class FrontendebookController extends Controller {

    private $db;

    public function __construct()
    {

        $database =
        new Database();

        $this->db =
        $database->connect();

    }

    /* =====================================
       DETAIL
    ====================================== */

    public function detail($id)
    {

        /* =====================================
           UPDATE VIEW
        ====================================== */

        $update =
        $this->db->prepare(

            "UPDATE ebooks

            SET total_views =
            total_views + 1

            WHERE id=?"

        );

        $update->execute([$id]);

        /* =====================================
           GET DATA
        ====================================== */

        $query =
        $this->db->prepare(

            "SELECT

            e.*,
            ec.category_name

            FROM ebooks e

            LEFT JOIN ebook_categories ec
            ON ec.id=e.category_id

            WHERE e.id=?
            AND e.status='publish'
            AND e.access_type='public'"

        );

        $query->execute([$id]);

        $ebook =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           VALIDASI DATA
        ====================================== */

        if(!$ebook)
        {

            exit('Ebook tidak ditemukan');

        }

        /* =====================================
           ACTIVITY LOG
        ====================================== */

        if(isset($_SESSION['login']))
        {

            activityLog(

                'Melihat ebook: ' .
                $ebook['title']

            );

        }

        /* =====================================
           LOAD VIEW
        ====================================== */

        require_once __DIR__ .
        '/../views/frontend/ebook_detail.php';

    }

    /* =====================================
       DOWNLOAD
    ====================================== */

  
public function download($id)
{

    $query =
    $this->db->prepare(

        "SELECT *

        FROM ebooks

        WHERE id=?"

    );

    $query->execute([$id]);

    $ebook =
    $query->fetch(PDO::FETCH_ASSOC);

    if(!$ebook)
    {

        exit('Ebook tidak ditemukan');

    }

    $filePath =

    __DIR__ .
    '/../../public/uploads/ebooks/' .
    $ebook['file_pdf'];

    if(!file_exists($filePath))
    {

        exit('File tidak ditemukan');

    }

    /* =====================================
       UPDATE DOWNLOAD
    ====================================== */

    $update =
    $this->db->prepare(

        "UPDATE ebooks

        SET total_downloads =
        total_downloads + 1

        WHERE id=?"

    );

    $update->execute([$id]);

    /* =====================================
       CLEAR BUFFER
    ====================================== */

    if(ob_get_length())
    {

        ob_end_clean();

    }

    /* =====================================
       FORCE DOWNLOAD
    ====================================== */

    header('Content-Description: File Transfer');

    header('Content-Type: application/pdf');

    header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');

    header('Expires: 0');

    header('Cache-Control: must-revalidate');

    header('Pragma: public');

    header('Content-Length: ' . filesize($filePath));

    readfile($filePath);

    exit;

}

}