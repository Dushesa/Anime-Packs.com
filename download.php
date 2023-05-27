<?php 
if (isset($_GET["f"])) {
    include "db-conect.php";

    $f = $_GET['f'];
    $f = htmlspecialchars($f);
    $f = mysqli_real_escape_string($induction, $f);

    $sql = "SELECT * FROM mmc WHERE pack=?";
    $stmt = $induction->prepare($sql);
    $stmt->bind_param("s", $f);
    $stmt->execute();
    $result = $stmt->get_result();
    $res = $result->fetch_assoc();

    session_start();

$cnam = $res['id'];
$counter = $res['views'];

if (!isset($_SESSION['last_update'][$cnam])) {
    $_SESSION['last_update'][$cnam] = time();
}

$current_time = time();
$last_update_time = $_SESSION['last_update'][$cnam];
$time_diff = $current_time - $last_update_time;

if ($time_diff >= 6 * 60 * 60) {
    $_SESSION['last_update'][$cnam] = $current_time;

    $counter = $res['views'] + 1;

    $update = "UPDATE mmc SET views=? WHERE pack=?";
    $upd = $induction->prepare($update);
    $upd->bind_param("ss", $counter, $f);
    $upd->execute();
}

};
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
	<title>Download</title>
    <link rel="stylesheet" type="text/css" href="style.css">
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
                    <div id="showTimer">Please wait 5 seconds...</div>
                    <div id="showSkip" style="display:none;"><a target="_blank" href="file.php?f=<?php echo $res['pack']; ?>">Download</a></div>
                </div>
                <div><?php echo $counter;?></div>
                <div><?php echo $res['downloads']; ?></div>
            </div>
        </div>
        <?php include "templates/footer.html"; ?>
    </div>
	<script src="timer.js"></script>
</body>
</html>
