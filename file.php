<?php 
include "db-conect.php";

$f = $_GET['f'];
$f = htmlspecialchars($f);
$f = mysqli_real_escape_string($induction, $f);

$file = 'content/packs/'.$f;

session_start();


if (file_exists($file)) {

    $cnam = $f;

    $sessionKey = 'last_download'.$cnam;
    
    $sixHago = time() - (6*60*60);
    
    if (!isset($_SESSION[$sessionKey]) || $_SESSION[$sessionKey] < strtotime('today') || $_SESSION[$sessionKey] < $sixHago) {
    
        $sql = "UPDATE packs set downloads = downloads + 1 WHERE pack=?";
        $stmt = $induction->prepare($sql);
        $stmt->bind_param("s", $f);
        $stmt->execute();
    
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
    echo "File not found.".$file;
}

?>