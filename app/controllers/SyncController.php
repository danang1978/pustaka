<?php

require_once __DIR__ . '/../helpers/office_sync_helper.php';

class SyncController extends Controller
{
    public function office()
    {
        if (empty($_SESSION['login'])) {
            header('Location: ' . base_url('auth/login'));
            exit;
        }

        $res = syncOfficeLiterasi([
            'scan_folder'  => true,
            'hide_missing' => true,
        ]);

        if ($res['ok']) {
            $msg = sprintf(
                'Sinkronisasi Office selesai: %d dokumen baru, %d diperbarui, %d file PDF disalin.',
                $res['inserted'] + $res['folder_added'],
                $res['updated'],
                $res['files_copied']
            );
            $_SESSION['success'] = $msg;

            if (function_exists('activityLog')) {
                activityLog($msg);
            }
        } else {
            $_SESSION['error'] = 'Gagal sinkronisasi Office: ' . ($res['error'] ?? 'Unknown error');
        }

        $back = $_SERVER['HTTP_REFERER'] ?? base_url('dashboard');
        header('Location: ' . $back);
        exit;
    }
}
