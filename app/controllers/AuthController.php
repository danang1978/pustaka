<?php

require_once __DIR__ .
'/../helpers/mail_helper.php';

class AuthController extends Controller {

    private $db;

    public function __construct()
    {

        $database =
        new Database();

        $this->db =
        $database->connect();

        /* =====================================
           AUTO LOGIN REMEMBER TOKEN
        ====================================== */

        if(
            !isset($_SESSION['login'])
            &&
            isset($_COOKIE['remember_token'])
        )
        {

            $token =
            $_COOKIE['remember_token'];

            $query =
            $this->db->prepare(

                "SELECT

                users.*,
                roles.role_name

                FROM users

                LEFT JOIN roles
                ON roles.id = users.role_id

                WHERE remember_token=?

                LIMIT 1"

            );

            $query->execute([$token]);

            $user =
            $query->fetch(PDO::FETCH_ASSOC);

            if($user)
            {

                session_regenerate_id(true);

                $_SESSION['login'] = true;

                $_SESSION['user_id'] =
                $user['id'];

                $_SESSION['role_id'] =
                $user['role_id'];

                $_SESSION['role_name'] =
                $user['role_name'];

                $_SESSION['fullname'] =
                $user['fullname'];

                $_SESSION['username'] =
                $user['username'];

                $_SESSION['email'] =
                $user['email'];

                $_SESSION['photo'] =
                $user['photo'];

                $_SESSION['status'] =
                $user['status'];

                $_SESSION['remember'] =
                true;

                $_SESSION['login_time'] =
                date('Y-m-d H:i:s');

                $_SESSION['last_activity'] =
                time();

                $_SESSION['csrf_token'] =
                bin2hex(
                random_bytes(32)
                );

            }

        }

    }

    /* =====================================
       DEFAULT AUTH
    ====================================== */

    public function index()
    {

        header(
        'Location: ' .
        base_url('auth/login')
        );

        exit;

    }

    /* =====================================
       LOGIN PAGE
    ====================================== */

    public function login()
    {

        require_once __DIR__ .
        '/../views/auth/login.php';

    }

    /* =====================================
       REGISTER PAGE
    ====================================== */

    public function register()
    {

        require_once __DIR__ .
        '/../views/auth/register.php';

    }

    /* =====================================
       PROCESS LOGIN
    ====================================== */

