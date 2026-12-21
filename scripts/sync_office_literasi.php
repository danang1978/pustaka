<?php
/**
 * Sinkronisasi Data & File PDF:
 *   office.pmi-jateng.or.id (literasi_documents) -> pustaka.pmi-jateng.or.id (legal_documents)
 *
 * Cara jalankan manual di server aaPanel:
 *   cd /www/wwwroot/pustaka.pmi-jateng.or.id
 *   sudo -u www php scripts/sync_office_literasi.php
 *
 * Cara jalankan otomatis (Cron Job aaPanel, misal tiap 15 menit):
 *   /www/server/php/84/bin/php /www/wwwroot/pustaka.pmi-jateng.or.id/scripts/sync_office_literasi.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("Forbidden: script ini hanya boleh dijalankan lewat CLI / Cron.\n");
}

$pustakaRoot  = dirname(__DIR__);
$officeRoot   = '/www/wwwroot/office.pmi-jateng.or.id';
$scanFolder   = in_array('--scan-folder', $argv, true);
$hideMissing  = in_array('--hide-missing', $argv, true);

foreach ($argv as $arg) {
    if (strpos($arg, '--office-dir=') === 0) {
        $officeRoot = rtrim(substr($arg, strlen('--office-dir=')), '/');
    }
}

echo "=== SYNC OFFICE LITERASI -> PUSTAKA ===\n";
echo "Waktu       : " . date('Y-m-d H:i:s') . "\n";
echo "Office Root : {$officeRoot}\n";
echo "Pustaka Root: {$pustakaRoot}\n\n";

/* =========================================================
   1. KONEKSI DATABASE PUSTAKA
========================================================= */
$pustakaDbConfig = $pustakaRoot . '/config/database.php';
if (!file_exists($pustakaDbConfig)) {
    fwrite(STDERR, "[ERROR] File tidak ditemukan: {$pustakaDbConfig}\n");
    exit(1);
}
require_once $pustakaDbConfig;

try {
    $pustakaDb = (new Database())->connect();
    $pustakaDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Throwable $e) {
    fwrite(STDERR, "[ERROR] Gagal konek DB Pustaka: " . $e->getMessage() . "\n");
    exit(1);
}

/* =========================================================
   2. KONEKSI DATABASE OFFICE
========================================================= */
$officeDbConfig = $officeRoot . '/app/config/database.php';
if (!file_exists($officeDbConfig)) {
    fwrite(STDERR, "[ERROR] File tidak ditemukan: {$officeDbConfig}\n");
    exit(1);
}

$pdo = null;
require_once $officeDbConfig;
if (!isset($pdo) || !($pdo instanceof PDO)) {
    global $pdo;
}
if (!($pdo instanceof PDO)) {
    fwrite(STDERR, "[ERROR] Objek \$pdo dari Office tidak ditemukan di {$officeDbConfig}\n");
    exit(1);
}
$officeDb = $pdo;
$officeDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

/* =========================================================
   3. SIAPKAN DIREKTORI FILE UPLOAD
========================================================= */
$officeUploadDir  = $officeRoot . '/public/uploads/literasi';
$pustakaUploadDir = $pustakaRoot . '/public/uploads/documents';

if (!is_dir($pustakaUploadDir)) {
    mkdir($pustakaUploadDir, 0775, true);
}

/* =========================================================
   4. AMBIL DATA LITERASI DARI OFFICE
========================================================= */
$stmtOffice = $officeDb->query("SELECT * FROM literasi_documents ORDER BY id ASC");
$rows = $stmtOffice->fetchAll(PDO::FETCH_ASSOC);

echo "Ditemukan " . count($rows) . " dokumen di office.literasi_documents.\n";

/* Cache kategori Pustaka */
$categoryMap = [];
foreach ($pustakaDb->query("SELECT id, category_name FROM legal_categories")->fetchAll(PDO::FETCH_ASSOC) as $cat) {
    $categoryMap[strtolower(trim($cat['category_name']))] = (int)$cat['id'];
}

$stmtInsertCat = $pustakaDb->prepare(
    "INSERT INTO legal_categories (category_name, description, created_at) VALUES (?, ?, NOW())"
);

