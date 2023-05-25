<?php include "db-conect.php";

	$result = mysqli_query($induction,"SELECT * FROM mmc ORDER BY id DESC");

	if(isset($_GET['t1']) || isset($_GET['t2']) || isset($_GET['t3']) || isset($_GET['t4']) || isset($_GET['t5'])){

		$t1 = null;
		$t2 = null;
		$t3 = null;
		$t4 = null;
		$t5 = null;

		if(isset($_GET['t1'])){
			$t1="type = "."'".$_GET['t1']."'";
			if(isset($_GET['t2']) || isset($_GET['t3']) || isset($_GET['t4']) || isset($_GET['t5']) ){
				$t1="type = "."'".$_GET['t1']."'".' or ';
			}
		}

		if(isset($_GET['t2'])){
			$t2="type = "."'".$_GET['t2']."'";
			if(isset($_GET['t3']) || isset($_GET['t4']) || isset($_GET['t5'])){
				$t2="type = "."'".$_GET['t2']."'".' or ';
			}
		}

		if(isset($_GET['t3'])){
			$t3="type = "."'".$_GET['t3']."'";
			if(isset($_GET['t4']) || isset($_GET['t5'])){
				$t3="type = "."'".$_GET['t3']."'".' or ';
			}
		}

		if(isset($_GET['t4'])){
			$t4="type = "."'".$_GET['t4']."'";
			if(isset($_GET['t5'])){
				$t4="type = "."'".$_GET['t4']."'".' or ';
			}
		}
		
		if(isset($_GET['t5'])){
			$t5="type = "."'".$_GET['t5']."'";
		}

		$rez= $t1.$t2.$t3.$t4.$t5;

		$result = mysqli_query($induction,"SELECT * FROM mmc WHERE ".$rez." ORDER BY id DESC");
	}
	
		if(isset($_GET['search'])){ 
		if(preg_match("/[A-Z  | a-z]+/", $_GET['search'])){ 
			$search=$_GET['search'];
			$result=mysqli_query($induction,"SELECT * FROM mmc WHERE name LIKE '%".$search."%' OR type LIKE '%".$search."%' OR franchise LIKE '%".$search."%'"); 
		}
		} 
	
?>
<!DOCTYPE html>
<html>
<head>
	<title>Catalog</title>
    <link rel="stylesheet" type="text/css" href="style.css">
	<style>
		#catalog{
    		display: grid;
    		grid-gap: 10px;
    		grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));

		}
		#card{
			background-color: #dddddd;
			border-radius:11px;
    		box-shadow: 0px 0px 5px #808080;
		}
		#previev img{
			object-fit: cover;
            width: 100%;
            height: 100%;
            display: block;
            position: absolute;
            margin: 0;
            top: 0;
            left: 0;
			border-radius:10px;
		}
		#previev {
            position: relative;
            padding-top: 56.25%;
		}
		#description{
			color: #444444;
			padding: 5px;
			padding-bottom:10px;
		}
		#description a{
			color: #444444;
		}
		#name{
    		font-size: 125%; 
   			font-weight:bold;
		}
		#type{
			text-align:center;
		}
		#stats{
			text-align:center;
		}
		#vievs::before{
			font-weight:bold;
			content: "👁";
		}
		#downloads::before{
			font-weight:bold;
			content: "⭳";
		}
		#franchise{
			font-weight:bold;
			text-align:right;
		}
		#menu{
			padding-right:20px;
			padding-bottom:20px;
		}
		#menu form{
			width:100%;
			border:none;
			border-radius:15px;
			background-color:#dddddd;
			font-size:125%;
		}
		#search input{
			width:100%;
			border:none;
			border-radius:15px;
			background-color:#dddddd;
			font-size:125%;
			padding:10px;
		}
		#search input:focus{
			background-color:#bbbbbb;
			outline:none;
		}
		#categorys{
			width:100%;
			border:none;
			border-radius:15px;
			background-color:#dddddd;
			font-size:125%;
			padding:10px;
			margin-top:10px;
		}
		#list{
			margin: 0;
			padding: 5px;
    		display: grid;
    		grid-gap: 10px;
    		grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
		}
		#list a{
			color: #444444;
			border-radius:5px;
			list-style-type: none;
  			margin: 0;
  			padding: 5px;
			display:inline-block;
		}
		#list a:hover{
			background-color: #cccccc;
    		transition: .25s;
		}
		#on{
			border-radius:50px;
			background-color: #bdc5e9;
		}
		#on:before{
			content: "☑ ";
		}
		#off:before{
			content: "☐ ";
		}
	</style>
