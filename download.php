<?php 
if (isset($_GET["f"])) {
    include "db-conect.php";


    $f = $_GET['f'];
    $f = htmlspecialchars($f);
    $f = mysqli_real_escape_string($induction, $f);

    
    session_start();
    $cnam = $f;

    $sessionKey = 'last_update'.$cnam;

    $sixHago = time() - 6*60*60;
    
    if (!isset($_SESSION[$sessionKey]) || $_SESSION[$sessionKey] < strtotime('today') || $_SESSION[$sessionKey] < $sixHago) {

    	$sql = "UPDATE mmc set views = views + 1 WHERE pack=?";
    	$stmt = $induction->prepare($sql);
    	$stmt->bind_param("s", $f);
    	$stmt->execute();


        $_SESSION[$sessionKey] = time();
    }

    $sql = "SELECT * FROM mmc WHERE pack=?";
    $stmt = $induction->prepare($sql);
    $stmt->bind_param("s", $f);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();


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
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<title>Download</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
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
        <div id="content">
            <div id="video">
                <div id="video-wrp">
                    <iframe width="560" height="315" src="https://www.youtube.com/embed/<?php if (isset($_GET["f"])){ echo $res["video.url"];} ?>?autoplay=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
            <div id="description">
                <div>
                    <div id="timer" style="display:;">Please wait <span id="countdown">5</span> seconds...</div>
                    <div id="download" style="display:none;"><a target="_blank" href="file.php?f=<?php echo $res['pack']; ?>">Download</a></div>
                </div>
                <div><?php echo $res['views'];?></div>
                <div><?php echo $res['downloads']; ?></div>
            </div>
        </div>
        <?php include "templates/footer.html"; ?>
    </div>
	<script>

        var timeLeft = 5;

        var timer = document.getElementById("timer");
        var countdown = document.getElementById("countdown");
        var download = document.getElementById("download");

        function updateTimer() {
        	timeLeft--;

        	countdown.textContent = timeLeft;

        	if (timeLeft === 0) {
    	        clearInterval(interval); // Останавливаем таймер
    	        timer.style.display = "none";
    	        download.style.display = "";
	        }
        }

        var interval = setInterval(updateTimer, 1200);

    </script>
</body>
</html>
