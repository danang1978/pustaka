<?php

class ManagementebookController extends Controller {

    private $db;

    public function __construct()
    {

        /* =====================================
           LOGIN CHECK
        ====================================== */

        if(!isset($_SESSION['login']))
        {

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =====================================
           DATABASE
        ====================================== */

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

            "SELECT

            e.*,
            ec.category_name

            FROM ebooks e

            LEFT JOIN ebook_categories ec
            ON ec.id = e.category_id

            ORDER BY e.id DESC"

        );

        $ebooks =
        $query->fetchAll(PDO::FETCH_ASSOC);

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
        require_once __DIR__ .
        '/../views/dashboard/managementebook/index.php';

    }

    /* =====================================
       EDIT
    ====================================== */

    public function edit($id)
    {

        /* =====================================
           GET EBOOK
        ====================================== */

        $query =
        $this->db->prepare(

            "SELECT *

            FROM ebooks

            WHERE id=?"

        );

        $query->execute([$id]);

        $ebook =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           CATEGORY
        ====================================== */

        $categories =
        $this->db->query(

            "SELECT *

            FROM ebook_categories

            ORDER BY category_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/managementebook/edit.php';

    }

    /* =====================================
       UPDATE
    ====================================== */

    public function update($id)
    {

        verifyCsrf();

        /* =====================================
           OLD DATA
        ====================================== */

        $oldQuery =
        $this->db->prepare(

            "SELECT *

            FROM ebooks

            WHERE id=?"

        );

        $oldQuery->execute([$id]);

        $old =
        $oldQuery->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           COVER
        ====================================== */

        $coverName =
        $old['cover_image'];

        if(
            isset($_FILES['cover_image'])
            &&
            $_FILES['cover_image']['error'] == 0
        )
        {

            $coverExt =
            strtolower(

                pathinfo(

                    $_FILES['cover_image']['name'],

                    PATHINFO_EXTENSION

                )

            );

            $coverName =
            time() .
            '_cover.' .
            $coverExt;

            move_uploaded_file(

                $_FILES['cover_image']['tmp_name'],

                __DIR__ .
                '/../../public/uploads/ebook_cover/' .
                $coverName

            );

        }

        /* =====================================
           PDF
        ====================================== */

        $pdfName =
        $old['file_pdf'];

        if(
            isset($_FILES['file_pdf'])
            &&
            $_FILES['file_pdf']['error'] == 0
        )
        {

            $pdfExt =
            strtolower(

                pathinfo(

                    $_FILES['file_pdf']['name'],

                    PATHINFO_EXTENSION

                )

            );

            if($pdfExt == 'pdf')
            {

                $pdfName =
                time() .
                '_ebook.pdf';

                move_uploaded_file(

                    $_FILES['file_pdf']['tmp_name'],

                    __DIR__ .
                    '/../../public/uploads/ebooks/' .
                    $pdfName

                );

            }

        }

        /* =====================================
           UPDATE
        ====================================== */

        $query =
        $this->db->prepare(

            "UPDATE ebooks SET

            category_id=?,
            title=?,
            author=?,
            description=?,
            cover_image=?,
            file_pdf=?,
            access_type=?,
            status=?

            WHERE id=?"

        );

        $query->execute([

            $_POST['category_id'],

            $_POST['title'],

            $_POST['author'],

            $_POST['description'],

            $coverName,

            $pdfName,

            $_POST['access_type'],

            $_POST['status'],

            $id

        ]);

        activityLog(
            'Edit Ebook'
        );

        /* =====================================
   NOTIFIKASI USER
===================================== */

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
        :role,
        :title,
        :message,
        :link,
        :type,
        0,
        NOW()
    )"

);

$notif->execute([

    ':role'    => 'user',

    ':title'   => 'Ebook Baru',

    ':message' => $_POST['title'] . ' telah dipublish',

    ':link'    => 'ebook/' . $id,

    ':type'    => 'ebook'

]);

        header(
        'Location: ' .
        base_url('ebook')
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

        $query =
        $this->db->prepare(

            "SELECT *

            FROM ebooks

            WHERE id=?"

        );

        $query->execute([$id]);

        $ebook =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           DELETE COVER
        ====================================== */

        if(
            !empty(
            $ebook['cover_image']
            )
        )
        {

            $coverPath =

            __DIR__ .
            '/../../public/uploads/ebook_cover/' .
            $ebook['cover_image'];

            if(file_exists($coverPath))
            {

                unlink($coverPath);

            }

        }

        /* =====================================
           DELETE PDF
        ====================================== */

        if(
            !empty(
            $ebook['file_pdf']
            )
        )
        {

            $pdfPath =

            __DIR__ .
            '/../../public/uploads/ebooks/' .
            $ebook['file_pdf'];

            if(file_exists($pdfPath))
            {

                unlink($pdfPath);

            }

        }

        /* =====================================
           DELETE DATABASE
        ====================================== */

        $delete =
        $this->db->prepare(

            "DELETE

            FROM ebooks

            WHERE id=?"

        );

        $delete->execute([$id]);

        activityLog(
            'Hapus Ebook'
        );

        header(
        'Location: ' .
        base_url('managementebook')
        );

        exit;

    }

}