<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(E_ALL);

session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'domain' => '',
    'secure' => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax'
]);

session_start();
/* =====================================
   SESSION TIMEOUT
===================================== */

$timeout = 1800;
/*
1800 detik = 30 menit
900 = 15 menit
300 = 5 menit
*/

if(isset($_SESSION['last_activity']))
{

    $inactiveTime =

    time() -
    $_SESSION['last_activity'];

    if($inactiveTime > $timeout)
    {

        session_unset();

        session_destroy();

        header(
        'Location: auth/login'
        );

        exit;

    }

}

/* UPDATE LAST ACTIVITY */

$_SESSION['last_activity'] =
time();

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/helpers/security_helper.php';
require_once __DIR__ . '/../app/helpers/menu_helper.php';
require_once __DIR__ . '/../app/helpers/log_helper.php';
require_once __DIR__ . '/../app/helpers/mail_helper.php';

spl_autoload_register(function($class){

    $paths = [

        __DIR__ . '/../app/core/',
        __DIR__ . '/../app/controllers/',
        __DIR__ . '/../app/models/'

    ];

    foreach($paths as $path)
    {
        $file = $path . $class . '.php';

        if(file_exists($file))
        {
            require_once $file;
        }
    }

});

$app = new App();