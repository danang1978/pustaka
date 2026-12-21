<?php

class UserController extends Controller {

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
       LIST USER
    ========================= */

    public function index()
    {

        $query =
        $this->db->query(

            "SELECT

            u.*,
            r.role_name

            FROM users u

            LEFT JOIN roles r
            ON r.id = u.role_id

            ORDER BY u.id DESC"

        );

        $users =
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
        '/../views/dashboard/users/index.php';

    }

    /* =========================
       CREATE FORM
    ========================= */

    public function create()
    {

        $roles =
        $this->db->query(

            "SELECT *
            FROM roles
            ORDER BY role_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/users/create.php';

    }

    /* =========================
       STORE USER
    ========================= */

    public function store()
    {

        verifyCsrf();

        $fullname =
        htmlspecialchars(
            $_POST['fullname']
        );

        $username =
        htmlspecialchars(
            $_POST['username']
        );

        $email =
        htmlspecialchars(
            $_POST['email']
        );

        $password =
        password_hash(

            $_POST['password'],

            PASSWORD_DEFAULT

        );

        $role_id =
        $_POST['role_id'];

        $status =
        $_POST['status'];

        $photo = '';

        /* =========================
           UPLOAD PHOTO
        ========================= */

        if(
            isset($_FILES['photo'])
            &&
            $_FILES['photo']['name']
        )
        {

            $file =
            $_FILES['photo'];

            $extension =
            pathinfo(

                $file['name'],

                PATHINFO_EXTENSION

            );

            $photo =
            time() . '.' . $extension;

            move_uploaded_file(

                $file['tmp_name'],

                __DIR__ .
                '/../../public/uploads/users/' .
                $photo

            );

        }

        /* =========================
           INSERT DATABASE
        ========================= */

        $query =
        $this->db->prepare(

            "INSERT INTO users
            (
                role_id,
                fullname,
                username,
                email,
                password,
                photo,
                status,
                created_at
            )

            VALUES
            (
                ?, ?, ?, ?, ?, ?, ?, NOW()
            )"

        );

        $query->execute([

            $role_id,
            $fullname,
            $username,
            $email,
            $password,
            $photo,
            $status

        ]);

        activityLog(
            'Tambah User'
        );

        header('Location: ' .
        base_url('user'));

    }

    /* =========================
       DETAIL USER
    ========================= */

    public function detail($id)
    {

        $query =
        $this->db->prepare(

            "SELECT

            u.*,
            r.role_name

            FROM users u

            LEFT JOIN roles r
            ON r.id = u.role_id

            WHERE u.id=?"

        );

        $query->execute([$id]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/users/detail.php';

    }

    /* =========================
       EDIT FORM
    ========================= */

    public function edit($id)
    {

        $query =
        $this->db->prepare(

            "SELECT

            u.*,
            r.role_name

            FROM users u

            LEFT JOIN roles r
            ON r.id = u.role_id

            WHERE u.id=?"

        );

        $query->execute([$id]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        $roles =
        $this->db->query(

            "SELECT *
            FROM roles
            ORDER BY role_name ASC"

        )->fetchAll(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/users/edit.php';

    }

    /* =========================
       UPDATE USER
    ========================= */

    public function update($id)
    {

        verifyCsrf();

        $fullname =
        htmlspecialchars(
            $_POST['fullname']
        );

        $username =
        htmlspecialchars(
            $_POST['username']
        );

        $email =
        htmlspecialchars(
            $_POST['email']
        );

        $role_id =
        $_POST['role_id'];

        $status =
        $_POST['status'];

        /* =========================
           OLD PHOTO
        ========================= */

        $oldQuery =
        $this->db->prepare(

            "SELECT photo
            FROM users
            WHERE id=?"

        );

        $oldQuery->execute([$id]);

        $old =
        $oldQuery->fetch(PDO::FETCH_ASSOC);

        $photo =
        $old['photo'];

        /* =========================
           UPLOAD PHOTO BARU
        ========================= */

        if(
            isset($_FILES['photo'])
            &&
            $_FILES['photo']['name']
        )
        {

            $file =
            $_FILES['photo'];

            $extension =
            pathinfo(

                $file['name'],

                PATHINFO_EXTENSION

            );

            $photo =
            time() . '.' . $extension;

            move_uploaded_file(

                $file['tmp_name'],

                __DIR__ .
                '/../../public/uploads/users/' .
                $photo

            );

        }

        /* =========================
           UPDATE PASSWORD
        ========================= */

        if(!empty($_POST['password']))
        {

            $password =
            password_hash(

                $_POST['password'],

                PASSWORD_DEFAULT

            );

            $query =
            $this->db->prepare(

                "UPDATE users

                SET

                role_id=?,
                fullname=?,
                username=?,
                email=?,
                password=?,
                photo=?,
                status=?

                WHERE id=?"

            );

            $query->execute([

                $role_id,
                $fullname,
                $username,
                $email,
                $password,
                $photo,
                $status,
                $id

            ]);

        }
        else
        {

            $query =
            $this->db->prepare(

                "UPDATE users

                SET

                role_id=?,
                fullname=?,
                username=?,
                email=?,
                photo=?,
                status=?

                WHERE id=?"

            );

            $query->execute([

                $role_id,
                $fullname,
                $username,
                $email,
                $photo,
                $status,
                $id

            ]);

        }

        activityLog(
            'Edit User'
        );

        header('Location: ' .
        base_url('user'));

    }

    /* =========================
       DELETE USER
    ========================= */

    public function delete($id)
    {

        $query =
        $this->db->prepare(

            "SELECT photo
            FROM users
            WHERE id=?"

        );

        $query->execute([$id]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =========================
           HAPUS PHOTO
        ========================= */

        if(
            $user['photo']
            &&
            file_exists(

                __DIR__ .
                '/../../public/uploads/users/' .
                $user['photo']

            )
        )
        {

            unlink(

                __DIR__ .
                '/../../public/uploads/users/' .
                $user['photo']

            );

        }

        /* =========================
           DELETE DATABASE
        ========================= */

        $delete =
        $this->db->prepare(

            "DELETE
            FROM users
            WHERE id=?"

        );

        $delete->execute([$id]);

        activityLog(
            'Hapus User'
        );

        header('Location: ' .
        base_url('user'));

    }

    public function activate($id)
{

    /* =====================================
       GET USER
    ====================================== */

    $query =
    $this->db->prepare(

        "SELECT *

        FROM users

        WHERE id=?"

    );

    $query->execute([$id]);

    $user =
    $query->fetch(PDO::FETCH_ASSOC);

    /* =====================================
       USER NOT FOUND
    ====================================== */

    if(!$user)
    {

        $_SESSION['error'] =
        'User tidak ditemukan';

        header(
        'Location: ' .
        base_url('users')
        );

        exit;

    }

    /* =====================================
       UPDATE STATUS
    ====================================== */

    $update =
    $this->db->prepare(

        "UPDATE users

        SET status='active'

        WHERE id=?"

    );

    $update->execute([$id]);

    /* =====================================
       ACTIVITY LOG
    ====================================== */

    activityLog(

        'Mengaktifkan user: ' .
        $user['fullname']

    );

    /* =====================================
       SEND EMAIL
    ====================================== */

    if(function_exists('sendMail'))
    {

        $subject =
        'Akun E-Library Sudah Aktif';

        $message = '

        <div style="
        font-family:Arial;
        background:#f8fafc;
        padding:30px;
        ">

        <div style="
        background:#ffffff;
        border-radius:16px;
        padding:25px;
        border:1px solid #e2e8f0;
        ">

        <h2 style="
        color:#16a34a;
        margin-bottom:15px;
        ">

        Akun Anda Sudah Aktif

        </h2>

        <p>
        Halo <b>' .
        $user['fullname'] .
        '</b>,
        </p>

        <p>

        Admin telah mengaktifkan akun
        E-Library Anda.

        </p>

        <div style="
        background:#f1f5f9;
        padding:15px;
        border-radius:12px;
        margin-top:20px;
        margin-bottom:20px;
        ">

        <table>

        <tr>

            <td width="100">
            Username
            </td>

            <td width="20">
            :
            </td>

            <td>
            <b>' .
            $user['username'] .
            '</b>
            </td>

        </tr>

        <tr>

            <td>
            Email
            </td>

            <td>
            :
            </td>

            <td>
            <b>' .
            $user['email'] .
            '</b>
            </td>

        </tr>

        </table>

        </div>

        <p>

        Silakan login ke sistem
        menggunakan akun Anda.

        </p>

        <a

        href="' .
        base_url('auth/login') .
        '"

        style="
        display:inline-block;
        background:#dc2626;
        color:#fff;
        padding:12px 20px;
        text-decoration:none;
        border-radius:10px;
        margin-top:10px;
        ">

        Login Sekarang

        </a>

        <hr style="
        margin-top:30px;
        ">

        <p style="
        font-size:12px;
        color:#64748b;
        ">

        E-Library Management System

        </p>

        </div>

        </div>

        ';

        $send =
        sendMail(

            $user['email'],

            $subject,

            $message

        );

        if(!$send)
        {

            $_SESSION['warning'] =
            'User aktif tetapi email gagal dikirim';

        }

    }

    /* =====================================
       SUCCESS
    ====================================== */

    $_SESSION['success'] =
    'User berhasil diaktifkan';

    header(
    'Location: ' .
    base_url('user')
    );

    exit;

}

}