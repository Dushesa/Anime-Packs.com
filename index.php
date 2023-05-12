<?php 
if (isset($_GET["f"]))
{include "db-conect.php";
	$sql = "SELECT * FROM mmc WHERE pack=?";
	$stmt = $induction->prepare($sql);
	$stmt->bind_param("s", $_GET['f']);
	$stmt->execute();
	$result = $stmt->get_result();
	$res = $result->fetch_assoc();
};
?>
<!DOCTYPE html>
<html>
<head>
	<title>Home</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <style>
        #video{
            width: 960px;
            height: 500px;
            box-shadow: 0px 0px 20px #cccccc;
        }
        #description{
            padding-top: 20px;
        }
    </style>
</head>
<body>
    <div id="root">
        <?php include "header.html"; ?>
        <div id="content">
            <div id="video">
            <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?php if (isset($_GET["f"])){ echo $res["video.url"];} ?>?autoplay=1" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
            </div>
            <div id="description">
                "ничего нет"
            </div>
        </div>
        <div id="footer">

        </div>
    </div>
	<script src="timer.js"></script>
	
</body>
</html>
