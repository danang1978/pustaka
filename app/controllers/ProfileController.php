<?php

class ProfileController extends Controller
{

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
       PROFILE
    ========================= */

    public function index()
    {

        $query =
        $this->db->prepare(

            "SELECT *

            FROM users

            WHERE id=?"

        );

        $query->execute([

            $_SESSION['user_id']

        ]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        require_once __DIR__ .
        '/../views/dashboard/profile/index.php';

    }

    /* =========================
       UPDATE PROFILE
    ========================= */

    public function update()
    {

        verifyCsrf();

        $fullname =
        htmlspecialchars(
        $_POST['fullname']
        );

        $photo =
        $_SESSION['photo'];

        /* =========================
           UPLOAD FOTO
        ========================= */

        if(
            isset($_FILES['photo'])
            &&
            $_FILES['photo']['name']
        )
        {

            $ext =
            strtolower(

                pathinfo(

                    $_FILES['photo']['name'],

                    PATHINFO_EXTENSION

                )

            );

            $allowed =
            ['jpg','jpeg','png','webp'];

            if(in_array($ext,$allowed))
            {

                $photo =
                time() .
                '.' .
                $ext;

                move_uploaded_file(

                    $_FILES['photo']['tmp_name'],

                    __DIR__ .
                    '/../../public/uploads/users/' .
                    $photo

                );

            }

        }

        /* =========================
           UPDATE USER
        ========================= */

        $update =
        $this->db->prepare(

            "UPDATE users

            SET
            fullname=?,
            photo=?

            WHERE id=?"

        );

        $update->execute([

            $fullname,
            $photo,
            $_SESSION['user_id']

        ]);

        $_SESSION['fullname'] =
        $fullname;

        $_SESSION['photo'] =
        $photo;

        header(
        'Location: ' .
        base_url('profile')
        );

        exit;

    }

    /* =========================
       CHANGE PASSWORD
    ========================= */

    public function changePassword()
    {

        verifyCsrf();

        $oldPassword =
        $_POST['old_password'];

        $newPassword =
        $_POST['new_password'];

        $query =
        $this->db->prepare(

            "SELECT password

            FROM users

            WHERE id=?"

        );

        $query->execute([

            $_SESSION['user_id']

        ]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        if(
            !password_verify(
            $oldPassword,
            $user['password']
            )
        )
        {

            $_SESSION['error'] =
            'Password lama salah';

            header(
            'Location: ' .
            base_url('profile')
            );

            exit;

        }

        $passwordHash =
        password_hash(
        $newPassword,
        PASSWORD_DEFAULT
        );

        $update =
        $this->db->prepare(

            "UPDATE users

            SET password=?

            WHERE id=?"

        );

        $update->execute([

            $passwordHash,
            $_SESSION['user_id']

        ]);

        $_SESSION['success'] =
        'Password berhasil diubah';

        header(
        'Location: ' .
        base_url('profile')
        );

        exit;

    }

}