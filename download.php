<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/functions.php';

// Downloads are public: anyone can download, no account needed.
// Uploaded files are served only through this script
// (direct web access to the upload folder is blocked).
//   download.php?file=<file id>  — one download file (v1.8)
//   download.php?id=<game id>    — legacy link: the game's first file

$pdo = db();
$fileId = (int)($_GET['file'] ?? 0);
$gameId = (int)($_GET['id'] ?? 0);

$file = null;
$game = null;
if ($fileId > 0) {
    $stmt = $pdo->prepare(
        'SELECT f.*, g.title AS game_title FROM game_download_files f
         JOIN games g ON g.id = f.game_id WHERE f.id = ?'
    );
    $stmt->execute([$fileId]);
    $file = $stmt->fetch() ?: null;
    if ($file !== null) {
        $gameId = (int)$file['game_id'];
    }
} elseif ($gameId > 0) {
    $files = game_download_files($pdo, $gameId);
    $file = $files[0] ?? null;
    $stmt = $pdo->prepare('SELECT id, title, download_url, download_file, download_file_name FROM games WHERE id = ?');
    $stmt->execute([$gameId]);
    $game = $stmt->fetch() ?: null;
    if ($game === null) {
        http_response_code(404);
        flash('This game could not be found.', 'error');
        redirect('games.php');
    }
    if ($file === null && !empty($game['download_file'])) {
        // Pre-migration safety net (migration normally converts this row).
        $file = [
            'id' => 0, 'game_id' => $gameId, 'source' => 'upload',
            'stored_file' => $game['download_file'],
            'original_name' => $game['download_file_name'] ?? null,
            'download_url' => null, 'game_title' => $game['title'],
        ];
    } elseif ($file === null && trim((string)($game['download_url'] ?? '')) !== '') {
        $file = [
            'id' => 0, 'game_id' => $gameId, 'source' => 'url',
            'stored_file' => null, 'original_name' => null,
            'download_url' => $game['download_url'], 'game_title' => $game['title'],
        ];
    }
}

if ($file === null) {
    flash('The download for this game is not available yet. Please check back later.', 'info');
    redirect($gameId > 0 ? 'game.php?id=' . $gameId : 'games.php');
}

$title = (string)($file['game_title'] ?? ($game['title'] ?? 'game'));

if (($file['source'] ?? '') === 'upload') {
    $path = game_file_path((string)($file['stored_file'] ?? ''));
    if ($path === null) {
        flash('This download file is not available yet. Please check back later.', 'info');
        redirect('game.php?id=' . $gameId);
    }
    if ((int)($file['id'] ?? 0) > 0) {
        $pdo->prepare('UPDATE game_download_files SET downloads = downloads + 1 WHERE id = ?')
            ->execute([(int)$file['id']]);
    }
    $pdo->prepare('UPDATE games SET downloads = downloads + 1 WHERE id = ?')->execute([$gameId]);

    $ext = download_file_extension((string)($file['stored_file'] ?? ''));
    $filename = safe_download_name($file['original_name'] ?? null, $title, $ext !== '' ? $ext : 'zip');
    $size = filesize($path);
    header('Content-Type: ' . download_file_mime($ext));
    header('Content-Disposition: attachment; filename="' . $filename . '"; filename*=UTF-8\'\'' . rawurlencode($filename));
    header('X-Content-Type-Options: nosniff');
    if ($size !== false) {
        header('Content-Length: ' . $size);
    }
    $handle = fopen($path, 'rb');
    if ($handle === false) {
        http_response_code(500);
        exit('The download could not be started. Please try again.');
    }
    while (!feof($handle)) {
        $chunk = fread($handle, 262144);
        if ($chunk === false) {
            break;
        }
        echo $chunk;
        flush();
    }
    fclose($handle);
    exit;
}

// URL file: count, then redirect to the admin-provided link.
$url = trim((string)($file['download_url'] ?? ''));
if ($url === '' || !valid_download_url($url)) {
    flash('This download file is not available yet. Please check back later.', 'info');
    redirect('game.php?id=' . $gameId);
}
if ((int)($file['id'] ?? 0) > 0) {
    $pdo->prepare('UPDATE game_download_files SET downloads = downloads + 1 WHERE id = ?')
        ->execute([(int)$file['id']]);
}
$pdo->prepare('UPDATE games SET downloads = downloads + 1 WHERE id = ?')->execute([$gameId]);
header('Location: ' . $url);
exit;
