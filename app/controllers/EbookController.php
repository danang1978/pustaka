<?php

class EbookController extends Controller {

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
        $query->fetchAll(
            PDO::FETCH_ASSOC
        );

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
        '/../views/dashboard/ebook/index.php';

    }

    /* =====================================
       CREATE
    ====================================== */

    public function create()
    {

        $categories =
        $this->db->query(

            "SELECT *

            FROM ebook_categories

            ORDER BY category_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/ebook/create.php';

    }

    /* =====================================
       STORE
    ====================================== */

    public function store()
    {
/* =====================================
   FILE TOO LARGE
===================================== */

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
    base_url('ebook/create')
    );

    exit;

}
        verifyCsrf();

        /* =====================================
           COVER IMAGE
        ====================================== */

        $coverName = '';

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

            /* =====================================
   COVER SIZE
===================================== */

$maxCover =
5 * 1024 * 1024;

if(
    $_FILES['cover_image']['size']
    > $maxCover
)
{

    $_SESSION['error'] =

    'Ukuran cover maksimal 5MB';

    header(
    'Location: ' .
    base_url('ebook/create')
    );

    exit;

}

            $allowedImage = [

                'jpg',
                'jpeg',
                'png',
                'webp'

            ];

            if(
                in_array(
                $coverExt,
                $allowedImage
                )
            )
            {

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

        }

        /* =====================================
           PDF FILE
        ====================================== */

        $pdfName = '';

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

               /* =====================================
   PDF SIZE
===================================== */

$maxPdf =
20 * 1024 * 1024;

if(
    $_FILES['file_pdf']['size']
    > $maxPdf
)
{

    $_SESSION['error'] =

    'Ukuran PDF maksimal 20MB';

    header(
    'Location: ' .
    base_url('ebook/create')
    );

    exit;

}

/* =====================================
   PDF FORMAT
===================================== */

if($pdfExt != 'pdf')
{

    $_SESSION['error'] =

    'Format ebook harus PDF';

    header(
    'Location: ' .
    base_url('ebook/create')
    );

    exit;

}

/* =====================================
   UPLOAD PDF
===================================== */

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
           INSERT
        ====================================== */

        $query =
        $this->db->prepare(

            "INSERT INTO ebooks
            (
                category_id,
                title,
                author,
                description,
                cover_image,
                file_pdf,
                access_type,
                status,
                total_views,
                total_downloads,
                created_by,
                created_at
            )

            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, ?, 0, 0, ?, NOW()
            )"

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

            $_SESSION['user_id']

        ]);

        /* =====================================
   NOTIF USER
===================================== */

$ebookId =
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

    ':message' => $_POST['title'] .
    ' telah dipublish',

    ':link'    =>
    'ebook/detail/' . $ebookId,

    ':type'    => 'ebook'

]);

$_SESSION['success'] =

'Ebook berhasil ditambahkan';

        activityLog(
            'Tambah Ebook'
        );

        header(
        'Location: ' .
        base_url('ebook')
        );

        exit;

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
            ON ec.id = e.category_id

            WHERE e.id=?"

        );

        $query->execute([$id]);

        $ebook =
        $query->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/ebook/detail.php';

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

    /* =====================================
       EDIT
    ====================================== */

    public function edit($id)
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

        $categories =
        $this->db->query(

            "SELECT *

            FROM ebook_categories

            ORDER BY category_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/ebook/edit.php';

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
           GET FILE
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

        $coverPath =

        __DIR__ .
        '/../../public/uploads/ebook_cover/' .
        $ebook['cover_image'];

        if(file_exists($coverPath))
        {

            unlink($coverPath);

        }

        /* =====================================
           DELETE PDF
        ====================================== */

        $pdfPath =

        __DIR__ .
        '/../../public/uploads/ebooks/' .
        $ebook['file_pdf'];

        if(file_exists($pdfPath))
        {

            unlink($pdfPath);

        }

        /* =====================================
           DELETE DB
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
        base_url('ebook')
        );

        exit;

    }

}