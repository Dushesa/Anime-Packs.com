<?php include "db-conect.php";

$query = "";
$types = array();

foreach ($_GET as $value) {
    $query .= "type = ? OR ";
    $types[] = $value;
}

$query = rtrim($query, " OR ");

if (!empty($query)) {
    $query = "WHERE " . $query;
}

$stmt = $induction->prepare("SELECT * FROM mmc " . $query . " ORDER BY id DESC");

if ($stmt) {
    if (!empty($types)) {
        $stmt->bind_param(str_repeat("s", count($types)), ...$types);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    // Далее можно обрабатывать результат запроса
} else {
    // Обработка ошибки подготовки запроса
}

	
	if (isset($_GET['search'])) {
		$search = $_GET['search'];
	
		if (preg_match("/[A-Z  | a-z]+/", $search)) {
			$stmt = $induction->prepare("SELECT * FROM mmc WHERE name LIKE ? OR type LIKE ? OR franchise LIKE ?");
			
			if ($stmt) {
				$searchParam = '%' . $search . '%';
				$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
				$stmt->execute();
				$result = $stmt->get_result();
				
				// остальной код обработки результата запроса
			} else {
				// обработка ошибки подготовки запроса
			}
		}
	}
	
	$categories = array(
		't1' => 'weapon',
		't2' => 'mobs',
		't3' => 'accesory',
		't4' => 'item',
		't5' => 'decoration'
	);
	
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
		#list a:hover{
			background-color: #cccccc;
    		transition: .25s;
		}
		#list a{
			transition: .25s;
			color: #444444;
			list-style-type: none;
  			margin: 0;
  			padding: 5px;
			display:inline-block;
		}
		#off{
			border-radius:5px;
		}
		#on{
			border-radius:20px;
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
        <?php include "templates/header.html"; ?>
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
					<?php foreach ($categories as $param => $value): ?>
    					<a id="<?php echo isset($_GET[$param]) ? 'on' : 'off'; ?>" href="catalog.php?<?php
    					    $test = $_GET;
    					    if (isset($_GET[$param])) {
    					        $test[$param] = null;
    					    } else {
    					        $test[$param] = $value;
    					    }
    					    $url = http_build_query($test);
    					    echo $url;
    					?>"><?php echo ucfirst($value); ?></a>
						<?php endforeach; ?>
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
		<?php include "templates/footer.html"; ?>
    </div>
	
</body>
</html>
