<?php include "db-conect.php";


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
	<title>Copyright</title>
    <link rel="stylesheet" type="text/css" href="style.css">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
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
			} else {
				include "templates/StylesForPc/style.css";
			}

		?>
        h2{
            font-family: 'Roboto';
            font-weight: bold;
        }
        p{
            font-family: 'Roboto';
        }
	</style>
</head>
<body>
    <div id="root">
        <?php include "templates/header.html"; ?>
        <div id="content">
            <h2>Copyright</h2>
            <p>
                All packs posted on MineAnimeCreation is Copyright © 2023-<?php echo date("Y"); ?> by Dushes and the intellectual property of the author.
                Resourcepacks cannot be reproduced under any circumstances except for personal, private use.
                They cannot be placed on any web site or otherwise distributed publicly without advance written permission.
                Use of these packs on any other website or as a part of any public display is strictly prohibited and a violation of copyright.
            </p>
        </div>
		<?php include "templates/footer.html"; ?>
    </div>
	
</body>
</html>
