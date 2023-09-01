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
    
    $sixHago = time() - 6*60*60;
    
    if (!isset($_SESSION[$sessionKey]) || $_SESSION[$sessionKey] < strtotime('today') || $_SESSION[$sessionKey] < $sixHago) {
    
        $sql = "UPDATE packs set downloads = downloads + 1 WHERE pack=?";
        $stmt = $induction->prepare($sql);
        $stmt->bind_param("s", $f);
        $stmt->execute();
    
    
        if (isset($_SERVER['HTTP_REFERER'])) {
            $previousPage = $_SERVER['HTTP_REFERER'];
        } else {
            $previousPage = "none";
        }
        
        // Получение IP-адреса посетителя
        $ip = $_SERVER['REMOTE_ADDR'];
        
        // Запрос к сервису для определения географического положения по IP-адресу
        $url = "http://ip-api.com/json/{$ip}";
        $response = file_get_contents($url);
        
        // Обработка ответа
        $data = json_decode($response);
        
        // Получение региона, если информация доступна
        $region = "";
        $country = "";
        if ($data->status === 'success') {
            $region = $data->regionName;
            $country = $data->country;
        }
    
        $octets = explode('.',$ip);

        $octets[3] = 'XXX';

        $modIp = implode('.',$octets);


        if(isMobileDevice()){
            $device = "mobile device";
        }else{
            $device = "pc";
        }
    
    
        $page = $f;
        
        $sql = "INSERT INTO `analystics` (`operation`,`source`,`page`, `device`, `ip`, `country`, `region`) VALUES ('download','$previousPage','$page', '$device', '$modIp', '$country', '$region')";
        if ($induction->query($sql) === TRUE) {
            //good
        } else {
            //eror
        }
    
    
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


function isMobileDevice() {
    $userAgent = $_SERVER['HTTP_USER_AGENT'];
    $mobileKeywords = array(
        'Mobile',
        'Android',
        'iPhone',
        'iPad',
        'Windows Phone',
        'BlackBerry',
        'Opera Mini',
        'Nokia'
    );

    foreach ($mobileKeywords as $keyword) {
        if (stripos($userAgent, $keyword) !== false) {
            return true;
        }
    }

    return false;
}

?>