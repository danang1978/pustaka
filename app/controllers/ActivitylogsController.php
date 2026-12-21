<?php

class ActivitylogsController extends Controller {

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

    /* =====================================
       INDEX
    ====================================== */

    public function index()
{

    /* =====================================
       PAGINATION
    ====================================== */

    $limit = 20;

    $page = isset($_GET['page'])
    ? (int)$_GET['page']
    : 1;

    if($page < 1)
    {

        $page = 1;

    }

    $offset =
    ($page - 1) * $limit;

    /* =====================================
       TOTAL DATA
    ====================================== */

    $totalQuery =
    $this->db->query(

        "SELECT COUNT(*) as total
         FROM activity_logs"

    );

    $totalData =
    $totalQuery->fetch(
        PDO::FETCH_ASSOC
    )['total'];

    $totalPages =
    ceil($totalData / $limit);

    /* =====================================
       GET DATA
    ====================================== */

    $query =
    $this->db->prepare(

        "SELECT

        al.*,
        u.fullname

        FROM activity_logs al

        LEFT JOIN users u
        ON u.id=al.user_id

        ORDER BY al.id DESC

        LIMIT $limit OFFSET $offset"

    );

    $query->execute();

    $logs =
    $query->fetchAll(PDO::FETCH_ASSOC);

    require_once __DIR__ .
    '/../views/dashboard/activitylogs/index.php';

}

}