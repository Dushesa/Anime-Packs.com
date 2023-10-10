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
	<title>Privacy Policy</title>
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
            <h2>Privacy Policy for MineAnimeCreations.com</h2>
            <p>At MineAnimeCreations.com, safeguarding the privacy of our valued visitors is our top priority. This Privacy Policy outlines the kinds of personal information we gather and utilize at MineAnimeCreations.com, as well as the purposes for which it is employed.</p>

            <h3>Log Files</h3>
            <p>Much like many other websites, MineAnimeCreations.com utilizes log files. These log files contain information such as IP addresses, browser types, internet service providers, date and time of requests, the pages visitors arrived from and left to, and the number of clicks. These data are used to analyze trends, manage the site, track user traffic, and collect demographic information. It is essential to note that IP addresses and similar data are not linked to personally identifiable information.</p>

            <h3>Cookies and Web Beacons</h3>
            <p>MineAnimeCreations.com employs cookies to store information related to visitor preferences, record user-specific details about visited pages, customize webpage content based on the visitor's browser type, and collect other data sent via the visitor's browser.</p>

            <h3>DoubleClick DART Cookies</h3>
            <ul>
                <li>Google, acting as a third-party entity, uses cookies to serve ads on MineAnimeCreations.com.</li>
                <li>The DART cookie enables Google to deliver ads to users based on their visits to MineAnimeCreations.com and other websites on the internet.</li>
                <li>Users may opt out of the DART cookie by visiting <a href="http://www.google.com/privacy_ads.html" target="_blank">Google's ad and content network privacy policy</a>.</li>
            </ul>

            <h3>Third-Party Advertising Partners</h3>
            <p>Some of our advertising partners may utilize cookies and web beacons on our website. Our advertising partners include Google Adsense.</p>

            <p>These third-party servers or advertising partner networks employ technology to deliver advertisements and links directly to your browser when you visit MineAnimeCreations.com. They automatically acquire your IP address in this process. Additionally, third parties may use other technologies such as cookies, JavaScript, or web beacons to assess the effectiveness of their advertisements and personalize the advertising content you encounter.</p>

            <p>Please note that MineAnimeCreations.com does not have access to these cookies, as they are employed by third parties for advertising purposes.</p>

            <p>We recommend consulting the respective privacy policies of these third-party ad servers for detailed information about their practices, as well as instructions for opting out of certain practices. Be aware that MineAnimeCreations.com's privacy policy does not extend to other advertisers or websites, and we lack control over their activities.</p>

            <p>If you wish to disable cookies, you can do so through your browser's settings. Further information on managing cookies with specific web browsers can be found on the respective browser's official website.</p>

        </div>
		<?php include "templates/footer.html"; ?>
    </div>
	
</body>
</html>
