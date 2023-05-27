<?php 
if (isset($_GET["f"]))
{include "db-conect.php";
	$sql = "SELECT * FROM mmc WHERE name = franchise";
	$stmt = $induction->prepare($sql);
	$stmt->bind_param("s", $_GET['f']);
	$stmt->execute();
	$result = $stmt->get_result();
	$res = $result->fetch_assoc();

    echo $res['name'];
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
        <?php include "templates/header.html"; ?>
        <div id="content">

        </div>
        <?php include "templates/footer.html"; ?>
    </div>
</body>
</html>