    public function processLogin()
    {

        if($_SERVER['REQUEST_METHOD'] != 'POST')
        {

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        verifyCsrf();

        /* =====================================
           VALIDASI CLOUDFLARE TURNSTILE
        ====================================== */

        if (!verifyTurnstile()) {
            $_SESSION['error'] = 'Verifikasi keamanan Cloudflare gagal. Silakan coba lagi.';
            header('Location: ' . base_url('auth/login'));
            exit;
        }

        /* =====================================
           INPUT
        ====================================== */

        $username =
        htmlspecialchars(
        trim($_POST['username'])
        );

        /* FILTER USERNAME */

        $username =
        preg_replace(
        '/[^a-zA-Z0-9_@.-]/',
        '',
        $username
        );

        $password =
        trim($_POST['password']);

        /* =====================================
           VALIDASI
        ====================================== */

        if(
            empty($username)
            ||
            empty($password)
        )
        {

            $_SESSION['error'] =
            'Username dan password wajib diisi';

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =====================================
           GET USER
        ====================================== */

        $query =
        $this->db->prepare(

            "SELECT

            users.*,
            roles.role_name

            FROM users

            LEFT JOIN roles
            ON roles.id = users.role_id

            WHERE
            users.username=?
            OR users.email=?

            LIMIT 1"

        );

        $query->execute([

            $username,
            $username

        ]);

        $user =
        $query->fetch(PDO::FETCH_ASSOC);

        /* =====================================
           USER NOT FOUND
        ====================================== */

        if(!$user)
        {

            $_SESSION['error'] =
            'Username atau email tidak ditemukan';

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =====================================
           STATUS USER
        ====================================== */

        if($user['status'] != 'active')
        {

            $_SESSION['error'] =
            'Akun belum aktif';

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =====================================
           PASSWORD VERIFY
        ====================================== */

        if(
            !password_verify(
            $password,
            $user['password']
            )
        )
        {

            $_SESSION['error'] =
            'Password salah';

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }

        /* =====================================
           REGENERATE SESSION
        ====================================== */

        session_regenerate_id(true);

        /* =====================================
           SESSION LOGIN
        ====================================== */

        $_SESSION['login'] = true;

        $_SESSION['user_id'] =
        $user['id'];

        $_SESSION['role_id'] =
        $user['role_id'];

        $_SESSION['role_name'] =
        $user['role_name'];

        $_SESSION['fullname'] =
        $user['fullname'];

        $_SESSION['username'] =
        $user['username'];

        $_SESSION['email'] =
        $user['email'];

        $_SESSION['photo'] =
        $user['photo'];

        $_SESSION['status'] =
        $user['status'];

        $_SESSION['remember'] =
        isset($_POST['remember'])
        ? true
        : false;

        $_SESSION['login_time'] =
        date('Y-m-d H:i:s');

        $_SESSION['last_activity'] =
        time();

        $_SESSION['csrf_token'] =
        bin2hex(
        random_bytes(32)
        );

        /* =====================================
           UPDATE LAST LOGIN
        ====================================== */

        $updateLogin =
        $this->db->prepare(

            "UPDATE users

            SET last_login=NOW()

            WHERE id=?"

        );

        $updateLogin->execute([

            $user['id']

        ]);

        /* =====================================
           REMEMBER TOKEN
        ====================================== */

        if(isset($_POST['remember']))
        {

            $rememberToken =
            bin2hex(
            random_bytes(32)
            );

            $saveToken =
            $this->db->prepare(

                "UPDATE users

                SET remember_token=?

                WHERE id=?"

            );

            $saveToken->execute([

                $rememberToken,

                $user['id']

            ]);

            setcookie(

                'remember_token',

                $rememberToken,

                time() +
                (86400 * 30),

                "/",

                "",

                false,

                true

            );

        }

        /* =====================================
           ACTIVITY LOG
        ====================================== */

        activityLog(
            'Login Sistem'
        );

        $_SESSION['success'] =
        'Login berhasil';

        header(
        'Location: ' .
        base_url('dashboard')
        );

        exit;

    }



    /* =====================================
       PROCESS REGISTER
    ====================================== */

    public function processRegister()
    {

        if($_SERVER['REQUEST_METHOD'] != 'POST')
        {

            header(
            'Location: ' .
            base_url('auth/register')
            );

            exit;

        }

        verifyCsrf();

        /* =====================================
           VALIDASI CLOUDFLARE TURNSTILE
        ====================================== */

        if (!verifyTurnstile()) {
            $_SESSION['error'] = 'Verifikasi keamanan Cloudflare gagal. Silakan coba lagi.';
            header('Location: ' . base_url('auth/register'));
            exit;
        }

        /* =====================================
           INPUT
        ====================================== */

        $fullname =
        htmlspecialchars(
        trim($_POST['fullname'])
        );

        $username =
        htmlspecialchars(
        trim($_POST['username'])
        );

        $email =
        htmlspecialchars(
        trim($_POST['email'])
        );

        $password =
        trim($_POST['password']);

        /* =====================================
           VALIDASI
        ====================================== */

        if(
            empty($fullname)
            ||
            empty($username)
            ||
            empty($email)
            ||
            empty($password)
        )
        {

            $_SESSION['error'] =
            'Semua field wajib diisi';

            header(
            'Location: ' .
            base_url('auth/register')
            );

            exit;

        }

        /* =====================================
           VALIDASI EMAIL
        ====================================== */

        if(
            !filter_var(
            $email,
            FILTER_VALIDATE_EMAIL
            )
        )
        {

            $_SESSION['error'] =
            'Format email tidak valid';

            header(
            'Location: ' .
            base_url('auth/register')
            );

            exit;

        }

      /* =====================================
VALIDASI PASSWORD
===================================== */

/* MINIMAL 6 KARAKTER */

if(strlen($password) < 6)
{

    $_SESSION['error'] =
    'Password minimal 6 karakter';

    header(
    'Location: ' .
    base_url('auth/register')
    );

    exit;

}

/* HURUF */

if(
    !preg_match(
    '/[A-Za-z]/',
    $password
    )
)
{

    $_SESSION['error'] =
    'Password wajib mengandung huruf';

    header(
    'Location: ' .
    base_url('auth/register')
    );

    exit;

}

/* ANGKA */

if(
    !preg_match(
    '/[0-9]/',
    $password
    )
)
{

    $_SESSION['error'] =
    'Password wajib mengandung angka';

    header(
    'Location: ' .
    base_url('auth/register')
    );

    exit;

}

/* SIMBOL */

if(
    !preg_match(
    '/[\W]/',
    $password
    )
)
{

    $_SESSION['error'] =
    'Password wajib mengandung simbol';

    header(
    'Location: ' .
    base_url('auth/register')
    );

    exit;

}

        /* =====================================
           CHECK USER
        ====================================== */

        $check =
        $this->db->prepare(

            "SELECT id

            FROM users

            WHERE
            username=?
            OR email=?"

        );

        $check->execute([

            $username,
            $email

        ]);

        if($check->rowCount() > 0)
        {

            $_SESSION['error'] =
            'Username atau email sudah digunakan';

            header(
            'Location: ' .
            base_url('auth/register')
            );

            exit;

        }

        /* =====================================
           HASH PASSWORD
        ====================================== */

        $passwordHash =
        password_hash(

            $password,

            PASSWORD_DEFAULT

        );

        try{

            /* =====================================
               INSERT USER
            ====================================== */

            $query =
            $this->db->prepare(

                "INSERT INTO users
                (
                    role_id,
                    fullname,
                    username,
                    email,
                    password,
                    status,
                    created_at
                )

                VALUES
                (
                    4,
                    ?,
                    ?,
                    ?,
                    ?,
                    'inactive',
                    NOW()
                )"

            );

            $insert =
            $query->execute([

                $fullname,

                $username,

                $email,

                $passwordHash

            ]);

            if(!$insert)
            {

                $_SESSION['error'] =
                'Registrasi gagal';

                header(
                'Location: ' .
                base_url('auth/register')
                );

                exit;

            }

            /* =====================================
   NOTIFIKASI ADMIN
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
        created_at
    )

    VALUES
    (
        :role,
        :title,
        :message,
        :link,
        :type,
        NOW()
    )"

);

$notif->execute([

    ':role'    => 'admin',

    ':title'   => 'User Baru',

    ':message' => $fullname . ' baru saja mendaftar',

    ':link'    => 'user',

    ':type'    => 'user'

]);

$notif2 =
$this->db->prepare(

    "INSERT INTO notifications
    (
        role_target,
        title,
        message,
        link,
        type,
        created_at
    )

    VALUES
    (
        :role,
        :title,
        :message,
        :link,
        :type,
        NOW()
    )"

);

$notif2->execute([

    ':role'    => 'superadmin',

    ':title'   => 'User Baru',

    ':message' => $fullname . ' baru saja mendaftar',

    ':link'    => 'user',

    ':type'    => 'user'

]);

            /* =====================================
               ACTIVITY LOG
            ====================================== */

            activityLog(
                'Registrasi User Baru'
            );

            /* =====================================
               SEND EMAIL
            ====================================== */

            if(function_exists('sendMail'))
            {

                $subject =
                'Registrasi Berhasil - E-Library';

                $message = '

                <div style="
                font-family:Arial;
                padding:20px;
                background:#f8fafc;
                ">

                <h2 style="
                color:#dc2626;
                ">

                Registrasi Berhasil

                </h2>

                <p>
                Halo <b>' . $fullname . '</b>,
                </p>

                <p>

                Akun Anda berhasil didaftarkan
                di sistem E-Library.

                </p>

                <p>

                Silakan menunggu aktivasi admin.

                </p>

                <hr>

                <p style="
                font-size:13px;
                color:#666;
                ">

                E-Library Management System

                </p>

                </div>

                ';

                $send =
                sendMail(

                    $email,

                    $subject,

                    $message

                );

                if(!$send)
                {

                    $_SESSION['warning'] =
                    'Registrasi berhasil tetapi email gagal dikirim';

                }

            }

            /* =====================================
               SUCCESS
            ====================================== */

            $_SESSION['success'] =
            'Registrasi berhasil';

            header(
            'Location: ' .
            base_url('auth/login')
            );

            exit;

        }
        catch(Exception $e)
        {

            $_SESSION['error'] =

            'Terjadi kesalahan:
            ' .

            $e->getMessage();

            header(
            'Location: ' .
            base_url('auth/register')
            );

            exit;

        }

    }

    /* =====================================
       LOGOUT
    ====================================== */

    public function logout()
    {

        activityLog(
            'Logout Sistem'
        );

        /* =====================================
           CLEAR TOKEN
        ====================================== */

        if(isset($_SESSION['user_id']))
        {

            $clearToken =
            $this->db->prepare(

                "UPDATE users

                SET remember_token=NULL

                WHERE id=?"

            );

            $clearToken->execute([

                $_SESSION['user_id']

            ]);

        }

        /* =====================================
           DESTROY SESSION
        ====================================== */

        $_SESSION = [];

        session_unset();

        session_destroy();

        /* =====================================
           DELETE COOKIE
        ====================================== */

        setcookie(

            'remember_token',

            '',

            time() - 3600,

            "/"

        );

        /* =====================================
           REDIRECT
        ====================================== */

       if(!isset($_SESSION['login']))
{

    header(
    'Location: ' .
    base_url()
    );

    exit;

}

    }

    /* =====================================
FORGOT PASSWORD
===================================== */

public function forgot()
{

    require_once __DIR__ .
    '/../views/auth/forgot.php';

}

/* =====================================
SEND RESET OTP
===================================== */

public function sendReset()
{

    $email =
    trim($_POST['email']);

    /* =====================================
       CHECK USER
    ===================================== */

    if(
    !filter_var(
    $email,
    FILTER_VALIDATE_EMAIL
    )
)
{

    $_SESSION['error'] =
    'Format email tidak valid';

    header(
    'Location: ' .
    base_url('auth/forgot')
    );

    exit;

}

    $query =
    $this->db->prepare(

        "SELECT *

        FROM users

        WHERE email=?"

    );

    $query->execute([$email]);

    $user =
    $query->fetch(PDO::FETCH_ASSOC);

    if(!$user)
    {

        $_SESSION['error'] =
        'Email tidak ditemukan';

        header(
        'Location: ' .
        base_url('auth/forgot')
        );

        exit;

    }

    /* =====================================
       OTP
    ===================================== */

    $otp =
    rand(100000,999999);

    $expired =
    date(
        'Y-m-d H:i:s',
        strtotime('+15 minutes')
    );

    /* =====================================
       DELETE OLD
    ===================================== */

    $delete =
    $this->db->prepare(

        "DELETE FROM password_resets

        WHERE email=?"

    );

    $delete->execute([$email]);

    /* =====================================
       INSERT OTP
    ===================================== */

    $insert =
    $this->db->prepare(

        "INSERT INTO password_resets
        (
            email,
            otp_code,
            expired_at
        )

        VALUES
        (
            ?, ?, ?
        )"

    );

    $insert->execute([

        $email,
        $otp,
        $expired

    ]);

    /* =====================================
       SEND EMAIL
    ===================================== */

    $subject =
    'Reset Password';

    $message = "

    <h2>Reset Password</h2>

    <p>Kode OTP reset password:</p>

    <h1>$otp</h1>

    <p>Berlaku 15 menit.</p>

    ";

    sendMail(
        $email,
        $subject,
        $message
    );

    $_SESSION['reset_email'] =
    $email;

    $_SESSION['success'] =
    'Kode OTP berhasil dikirim';

    header(
    'Location: ' .
    base_url('auth/reset')
    );

    exit;

}

/* =====================================
FORM RESET
===================================== */

public function reset()
{

    require_once __DIR__ .
    '/../views/auth/reset.php';

}



/* =====================================
UPDATE PASSWORD
===================================== */

public function updatePassword()
{

    $email =
    $_SESSION['reset_email']
    ?? '';

    $otp =
    trim($_POST['otp']);

    $newPassword =
    trim($_POST['password']);

    /* =====================================
       VALIDASI PASSWORD
    ===================================== */

    /* MINIMAL 6 KARAKTER */

    if(
        strlen($newPassword) < 6
    )
    {

        $_SESSION['error'] =
        'Password minimal 6 karakter';

        header(
        'Location: ' .
        base_url('auth/reset')
        );

        exit;

    }

    /* WAJIB HURUF */

    if(
        !preg_match(
        '/[A-Za-z]/',
        $newPassword
        )
    )
    {

        $_SESSION['error'] =
        'Password wajib mengandung huruf';

        header(
        'Location: ' .
        base_url('auth/reset')
        );

        exit;

    }

    /* WAJIB ANGKA */

    if(
        !preg_match(
        '/[0-9]/',
        $newPassword
        )
    )
    {

        $_SESSION['error'] =
        'Password wajib mengandung angka';

        header(
        'Location: ' .
        base_url('auth/reset')
        );

        exit;

    }

    /* WAJIB SIMBOL */

    if(
        !preg_match(
        '/[\W]/',
        $newPassword
        )
    )
    {

        $_SESSION['error'] =
        'Password wajib mengandung simbol';

        header(
        'Location: ' .
        base_url('auth/reset')
        );

        exit;

    }

    /* =====================================
       HASH PASSWORD
    ===================================== */

    $password =
    password_hash(

        $newPassword,

        PASSWORD_DEFAULT

    );

    /* =====================================
       CHECK OTP
    ===================================== */

    $query =
    $this->db->prepare(

        "SELECT *

        FROM password_resets

        WHERE email=?
        AND otp_code=?
        AND expired_at >= NOW()"

    );

    $query->execute([

        $email,
        $otp

    ]);

    $check =
    $query->fetch(PDO::FETCH_ASSOC);

    /* OTP SALAH */

    if(!$check)
    {

        $_SESSION['error'] =
        'OTP tidak valid atau sudah expired';

        header(
        'Location: ' .
        base_url('auth/reset')
        );

        exit;

    }

    /* =====================================
       UPDATE PASSWORD
    ===================================== */

    $update =
    $this->db->prepare(

        "UPDATE users

        SET password=?

        WHERE email=?"

    );

    $update->execute([

        $password,
        $email

    ]);

    /* =====================================
       HAPUS OTP
    ===================================== */

    $delete =
    $this->db->prepare(

        "DELETE FROM password_resets

        WHERE email=?"

    );

    $delete->execute([$email]);

    /* =====================================
       HAPUS SESSION
    ===================================== */

    unset($_SESSION['reset_email']);

    /* =====================================
       SUCCESS
    ===================================== */

    $_SESSION['success'] =
    'Password berhasil diubah';

    header(
    'Location: ' .
    base_url('auth/login')
    );

    exit;

}

}