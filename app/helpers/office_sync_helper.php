<?php

/**
 * Helper sinkronisasi data & file PDF dari office.pmi-jateng.or.id (literasi_documents)
 * ke pustaka.pmi-jateng.or.id (legal_documents + public/uploads/documents/).
 */

function ensureDocumentFileAvailable($fileName, $officeRoot = '/www/wwwroot/office.pmi-jateng.or.id')
{
    $fileName = trim((string)$fileName);
    if ($fileName === '') {
        return false;
    }

    $pustakaRoot = dirname(__DIR__, 2);
    $destDir     = $pustakaRoot . '/public/uploads/documents';
    $destFile    = $destDir . '/' . basename($fileName);

    if (is_file($destFile)) {
        return true;
    }

    $srcFile = rtrim($officeRoot, '/') . '/public/uploads/literasi/' . basename($fileName);
    if (is_file($srcFile)) {
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0775, true);
        }
        if (@copy($srcFile, $destFile)) {
            @chmod($destFile, 0664);
            return true;
        }
    }

    return false;
}

function syncOfficeLiterasi(array $options = [])
{
    $pustakaRoot = dirname(__DIR__, 2);
    $officeRoot  = rtrim($options['office_root'] ?? '/www/wwwroot/office.pmi-jateng.or.id', '/');
    $scanFolder  = !empty($options['scan_folder']);
    $hideMissing = !empty($options['hide_missing']);

    $result = [
        'ok'            => false,
        'error'         => null,
        'total_office'  => 0,
        'inserted'      => 0,
        'updated'       => 0,
        'files_copied'  => 0,
        'files_missing' => 0,
        'folder_added'  => 0,
        'hidden_count'  => 0,
        'new_categories'=> [],
    ];

    /* 1. Koneksi DB Pustaka */
    $pustakaDbConfig = $pustakaRoot . '/config/database.php';
    if (!file_exists($pustakaDbConfig)) {
        $result['error'] = 'Config database Pustaka tidak ditemukan.';
        return $result;
    }
    require_once $pustakaDbConfig;

    try {
        $pustakaDb = (new Database())->connect();
        $pustakaDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Throwable $e) {
        $result['error'] = 'Gagal konek DB Pustaka: ' . $e->getMessage();
        return $result;
    }

    /* 2. Koneksi DB Office */
    $officeDbConfig = $officeRoot . '/app/config/database.php';
    if (!file_exists($officeDbConfig)) {
        $result['error'] = 'Folder Office tidak ditemukan di ' . $officeRoot;
        return $result;
    }

    $pdo = null;
    try {
        require $officeDbConfig;
        if (!isset($pdo) || !($pdo instanceof PDO)) {
            global $pdo;
        }
        if (!($pdo instanceof PDO)) {
            $result['error'] = 'Koneksi PDO Office tidak tersedia.';
            return $result;
        }
        $officeDb = $pdo;
        $officeDb->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Throwable $e) {
        $result['error'] = 'Gagal konek DB Office: ' . $e->getMessage();
        return $result;
    }

    /* 3. Siapkan direktori upload */
    $officeUploadDir  = $officeRoot . '/public/uploads/literasi';
    $pustakaUploadDir = $pustakaRoot . '/public/uploads/documents';
    if (!is_dir($pustakaUploadDir)) {
        @mkdir($pustakaUploadDir, 0775, true);
    }

    /* 4. Ambil data Office */
    try {
        $rows = $officeDb->query("SELECT * FROM literasi_documents ORDER BY id ASC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $result['error'] = 'Gagal membaca tabel literasi_documents di Office: ' . $e->getMessage();
        return $result;
    }

    $result['total_office'] = count($rows);

    $categoryMap = [];
    foreach ($pustakaDb->query("SELECT id, category_name FROM legal_categories")->fetchAll(PDO::FETCH_ASSOC) as $cat) {
        $categoryMap[strtolower(trim($cat['category_name']))] = (int)$cat['id'];
    }

    $stmtInsertCat   = $pustakaDb->prepare("INSERT INTO legal_categories (category_name, description, created_at) VALUES (?, ?, NOW())");
    $stmtFindByFile  = $pustakaDb->prepare("SELECT id FROM legal_documents WHERE file_document = ? LIMIT 1");
    $stmtFindByTitle = $pustakaDb->prepare("SELECT id FROM legal_documents WHERE title = ? AND COALESCE(document_number, '') = ? LIMIT 1");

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
             publisher = :publisher,
             status = 'publish'
         WHERE id = :id"
    );

    foreach ($rows as $row) {
        $catName = trim((string)($row['category'] ?? 'Umum'));
        if ($catName === '') {
            $catName = 'Umum';
        }
        $catKey = strtolower($catName);

        if (!isset($categoryMap[$catKey])) {
            $stmtInsertCat->execute([$catName, 'Kategori dokumen ' . $catName . ' (sinkronisasi Office)']);
            $categoryMap[$catKey] = (int)$pustakaDb->lastInsertId();
            $result['new_categories'][] = $catName;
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

                if ($needCopy && @copy($sourceFile, $destFile)) {
                    @chmod($destFile, 0664);
                    $result['files_copied']++;
                }
            } else {
                $result['files_missing']++;
            }
        }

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
            $result['updated']++;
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
            $result['inserted']++;
        }
    }

    /* 5. Opsional: scan file PDF langsung di folder Office */
    if ($scanFolder && is_dir($officeUploadDir)) {
        $pdfFiles = glob($officeUploadDir . '/*.pdf') ?: [];
        $defaultCatKey = 'literasi';
        if (!isset($categoryMap[$defaultCatKey])) {
            $stmtInsertCat->execute(['Literasi', 'Dokumen literasi dari folder Office']);
            $categoryMap[$defaultCatKey] = (int)$pustakaDb->lastInsertId();
            $result['new_categories'][] = 'Literasi';
        }

        foreach ($pdfFiles as $srcPath) {
            $fname    = basename($srcPath);
            $destPath = $pustakaUploadDir . '/' . $fname;
            if (!is_file($destPath) || filesize($destPath) !== filesize($srcPath)) {
                if (@copy($srcPath, $destPath)) {
                    @chmod($destPath, 0664);
                    $result['files_copied']++;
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
                $result['folder_added']++;
            }
        }
    }

    /* 6. Opsional: sembunyikan dokumen lama yang tidak punya file PDF di server */
    if ($hideMissing) {
        $allDocs  = $pustakaDb->query("SELECT id, file_document FROM legal_documents WHERE status = 'publish'")->fetchAll(PDO::FETCH_ASSOC);
        $stmtHide = $pustakaDb->prepare("UPDATE legal_documents SET status = 'draft' WHERE id = ?");
        foreach ($allDocs as $d) {
            $f = trim((string)($d['file_document'] ?? ''));
            if ($f === '' || !is_file($pustakaUploadDir . '/' . $f)) {
                $stmtHide->execute([(int)$d['id']]);
                $result['hidden_count']++;
            }
        }
    }

    $result['ok'] = true;
    return $result;
}
