<?php
/**
 * CargoTrace Batch ZIP Extractor for Shared Hosting (InfinityFree)
 * Extracts large ZIP archives in small batches via AJAX to prevent PHP timeout.
 * IMPORTANT: Delete this file immediately after extraction is complete!
 */

@ini_set('max_execution_time', '60');
@ini_set('memory_limit', '256M');

$targetDir = __DIR__;
$zipFiles = glob($targetDir . '/*.zip') ?: [];
$defaultZip = count($zipFiles) > 0 ? basename($zipFiles[0]) : 'cargotrace-infinityfree-htdocs.zip';

// Handle AJAX actions
if (isset($_POST['action'])) {
    header('Content-Type: application/json; charset=utf-8');

    if ($_POST['action'] === 'cleanup') {
        $zipName = basename((string) ($_POST['zip'] ?? ''));
        $deleteZip = !empty($_POST['delete_zip']);
        if ($deleteZip && $zipName && is_file($targetDir . '/' . $zipName)) {
            @unlink($targetDir . '/' . $zipName);
        }
        $selfDeleted = @unlink(__FILE__);
        echo json_encode(['ok' => true, 'self_deleted' => $selfDeleted]);
        exit;
    }

    if ($_POST['action'] === 'extract') {
        if (!class_exists('ZipArchive')) {
            echo json_encode(['ok' => false, 'error' => 'Ekstensi PHP ZipArchive tidak tersedia di server.']);
            exit;
        }

        $zipName = basename((string) ($_POST['zip'] ?? $defaultZip));
        $zipPath = $targetDir . '/' . $zipName;
        if (!is_file($zipPath)) {
            echo json_encode(['ok' => false, 'error' => "File ZIP tidak ditemukan: {$zipName}"]);
            exit;
        }

        $offset = max(0, (int) ($_POST['offset'] ?? 0));
        $batchSize = max(50, min(1000, (int) ($_POST['batch'] ?? 400)));

        $zip = new ZipArchive();
        if ($zip->open($zipPath) !== true) {
            echo json_encode(['ok' => false, 'error' => "Gagal membuka file ZIP: {$zipName}"]);
            exit;
        }

        $total = $zip->numFiles;
        $end = min($total, $offset + $batchSize);
        $extracted = 0;

        for ($i = $offset; $i < $end; $i++) {
            $entryName = $zip->getNameIndex($i);
            if ($entryName === false) {
                continue;
            }

            // Normalize Windows backslashes to forward slashes & prevent directory traversal
            $normalized = str_replace('\\', '/', $entryName);
            $normalized = ltrim($normalized, '/');
            if ($normalized === '' || strpos($normalized, '../') !== false) {
                continue;
            }

            $destPath = $targetDir . '/' . $normalized;

            // Directory entry
            if (substr($normalized, -1) === '/') {
                if (!is_dir($destPath)) {
                    @mkdir($destPath, 0755, true);
                }
                $extracted++;
                continue;
            }

            // Ensure parent directory exists
            $parentDir = dirname($destPath);
            if (!is_dir($parentDir)) {
                @mkdir($parentDir, 0755, true);
            }

            $stream = $zip->getStream($entryName);
            if ($stream !== false) {
                $out = @fopen($destPath, 'wb');
                if ($out !== false) {
                    stream_copy_to_stream($stream, $out);
                    fclose($out);
                    $extracted++;
                }
                fclose($stream);
            }
        }

        $zip->close();

        echo json_encode([
            'ok' => true,
            'total' => $total,
            'next_offset' => $end,
            'extracted' => $extracted,
            'done' => $end >= $total,
        ]);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CargoTrace — Batch ZIP Extractor</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; background: #0B1E3D; color: #F8FAFC; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; padding: 16px; }
        .card { background: #0F274D; border: 1px solid #1E3A8A; border-radius: 16px; padding: 24px; max-width: 480px; width: 100%; box-shadow: 0 20px 40px rgba(0,0,0,0.4); }
        h1 { font-size: 18px; margin: 0 0 6px; }
        p { font-size: 13px; color: #CBD5E1; margin: 0 0 16px; }
        select, button { width: 100%; padding: 10px 12px; border-radius: 8px; font-size: 13px; font-weight: 600; box-sizing: border-box; }
        select { background: #0B1E3D; color: #fff; border: 1px solid #1E3A8A; margin-bottom: 12px; }
        .btn-primary { background: linear-gradient(90deg, #2563EB, #1D4ED8); color: #fff; border: none; cursor: pointer; }
        .btn-primary:disabled { opacity: 0.6; cursor: not-allowed; }
        .btn-danger { background: #DC2626; color: #fff; border: none; cursor: pointer; margin-top: 10px; display: none; }
        .progress-wrap { background: #0B1E3D; border: 1px solid #1E3A8A; border-radius: 999px; height: 14px; overflow: hidden; margin: 14px 0 8px; }
        .progress-bar { background: linear-gradient(90deg, #2563EB, #38BDF8); height: 100%; width: 0%; transition: width 0.2s; }
        .status { font-size: 12px; color: #38BDF8; min-height: 18px; }
    </style>
</head>
<body>
<div class="card">
    <h1>CargoTrace Batch Unzipper</h1>
    <p>Mengekstrak file ZIP per 400 file agar tidak terkena batas timeout PHP di InfinityFree.</p>

    <?php if (empty($zipFiles)): ?>
        <p style="color:#F87171;">Tidak ditemukan file <code>.zip</code> di folder ini. Upload file ZIP Anda ke folder yang sama dengan <code>unzip.php</code>.</p>
    <?php else: ?>
        <select id="zipSelect">
            <?php foreach ($zipFiles as $zf): ?>
                <option value="<?= htmlspecialchars(basename($zf), ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars(basename($zf), ENT_QUOTES, 'UTF-8') ?> (<?= round(filesize($zf) / 1048576, 2) ?> MB)
                </option>
            <?php endforeach; ?>
        </select>

        <button id="startBtn" class="btn-primary" onclick="startExtract()">Mulai Ekstrak Sekarang</button>

        <div class="progress-wrap">
            <div id="progressBar" class="progress-bar"></div>
        </div>
        <div id="statusText" class="status">Siap mengekstrak...</div>

        <button id="cleanupBtn" class="btn-danger" onclick="cleanupFiles()">Hapus unzip.php &amp; File ZIP (Keamanan)</button>
    <?php endif; ?>
</div>

<script>
async function startExtract() {
    const btn = document.getElementById('startBtn');
    const select = document.getElementById('zipSelect');
    const bar = document.getElementById('progressBar');
    const status = document.getElementById('statusText');
    const cleanupBtn = document.getElementById('cleanupBtn');

    btn.disabled = true;
    let offset = 0;

    while (true) {
        const body = new URLSearchParams({
            action: 'extract',
            zip: select.value,
            offset: String(offset),
            batch: '400'
        });

        const res = await fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: body.toString()
        });

        const data = await res.json();
        if (!data.ok) {
            status.style.color = '#F87171';
            status.textContent = 'Error: ' + (data.error || 'Gagal mengekstrak.');
            btn.disabled = false;
            return;
        }

        const pct = data.total > 0 ? Math.min(100, Math.round((data.next_offset / data.total) * 100)) : 100;
        bar.style.width = pct + '%';
        status.textContent = `Mengekstrak ${data.next_offset} / ${data.total} file (${pct}%)...`;

        if (data.done) {
            status.textContent = `Selesai! Total ${data.total} file berhasil diekstrak.`;
            cleanupBtn.style.display = 'block';
            break;
        }
        offset = data.next_offset;
    }
}

async function cleanupFiles() {
    const select = document.getElementById('zipSelect');
    const status = document.getElementById('statusText');
    const body = new URLSearchParams({
        action: 'cleanup',
        zip: select.value,
        delete_zip: '1'
    });
    const res = await fetch(window.location.href, {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: body.toString()
    });
    const data = await res.json();
    if (data.ok) {
        status.textContent = 'unzip.php dan file ZIP berhasil dihapus! Silakan buka website Anda.';
        document.getElementById('cleanupBtn').style.display = 'none';
    }
}
</script>
</body>
</html>

