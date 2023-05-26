<?php 

$t=$_GET['f'];

$file = 'packs/'.$t;

session_start();

function incrementDownloadCount($file) {
    include "db-conect.php";
	$sql = "UPDATE mmc set downloads = downloads + 1 WHERE pack=?";
	$stmt = $induction->prepare($sql);
	$stmt->bind_param("s", $_GET['f']);
	$stmt->execute();
}
function canDownload($file)
{
    $sessionKey = 'last_download_time_' . $file;
    $lastDownloadTime = isset($_SESSION[$sessionKey]) ? $_SESSION[$sessionKey] : 0;
    $currentTime = time();
    $sixHoursAgo = $currentTime - (6 * 60 * 60);

    if ($lastDownloadTime < $sixHoursAgo) {
        return true;
    }

    return false;
}
if (file_exists($file)) {
    if (canDownload($file)) {
        incrementDownloadCount($file);
        $sessionKey = 'last_download_time_' . $file;
        $_SESSION[$sessionKey] = time();
    }

    while (ob_get_level()) {
        ob_end_clean();
    }

    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($file) . '"');
    header('Content-Length: ' . filesize($file));
    header('X-Content-Type-Options: nosniff');
    header('X-Download-Options: noopen');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-Permitted-Cross-Domain-Policies: none');
    header('X-XSS-Protection: 1; mode=block');


    readfile($file);
    exit;
} else {
    echo "Файл не найден.";
}

?>