$stmtFindByFile = $pustakaDb->prepare(
    "SELECT id FROM legal_documents WHERE file_document = ? LIMIT 1"
);

$stmtFindByTitle = $pustakaDb->prepare(
    "SELECT id FROM legal_documents WHERE title = ? AND COALESCE(document_number, '') = ? LIMIT 1"
);

$stmtInsertDoc = $pustakaDb->prepare(
    "INSERT INTO legal_documents
        (category_id, title, document_number, publish_year, description, file_document, document_type, publisher, status, access_type, created_by, created_at, total_views, total_downloads)
     VALUES
        (:category_id, :title, :document_number, :publish_year, :description, :file_document, :document_type, :publisher, 'publish', 'public', 1, :created_at, 0, 0)"
);

$stmtUpdateDoc = $pustakaDb->prepare(
    "UPDATE legal_documents
     SET category_id = :category_id,
         title = :title,
         document_number = :document_number,
         publish_year = :publish_year,
         description = :description,
         file_document = :file_document,
         document_type = :document_type,
         publisher = :publisher
     WHERE id = :id"
);

$inserted   = 0;
$updated    = 0;
$filesCopied = 0;
$filesMissing = 0;

foreach ($rows as $row) {
    $catName = trim((string)($row['category'] ?? 'Umum'));
    if ($catName === '') {
        $catName = 'Umum';
    }
    $catKey = strtolower($catName);

    if (!isset($categoryMap[$catKey])) {
        $stmtInsertCat->execute([$catName, 'Kategori dokumen ' . $catName . ' (sinkronisasi Office)']);
        $categoryMap[$catKey] = (int)$pustakaDb->lastInsertId();
        echo "  [+] Kategori baru dibuat: {$catName}\n";
    }
    $categoryId = $categoryMap[$catKey];

    $title       = trim((string)($row['title'] ?? 'Tanpa Judul'));
    $docNumber   = trim((string)($row['document_number'] ?? ''));
    $publisher   = trim((string)($row['issued_by'] ?? 'PMI Provinsi Jawa Tengah'));
    $description = trim((string)($row['description'] ?? ''));
    $createdAt   = !empty($row['created_at']) ? $row['created_at'] : date('Y-m-d H:i:s');

    $publishYear = date('Y');
    if (!empty($row['published_date']) && preg_match('/^(\d{4})/', $row['published_date'], $m)) {
        $publishYear = $m[1];
    } elseif (!empty($row['created_at']) && preg_match('/^(\d{4})/', $row['created_at'], $m)) {
        $publishYear = $m[1];
    }

    $rawFilePath = trim((string)($row['file_path'] ?? ''));
    $fileName    = $rawFilePath !== '' ? basename($rawFilePath) : '';

    /* Salin file PDF dari Office ke Pustaka jika tersedia */
    if ($fileName !== '') {
        $candidates = [
            $officeUploadDir . '/' . $fileName,
            $officeRoot . '/public/' . ltrim($rawFilePath, '/'),
            $officeRoot . '/' . ltrim($rawFilePath, '/'),
        ];

        $sourceFile = null;
        foreach ($candidates as $cand) {
            if (is_file($cand)) {
                $sourceFile = $cand;
                break;
            }
        }

        if ($sourceFile !== null) {
            $destFile = $pustakaUploadDir . '/' . $fileName;
            $needCopy = !is_file($destFile)
                || filesize($destFile) !== filesize($sourceFile)
                || filemtime($sourceFile) > filemtime($destFile);

            if ($needCopy) {
                if (@copy($sourceFile, $destFile)) {
                    @chmod($destFile, 0664);
                    $filesCopied++;
                }
            }
        } else {
            $filesMissing++;
        }
    }

    /* Cek apakah dokumen sudah ada di Pustaka */
    $existingId = null;
    if ($fileName !== '') {
        $stmtFindByFile->execute([$fileName]);
        $found = $stmtFindByFile->fetch(PDO::FETCH_ASSOC);
        if ($found) {
            $existingId = (int)$found['id'];
        }
    }
    if ($existingId === null) {
        $stmtFindByTitle->execute([$title, $docNumber]);
        $found = $stmtFindByTitle->fetch(PDO::FETCH_ASSOC);
        if ($found) {
            $existingId = (int)$found['id'];
        }
    }

    if ($existingId !== null) {
        $stmtUpdateDoc->execute([
            ':category_id'     => $categoryId,
            ':title'           => $title,
            ':document_number' => $docNumber,
            ':publish_year'    => $publishYear,
            ':description'     => $description,
            ':file_document'   => $fileName,
            ':document_type'   => $catName,
            ':publisher'       => $publisher,
            ':id'              => $existingId,
        ]);
        $updated++;
    } else {
        $stmtInsertDoc->execute([
            ':category_id'     => $categoryId,
            ':title'           => $title,
            ':document_number' => $docNumber,
            ':publish_year'    => $publishYear,
            ':description'     => $description,
            ':file_document'   => $fileName,
            ':document_type'   => $catName,
            ':publisher'       => $publisher,
            ':created_at'      => $createdAt,
        ]);
        $inserted++;
    }
}

