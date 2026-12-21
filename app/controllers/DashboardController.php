<?php

class DashboardController extends Controller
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

    /* =====================================
       DASHBOARD
    ====================================== */

    public function index()
    {

        /* =====================================
           TITLE
        ====================================== */

        $title = 'Dashboard';

        /* =====================================
           TOTAL USERS
        ====================================== */

        $totalUsers =
        $this->db->query(

            "SELECT COUNT(*) total
             FROM users"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL EBOOK
        ====================================== */

        $totalEbooks =
        $this->db->query(

            "SELECT COUNT(*) total
             FROM ebooks"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL DOKUMEN HUKUM
        ====================================== */

        $totalDocuments =
        $this->db->query(

            "SELECT COUNT(*) total
             FROM legal_documents"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL KATEGORI HUKUM
        ====================================== */

        $totalCategories =
        $this->db->query(

            "SELECT COUNT(*) total
             FROM legal_categories"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL KATEGORI EBOOK
        ====================================== */

        $totalEbookCategories =
        $this->db->query(

            "SELECT COUNT(*) total
             FROM ebook_categories"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL DOWNLOAD
        ====================================== */

        $totalDownloads =
        $this->db->query(

            "SELECT
             SUM(total_downloads) total
             FROM legal_documents"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL VIEW
        ====================================== */

        $totalViews =
        $this->db->query(

            "SELECT
             SUM(total_views) total
             FROM legal_documents"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           TOTAL LOGIN
        ====================================== */

        $totalLogin =
        $this->db->query(

            "SELECT COUNT(*) total

             FROM activity_logs

             WHERE activity
             LIKE '%Login%'"

        )->fetch(PDO::FETCH_ASSOC)['total'] ?? 0;

        /* =====================================
           ACTIVITY LOGS
        ====================================== */

        $activityQuery =
        $this->db->query(

            "SELECT

            al.*,
            u.fullname,
            u.username

            FROM activity_logs al

            LEFT JOIN users u
            ON u.id = al.user_id

            ORDER BY al.id DESC

            LIMIT 5"

        );

        $activityLogs =
        $activityQuery->fetchAll(
            PDO::FETCH_ASSOC
        );

        /* =====================================
           LOAD VIEW
        ====================================== */

        require_once __DIR__ .
        '/../views/dashboard/index.php';

    }

}