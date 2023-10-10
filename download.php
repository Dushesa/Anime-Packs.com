<?php 
if (isset($_GET["f"])) {
    include "db-conect.php";

    $f = $_GET['f'];
    $f = htmlspecialchars($f);
    $f = mysqli_real_escape_string($induction, $f);

    
    $sql = "SELECT * FROM packs WHERE pack=?";
    $stmt = $induction->prepare($sql);
    $stmt->bind_param("s", $f);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();

    session_start();
    $cnam = $res['pack'];

    $sessionKey = 'last_update'.$cnam;

    $sixHago = time() - 6*60*60;
    
    if (!isset($_SESSION[$sessionKey]) || $_SESSION[$sessionKey] < strtotime('today') || $_SESSION[$sessionKey] < $sixHago) {

    	$sql = "UPDATE packs set views = views + 1 WHERE pack=?";
    	$stmt = $induction->prepare($sql);
    	$stmt->bind_param("s", $cnam);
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

        $page=$res['pack'];
        
        $sql = "INSERT INTO `analystics` (`operation`,`source`,`page`, `device`, `ip`, `country`, `region`) VALUES ('view','$previousPage','$page', '$device', '$modIp', '$country', '$region')";
        if ($induction->query($sql) === TRUE) {
            //good
        } else {
            //eror
        }

        $_SESSION[$sessionKey] = time();
    }

    

};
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

function getTimeElapsed($publicationDateTime) {
    $currentDateTime = date("Y-m-d H:i:s");
    $publicationTimestamp = strtotime($publicationDateTime);
    $currentTimestamp = strtotime($currentDateTime);
    $timeDiff = $currentTimestamp - $publicationTimestamp;

    if ($timeDiff < 60) {
        // Если прошло менее минуты
        $timeElapsed = $timeDiff . " seconds";
    } elseif ($timeDiff < 3600) {
        // Если прошло менее часа
        $minutes = floor($timeDiff / 60);
        $timeElapsed = $minutes . " minutes";
    } elseif ($timeDiff < 86400) {
        // Если прошло менее суток
        $hours = floor($timeDiff / 3600);
        $timeElapsed = $hours . " hours";
    } elseif ($timeDiff < 604800) {
        // Если прошло менее недели
        $days = floor($timeDiff / 86400);
        $timeElapsed = $days . " days";
    }elseif ($timeDiff < 2592000) {
        // Если прошло менее месяца
        $weeks = floor($timeDiff / 604800);
        $timeElapsed = $weeks . " weeks";
    } elseif ($timeDiff < 31536000) {
        // Если прошло менее года
        $months = floor($timeDiff / 2592000);
        $timeElapsed = $months . " months";
    } else {
        // Если прошло более года
        $years = floor($timeDiff / 31536000);
        $timeElapsed = $years . " years";
    }

    return $timeElapsed;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<title>Download <?php echo ucfirst($res['name']); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <meta name="description" content="<?php echo strip_tags($res['description']); ?>" >
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
     crossorigin="anonymous"></script>
     <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MKS20N5ZGC"></script>
    <script>
     window.dataLayer = window.dataLayer || [];
     function gtag(){dataLayer.push(arguments);}
     gtag('js', new Date());

     gtag('config', 'G-MKS20N5ZGC');
    </script>
    <style>
		<?php 

			if (isMobileDevice()) {
				include "templates/StylesForMobile/style.css";
				include "templates/StylesForMobile/download.css";
			} else {
				include "templates/StylesForPc/style.css";
				include "templates/StylesForPc/download.css";
			}

		?>
    </style>
</head>
<body>
    <div id="root">
        <?php include "templates/header.html"; ?>
        <div id="AD">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
            crossorigin="anonymous"></script>
            <!-- downloadPageTop -->
            <ins class="adsbygoogle"
                style="margin:10px;display:block"
                data-ad-client="ca-pub-3448597201594127"
                data-ad-slot="9469919699"
                data-ad-format="horizontal"
                data-full-width-responsive="true"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>
        <div id="content">
            <div id="video">
                <div id="video-wrp">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/<?php if (isset($_GET["f"])){ echo $res["video.url"];} ?>?autoplay=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
            <div id="description">
                <div id="nameline">
                    <span>
                        <div id="name"><?php echo ucfirst($res['name']) ?></div>
                        <div><?php echo "Posted ".getTimeElapsed($res['publication_date'])." ago"; ?></div>
                        <div><?php echo "Views ".$res['views']." | Downloads ".$res['downloads'];?></div>
                    </span>
                    <span id="download" class="off">
                        <div id="timer" style="display:;">Please wait <span id="countdown">5</span> seconds...</div>
                        <a target="_blank" href="file.php?f=<?php echo $res['pack']; ?>"><div id="button" style="display:none;">Download</div></a>
                    </span>
                </div>
                
                <div id="text">
                <p><?php echo $res['description'] ?></p>
                </div>
            </div>
        </div>
        <div id="AD">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
            crossorigin="anonymous"></script>
            <!-- downloadPageBottom -->
            <ins class="adsbygoogle"
                style="margin:10px;display:block"
                data-ad-client="ca-pub-3448597201594127"
                data-ad-slot="4994812047"
                data-ad-format="rectangle, horizontal"
                data-full-width-responsive="true"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>
        <?php include "templates/footer.html"; ?>
    </div>
	<script>

        var timeLeft = 5;
        var download = document.getElementById("download");
        var timer = document.getElementById("timer");
        var countdown = document.getElementById("countdown");
        var button = document.getElementById("button");

        function updateTimer() {
        	timeLeft--;

        	countdown.textContent = timeLeft;

        	if (timeLeft === 0) {
    	        clearInterval(interval); // Останавливаем таймер
    	        timer.style.display = "none";
    	        button.style.display = "";
                download.className = "on";
	        }
        }

        var interval = setInterval(updateTimer, 1200);

    </script>
</body>
</html>
