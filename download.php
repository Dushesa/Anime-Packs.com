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
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<title>Download</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content=" user-scalable=no">
    <style>
        #video{
            max-width: 100%;
            margin: 0 auto 20px;
            box-shadow: 0px 0px 20px #cccccc;
        }
        #video-wrp{
            position: relative;
            padding-top: 56.25%;
        }
        #video-wrp iframe{
            width: 100%;
            height: 100%;
            display: block;
            position: absolute;
            margin: 0;
            top: 0;
            left: 0;
            border: none;
        }
        #description{
            padding-top: 20px;
            text-align: center;
        }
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
