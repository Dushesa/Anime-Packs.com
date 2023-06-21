<?php include "db-conect.php";

// Установите количество элементов на странице
$itemsPerPage = 15;

// Получите текущую страницу из строки запроса
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Вычислите смещение для запроса
$offset = ($page - 1) * $itemsPerPage;



$query = "";
$types = array();
foreach ($_GET as $key => $value) {
	if($key=='r'){
		$types[] = $value;
	}
    if ($key !== 'page' && $key !=='r') {
        $query .= "type = ? OR ";
        $types[] = $value;
    }
}
$query = rtrim($query, " OR ");
foreach ($_GET as $key => $value) {
	if ($key !== 'page' && $key =='r') {
		if(!empty($query)){
        	$query = "franchise = ? AND ($query) ";
		}else{
			$query .= "franchise = ?";
		}
    }
}

if (!empty($query)) {
    $query = "WHERE " . $query;
}



//подщет количества записей в базе
$stmt = $induction->prepare("SELECT COUNT(*) as total FROM mmc " . $query);
if ($stmt) {
    if (!empty($types)) {
        $stmt->bind_param(str_repeat("s", count($types)), ...$types);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $totalRows = $result->fetch_assoc()['total'];

    $totalPages = ceil($totalRows / $itemsPerPage);
}

//вывод данных с базы
$stmt = $induction->prepare("SELECT * FROM mmc " . $query . " ORDER BY id DESC LIMIT ? OFFSET ?");

if ($stmt) {
    if (!empty($types)) {
		$typesCount = count($types);
		$typesString = str_repeat("s", $typesCount). "ss";
		$params = array_merge([$typesString], $types, [$itemsPerPage, $offset]);
		$stmt->bind_param(...$params);
	} else {
		$stmt->bind_param("ss", $itemsPerPage, $offset);
	}

    $stmt->execute();
    $result = $stmt->get_result();
}

	
	if (isset($_GET['search'])) {
		$search = $_GET['search'];
	
		if (preg_match("/[A-Z  | a-z]+/", $search)) {

			//подщет количества записей в базе
			$stmt = $induction->prepare("SELECT COUNT(*) as total FROM mmc WHERE name LIKE ? OR type LIKE ? OR franchise LIKE ? ");
			if ($stmt) {
			    $searchParam = '%' . $search . '%';
				$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
			    

			    $stmt->execute();
			    $result = $stmt->get_result();
			    $totalRows = $result->fetch_assoc()['total'];

			    $totalPages = ceil($totalRows / $itemsPerPage);
			}

			$stmt = $induction->prepare("SELECT * FROM mmc WHERE name LIKE ? OR type LIKE ? OR franchise  LIKE ?  ORDER BY id DESC LIMIT ? OFFSET ? ");
			
			if ($stmt) {
				$searchParam = '%' . $search . '%';
				$stmt->bind_param("sssss", $searchParam, $searchParam, $searchParam, $itemsPerPage, $offset);
				$stmt->execute();
				$result = $stmt->get_result();
			}
		}
	}

	$cquery = "";
	if (isset($_GET['r'])) {
		$cquery = "WHERE franchise = ?";
		$ctype = $_GET['r'];
	}
	

	$categoriesSQL = $induction->prepare("SELECT type FROM `mmc`".$cquery." GROUP BY type");
	if (!empty($ctype)) {
		$categoriesSQL->bind_param("s", $ctype);
	}
	$categoriesSQL->execute();
	$categoriesRes = $categoriesSQL->get_result();
	$categories = array();
	$csort = "";
	if ($categoriesRes->num_rows > 0) {
		$counter = 1;
	
		// Чтение данных из базы и запись в массив
		while ($row = $categoriesRes->fetch_assoc()) {
			// Создание ключа в формате 't' + номер
			$ckey = 't' . $counter;
	
			// Запись данных в массив под соответствующим ключом
			$categories[$ckey] = $row['type'];
	
			$csort .= "!isset(\$_GET['$ckey']) &&";
	
			$counter++;
		}
	} else {
		echo "Нет данных в базе.";
	}
	
	$csort = rtrim($csort, " && ");
	
	$franchisesSQL = "SELECT franchise FROM `mmc` GROUP BY franchise";
	$franchisesRes = $induction->query($franchisesSQL);
	$franchises = array();
	$fsort = "";
	if ($franchisesRes->num_rows > 0) {
	
		// Чтение данных из базы и запись в массив
		while ($row = $franchisesRes->fetch_assoc()) {
	
			// Запись данных в массив под соответствующим ключом
			$franchises[] = $row['franchise'];
	
	
		}
	} else {
		echo "Нет данных в базе.";
	}
	
?>
<!DOCTYPE html>
<html>
<head>
	<title>Catalog</title>
    <link rel="stylesheet" type="text/css" href="style.css">
	<meta name="viewport" content=" user-scalable=no">
	<style>
		@font-face {
    		font-family: 'Roboto';
    		font-weight: normal;
    		font-style: normal;
    		src: local('Roboto'), local('Roboto-Regular'), url('fonts/Roboto-Regular.woff') format('woff');
		}
		@font-face {
 		   font-family: 'Roboto';
 		   font-weight: bold;
    		font-style: normal;
    		src: local('Roboto Bold'), local('Roboto-Bold'), url('fonts/Roboto-Bold.woff') format('woff');        
		}
		#catalog{
    		display: grid;
    		grid-gap: 10px;
    		grid-template-columns: repeat(3, 1fr);

		}
		@media screen and (max-width: 980px) {
  			#catalog {
    			grid-template-columns: repeat(2, 1fr);
  			}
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
			font-family: 'Roboto';
    		font-size: 125%; 
   			font-weight:bold;
		}
		#type{
			font-family: 'Roboto';
			text-align:center;
		}
		#stats{
			font-family: 'Roboto';
			text-align:center;
		}
		#vievs::before{
			content: "";
  			background-image: url('images/Eye.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-5px;
		}
		#downloads::before{
			content: "";
  			background-image: url('images/Download.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-5px;
		}
		#franchise{
			font-family: 'Roboto';
			text-align:right;
		}
		#franchise:before{
			content: "from:";
		}
		#franchise a{
			font-family: 'Roboto';
			font-weight:bold;
		}
		#menu{
			padding-bottom:20px;
		}
		#menu form{
			width:100%;
			border:none;
			border-radius:15px;
			font-size:125%;
		}
		#search input{
			width: calc(100% - 20px);
			font-family: 'Roboto';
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
		#oplist{
			padding:10px;
		}
		#categorys{
    		width: 100%;
			font-family: 'Roboto';
			border:none;
			border-radius:15px;
			background-color:#dddddd;
			font-size:125%;
			margin-top:10px;
		}
		#franchises{
			font-family: 'Roboto';
			border:none;
			border-radius:15px;
			background-color:#dddddd;
			font-size:125%;
			margin-top:10px;
		}
		#symb{
			float:right;
		}
		#symbf{
			float:right;
		}
		.symb-on:before{
			content: "";
  			background-image: url('images/1.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-3px;
		}
		.symb-off:before{
			content: "";
  			background-image: url('images/2.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-3px;
		}
		#list{
			margin: 0;
			padding: 5px;
    		display: grid;
    		grid-gap: 10px;
    		grid-template-columns: repeat(5, 1fr);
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
		#listf{
			margin: 0;
			padding: 5px;
    		display: grid;
    		grid-gap: 10px;
    		grid-template-columns: repeat(5, 1fr);
		}
		#listf a:hover{
			background-color: #cccccc;
    		transition: .25s;
		}
		#listf a{
			transition: .25s;
			color: #444444;
			list-style-type: none;
  			margin: 0;
  			padding: 5px 10px ;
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
			content: "";
  			background-image: url('images/on.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-2px;
			margin-right:5px;
		}
		#off:before{
			content: "";
  			background-image: url('images/off.png');
  			background-size: cover;
  			width: 20px;
  			height: 20px;
  			display: inline-block;
    		margin-bottom:-2px;
			margin-right:5px;
		}
		#pagination {
        	padding: 10px;
    	}
		#pagination a {
        	display: inline-block;
        	padding: 5px 10px;
        	background-color: none;
        	color: #444444;
        	text-decoration: none;
			border-radius: 10px;
			font-family: 'Roboto';
    	}
    	#pagination a:hover:not(.current-page) {
			color: #111111;
    	    background-color: #cccccc;
			font-weight: bold;
    	}
    	#pagination .current-page {
			font-weight: bold;
    	    background-color: #313E7C;
    	    color: #ffffff;
			border-radius: 10px;
			font-family: 'Roboto';
    	}
		.pagination-info{
			font-family: 'Roboto';
			float:right;
			padding: 5px 10px;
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
				<div id="sort">

				<div id="franchises" style="display:<?php if(isset($_GET['search'])){echo 'none';} ?>;">
						<div id="oplist" onclick="franchises()">
							Franchises
							<span id="symbf" class="<?php if (!isset($_GET['r'])) { echo 'symb-off';} else{ echo 'symb-on'; } ?>">

							</span>
						</div>
						<div id="listf" style="display:<?php if (!isset($_GET['r'])) { echo 'none';} ?>;">
						<?php foreach ($franchises as $param => $value): ?>
    						<a id="<?php if (isset($_GET['r']) && $_GET['r'] == $value) {echo 'on';}else{echo 'off';} ?>" href="index.php?<?php
    						    $test = $_GET;
								unset($test['page']);
    						    if (isset($_GET['r']) && $_GET['r'] == $value) {
    						        $test['r'] = null;
    						    } else {
    						        $test['r'] = $value;
    						    }
    						    $url = http_build_query($test);
    						    echo $url;
    						?>"><?php echo ucfirst($value); ?></a>
							<?php endforeach; ?>
						</div>
						<script>
							function franchises(){
								var hisof = document.getElementById('listf');
								var symbf = document.getElementById('symbf');



								if(hisof.style.display === 'none'){
									hisof.style.display = '';
									symbf.className ='symb-on';
								} else{
									hisof.style.display = 'none';
									symbf.className ='symb-off';
								}
							}
						</script>
					</div>
					
					<div  id="categorys" style="display:<?php if(isset($_GET['search'])){echo 'none';} ?>;">
						<div id="oplist" onclick="categoruys()">
							Categorys
							<span id="symb" class="symb-on">

							</span>
						</div>
						<div id="list" style="display:<?php eval("if ($csort) { echo '';}") ?>;">
						<?php foreach ($categories as $param => $value): ?>
    						<a id="<?php echo isset($_GET[$param]) ? 'on' : 'off'; ?>" href="index.php?<?php
    						    $test = $_GET;
								unset($test['page']);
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
						<script>
							function categoruys(){
								var hiso = document.getElementById('list');
								var symb = document.getElementById('symb');



								if(hiso.style.display === 'none'){
									hiso.style.display = '';
									symb.className ='symb-on';
								} else{
									hiso.style.display = 'none';
									symb.className ='symb-off';
								}
							}
						</script>
					</div>
				</div>
			</div>
			<?php include "templates/pagination.php"; ?>
			<div id="catalog">
				<?php 
					while($card=mysqli_fetch_assoc($result))
					{
						?>
							<div id="card">
								<div id="previev">
									<a href="download.php?f=<?php echo $card['pack']; ?>"><img src="content/images/<?php echo $card['image.url']; ?>"></a>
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
											<a href="index.php?r=<?php echo $card['franchise']; ?>"><?php echo $card['franchise']; ?></a>
										</span>
									</div>
								</div>
							</div>
						<?php
					}
				?>
			</div>
			<?php include "templates/pagination.php"; ?>
        </div>
		<?php include "templates/footer.html"; ?>
    </div>
	
</body>
</html>
