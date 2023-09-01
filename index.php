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

// Установите количество элементов на странице

if (isMobileDevice()) {
	$itemsPerPage = 5;
} else {
	$itemsPerPage = 15;
}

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
$stmt = $induction->prepare("SELECT COUNT(*) as total FROM packs " . $query);
if ($stmt) {
    if (!empty($types)) {
        $stmt->bind_param(str_repeat("s", count($types)), ...$types);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $totalRows = $result->fetch_assoc()['total'];

    $totalPages = ceil($totalRows / $itemsPerPage);
}

$currentDate = date("Y-m-d H:i:s");

if (!empty($query)) {
    $query .= " AND";
}else{
    $query = "WHERE ";
}

$query .= " publication_date <= ?";



// Вывод данных из базы
$stmt = $induction->prepare("SELECT * FROM packs " . $query . " ORDER BY id DESC LIMIT ? OFFSET ?");

if ($stmt) {
    if (!empty($types)) {
        $typesCount = count($types);
        $typesString = str_repeat("s", $typesCount) . "sss";
        $params = array_merge([$typesString], $types, [$currentDate, $itemsPerPage, $offset]);
        $stmt->bind_param(...$params);
    } else {
        $stmt->bind_param("sss", $currentDate, $itemsPerPage, $offset);
    }

    $stmt->execute();
    $result = $stmt->get_result();
}

	
	if (isset($_GET['search'])) {
		$search = $_GET['search'];
	
		if (preg_match("/[A-Z  | a-z]+/", $search)) {

			//подщет количества записей в базе
			$stmt = $induction->prepare("SELECT COUNT(*) as total FROM packs WHERE name LIKE ? OR type LIKE ? OR franchise LIKE ? ");
			if ($stmt) {
			    $searchParam = '%' . $search . '%';
				$stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
			    

			    $stmt->execute();
			    $result = $stmt->get_result();
			    $totalRows = $result->fetch_assoc()['total'];

			    $totalPages = ceil($totalRows / $itemsPerPage);
			}

			$stmt = $induction->prepare("SELECT * FROM packs WHERE  ( name LIKE ? OR type LIKE ? OR franchise  LIKE ? ) AND publication_date <= ? ORDER BY id DESC LIMIT ? OFFSET ? ");
			
			if ($stmt) {
				$searchParam = '%' . $search . '%';
				$stmt->bind_param("ssssss", $searchParam, $searchParam, $searchParam ,$currentDate, $itemsPerPage, $offset);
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
	

	$categoriesSQL = $induction->prepare("SELECT type FROM `packs`".$cquery." GROUP BY type");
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
	
	$franchisesSQL = "SELECT franchise FROM `packs` GROUP BY franchise";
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

	function getTimeElapsed($publicationDateTime) {
		$currentDateTime = date("Y-m-d H:i:s");
		$publicationTimestamp = strtotime($publicationDateTime);
		$currentTimestamp = strtotime($currentDateTime);
		$timeDiff = $currentTimestamp - $publicationTimestamp;
	
		if ($timeDiff < 60) {
			// Если прошло менее минуты
			$timeElapsed = $timeDiff . " seconds";
		} elseif ($timeDiff < 3600) {
			// Если прошло менее часа
			$minutes = floor($timeDiff / 60);
			$timeElapsed = $minutes . " minutes";
		} elseif ($timeDiff < 86400) {
			// Если прошло менее суток
			$hours = floor($timeDiff / 3600);
			$timeElapsed = $hours . " hours";
		} elseif ($timeDiff < 604800) {
			// Если прошло менее недели
			$days = floor($timeDiff / 86400);
			$timeElapsed = $days . " days";
		}elseif ($timeDiff < 2592000) {
			// Если прошло менее месяца
			$weeks = floor($timeDiff / 604800);
			$timeElapsed = $weeks . " weeks";
		} elseif ($timeDiff < 31536000) {
			// Если прошло менее года
			$months = floor($timeDiff / 2592000);
			$timeElapsed = $months . " months";
		} else {
			// Если прошло более года
			$years = floor($timeDiff / 31536000);
			$timeElapsed = $years . " years";
		}
	
		return $timeElapsed;
	}
?>
<!DOCTYPE html>
<html>
<head>
	<title>Catalog</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
     crossorigin="anonymous"></script>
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
				include "templates/StylesForMobile/catalog.css";
			} else {
				include "templates/StylesForPc/style.css";
				include "templates/StylesForPc/catalog.css";
			}

		?>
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
										<a href="download.php?f=<?php echo $card['pack']; ?>"><?php echo ucfirst($card['name']); ?></a>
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
									<div >
										<span>
											<?php echo "Posted ".getTimeElapsed($card['publication_date'])." ago"; ?>
										</span>
										<span id="franchise" title="franchise">
											<a href="index.php?r=<?php echo $card['franchise']; ?>"><?php echo ucfirst($card['franchise']); ?></a>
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
