<?php 

if (isset($_GET["f"]))
{include "db-conect.php";
	$sql = "SELECT * FROM mmc WHERE pack=?";
	$stmt = $induction->prepare($sql);
	$stmt->bind_param("s", $_GET['f']);
	$stmt->execute();
	$result = $stmt->get_result();
	$res = $result->fetch_assoc();

    $cnam = $res['id'] . 'download';

    $counter = $res['downloads'];
    if(isset($_COOKIE[$cnam])){

    }
    else{
        $counter++;
        $update = "UPDATE mmc SET downloads=? WHERE pack=?";
        $upd = $induction->prepare($update);
        $upd->bind_param("ss", $counter, $_GET['f']);
        $upd->execute();
        setcookie($cnam,$counter,time() + 24*60*60);
    }
};
?>
<html>
<head>

</head>
<body>
    
	<script type="text/javascript">
       if( setTimeout(function(){document.location.href="packs/<?php echo $res['pack'] ?>"}, 1))
       {
        setTimeout(window.close(), 2);
       }
    </script>
</body>
</html>