</head>
<body>
    <div id="root">
        <?php include "header.html"; ?>
        <div id="content">
			<div id="menu">
				<div id="search">
					<form>
						<input type="text" name="search" placeholder="Search..." value="<?php if(isset($_GET['search'])){echo $_GET['search'];} ?>">
					</form>
				</div>
				<div id="categorys" style="display:<?php if(isset($_GET['search'])){echo 'none';} ?>;">
					<span id="is-on">
						Categorys
					</span>
					<div id="list" style="display:;">
						<a id="<?php if(isset($_GET['t1'])){echo 'on';}else{echo 'off';} ?>" href="catalog.php?<?php $test=$_GET; if(isset($_GET['t1'])){$test['t1']=null; } else{$test['t1']='weapon'; } $url=http_build_query($test); echo $url; ?>">Weapon</a>
						<a id="<?php if(isset($_GET['t2'])){echo 'on';}else{echo 'off';} ?>" href="catalog.php?<?php $test=$_GET; if(isset($_GET['t2'])){$test['t2']=null; } else{$test['t2']='mobs'; } $url=http_build_query($test); echo $url; ?>">Mobs</a>
						<a id="<?php if(isset($_GET['t3'])){echo 'on';}else{echo 'off';} ?>" href="catalog.php?<?php $test=$_GET; if(isset($_GET['t3'])){$test['t3']=null; } else{$test['t3']='acsesory'; } $url=http_build_query($test); echo $url; ?>">Acsesory</a>
						<a id="<?php if(isset($_GET['t4'])){echo 'on';}else{echo 'off';} ?>" href="catalog.php?<?php $test=$_GET; if(isset($_GET['t4'])){$test['t4']=null; } else{$test['t4']='item'; } $url=http_build_query($test); echo $url; ?>">Item</a>
						<a id="<?php if(isset($_GET['t5'])){echo 'on';}else{echo 'off';} ?>" href="catalog.php?<?php $test=$_GET; if(isset($_GET['t5'])){$test['t5']=null; } else{$test['t5']='decoration'; } $url=http_build_query($test); echo $url; ?>">Decoration</a>
					</div>
				</div>
			</div>
			<div id="catalog">
				<?php 
					while($card=mysqli_fetch_assoc($result))
					{
						?>
							<div id="card">
								<div id="previev">
									<a href="download.php?f=<?php echo $card['pack']; ?>"><img src="images/<?php echo $card['image.url']; ?>"></a>
								</div>
								<div id="description">
									<div id="name">
										<a href="download.php?f=<?php echo $card['pack']; ?>"><?php echo $card['name']; ?></a>
									</div>
									<div id="type">
										<span>
											Type <?php echo $card['type']; ?>
										</span>
									</div>
									<div id="stats">
										<span id="vievs" title="vievs">
											<?php echo $card['views']; ?>
										</span>
										<span>
											|
										</span>
										<span id="downloads" title="downloads">
										<?php echo $card['downloads']; ?>
										</span>
									</div>
									<div id="franchise">
										<span title="franchise">
											<a href="#"><?php echo $card['franchise']; ?></a>
										</span>
									</div>
								</div>
							</div>
						<?php
					}
				?>
			</div>
        </div>
        <div id="footer">

        </div>
    </div>
	
</body>
</html>