/* =========================================================
   5. OPSIONAL: SCAN FILE PDF LANGSUNG DI FOLDER OFFICE
========================================================= */
$folderAdded = 0;
if ($scanFolder && is_dir($officeUploadDir)) {
    $pdfFiles = glob($officeUploadDir . '/*.pdf') ?: [];
    $defaultCatKey = 'literasi';
    if (!isset($categoryMap[$defaultCatKey])) {
        $stmtInsertCat->execute(['Literasi', 'Dokumen literasi dari folder Office']);
        $categoryMap[$defaultCatKey] = (int)$pustakaDb->lastInsertId();
    }

    foreach ($pdfFiles as $srcPath) {
        $fname = basename($srcPath);
        $destPath = $pustakaUploadDir . '/' . $fname;
        if (!is_file($destPath) || filesize($destPath) !== filesize($srcPath)) {
            if (@copy($srcPath, $destPath)) {
                @chmod($destPath, 0664);
                $filesCopied++;
            }
        }

        $stmtFindByFile->execute([$fname]);
        if (!$stmtFindByFile->fetch(PDO::FETCH_ASSOC)) {
            $cleanTitle = preg_replace('/^\d+_/', '', pathinfo($fname, PATHINFO_FILENAME));
            $cleanTitle = trim(preg_replace('/[_]+/', ' ', $cleanTitle));
            $stmtInsertDoc->execute([
                ':category_id'     => $categoryMap[$defaultCatKey],
                ':title'           => $cleanTitle ?: $fname,
                ':document_number' => '',
                ':publish_year'    => date('Y', filemtime($srcPath)),
                ':description'     => 'Dokumen disinkronkan langsung dari folder Office Literasi.',
                ':file_document'   => $fname,
                ':document_type'   => 'Literasi',
                ':publisher'       => 'PMI Provinsi Jawa Tengah',
                ':created_at'      => date('Y-m-d H:i:s', filemtime($srcPath)),
            ]);
            $folderAdded++;
        }
    }
}

/* =========================================================
   6. OPSIONAL: SEMBUNYIKAN DOKUMEN LAMA YANG FILE PDF-NYA HILANG
========================================================= */
$hiddenCount = 0;
if ($hideMissing) {
    $allDocs = $pustakaDb->query("SELECT id, file_document FROM legal_documents WHERE status = 'publish'")->fetchAll(PDO::FETCH_ASSOC);
    $stmtHide = $pustakaDb->prepare("UPDATE legal_documents SET status = 'draft' WHERE id = ?");
    foreach ($allDocs as $d) {
        $f = trim((string)($d['file_document'] ?? ''));
        if ($f === '' || !is_file($pustakaUploadDir . '/' . $f)) {
            $stmtHide->execute([(int)$d['id']]);
            $hiddenCount++;
        }
    }
}

echo "\n=== HASIL SINKRONISASI ===\n";
echo "Dokumen baru ditambahkan : {$inserted}\n";
echo "Dokumen diperbarui       : {$updated}\n";
echo "File PDF disalin         : {$filesCopied}\n";
if ($scanFolder) {
    echo "File tambahan dari folder: {$folderAdded}\n";
}
if ($hideMissing) {
    echo "Dokumen tanpa PDF (draft): {$hiddenCount}\n";
}
if ($filesMissing > 0) {
    echo "File PDF tidak ditemukan : {$filesMissing}\n";
}
echo "Selesai!\n";
