<?php include "db-conect.php";

if (isset($_GET['fbclid'])) {
    unset($_GET['fbclid']);
}

// Установите количество элементов на странице

	$itemsPerPage = 15;


// Получите текущую страницу из строки запроса
$page = isset($_GET['page']) ? $_GET['page'] : 1;

// Вычислите смещение для запроса
$offset = ($page - 1) * $itemsPerPage;



$query = "";
$types = array();
$franchise = '';

foreach ($_GET as $key => $value) {
    if ($key == 'r') {
        $franchise = $value;
    } elseif ($key !== 'page') {
        $query .= "type = ? OR ";
        $types[] = $value;
    }
}

if (!empty($query)) {
    $query = rtrim($query, " OR ");
}

if (!empty($franchise)) {
    if (!empty($query)) {
        $query = "(". $query .") AND franchise = ?";
    } else {
        $query .= "franchise = ?";
    }
    $types[] = $franchise; // Добавляем значение 'franchise' в массив типов
}

if (!empty($query)) {
    $query = "WHERE " . $query;
}


//подщет количества записей в базе
$currentDate = date("Y-m-d H:i:s");

if (!empty($query)) {
    $query .= " AND";
}else{
    $query = "WHERE ";
}

$query .= " publication_date <= ?";

$stmt = $induction->prepare("SELECT COUNT(*) as total FROM packs " . $query);
if ($stmt) {
    if (!empty($types)) {
        array_push($types, $currentDate);
        $stmt->bind_param(str_repeat("s", count($types)), ...$types);
    } else {
        $stmt->bind_param("s", $currentDate);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $totalRows = $result->fetch_assoc()['total'];

    $totalPages = ceil($totalRows / $itemsPerPage);
}



// Вывод данных из базы
$stmt = $induction->prepare("SELECT * FROM packs " . $query . " ORDER BY id DESC LIMIT ? OFFSET ?");

if ($stmt) {
    if (!empty($types)) {
        $typesCount = count($types);
        $typesString = str_repeat("s", $typesCount) . "ss";
		$params = array_merge($types, [$itemsPerPage, $offset]);
		$stmt->bind_param($typesString, ...$params);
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
	<title>MineAnimeCreations - resource packs catalog<?php if($page > 1){ echo ' page '. $page; } ?></title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
	<?php if($page > 1){ echo '<link rel="prev" href="http://www.mineanimecreations.com/index.php?page=' . ($page - 1) . '">'; } ?>
  	<?php if($page < $totalPages){ echo '<link rel="next" href="http://www.mineanimecreations.com/index.php?page=' . ($page + 1) . '">'; } ?>
	<meta name="description" content="MineAnimeCreations is truly a unique and innovative project that merges the world of anime and the gaming universe of Minecraft. This project is dedicated to creating high-quality 3D resource packs inspired by various anime titles, giving players the opportunity to bring their favorite anime worlds to life in Minecraft.">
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

			
				include "templates/StylesForPc/style.css";
				include "templates/StylesForPc/catalog.css";
			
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
        <div id="AD">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
     crossorigin="anonymous"></script>
<!-- catalogPageTop -->
<ins class="adsbygoogle"
     style="margin:10px;display:block"
     data-ad-client="ca-pub-3448597201594127"
     data-ad-slot="4294163375"
     data-ad-format="horizontal"
     data-full-width-responsive="true"></ins>
<script>
     (adsbygoogle = window.adsbygoogle || []).push({});
</script>
        </div>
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
			<div>
				<a href="commission.php">
					<img width="100%" style="border-radius:15px;" src="images/commission.png" alt="commission banner">
				</a>
			</div>
			<div>
			    <h1>Catalog<?php if($page > 1){ echo ' page '. $page; } ?></h1>
			</div>
			<?php include "templates/pagination.php"; ?>
			<div id="catalog">
				<?php 
				    $i=0;
					while($card=mysqli_fetch_assoc($result))
					{
					    $i++;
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
					    if($i % 7 == 2){
						    ?>
						    <div id="AD">
						        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
                                    crossorigin="anonymous"></script>
                                <!-- catalogPageCard -->
                                <ins class="adsbygoogle"
                                    style="margin:10px;display:block"
                                    data-ad-client="ca-pub-3448597201594127"
                                    data-ad-slot="8524820914"
                                    data-ad-format="rectangle"
                                    data-full-width-responsive="true"></ins>
                                <script>
                                    (adsbygoogle = window.adsbygoogle || []).push({});
                                </script>
						    </div>
						    <?php
					    }
					    
						if($i == 4){
						    ?>
						    <div id="discord-banner">
							<iframe src="https://discordapp.com/widget?id=1076832068497068143&amp;theme=dark" width="100%" height="100%" allowtransparency="true" frameborder="0"></iframe>
						    </div>
						    <?php
					    }
					}
				?>
			</div>
		<?php include "templates/pagination.php"; ?>
		<div id="AD">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
            crossorigin="anonymous"></script>
            <!-- catalogPageBotoom -->
            <ins class="adsbygoogle"
                style="margin:10px;display:block"
                data-ad-client="ca-pub-3448597201594127"
                data-ad-slot="7363465253"
                data-ad-format="horizontal"
                data-full-width-responsive="true"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>
		<div>
			<p><strong>MineAnimeCreations</strong> is truly a unique and innovative project that merges the world of anime and the gaming universe of Minecraft. This project is dedicated to creating high-quality 3D resource packs inspired 	by various anime titles, giving players the opportunity to bring their favorite anime worlds to life in Minecraft.</p> 
			<p>With meticulously crafted 3D models and textures, MineAnimeCreations allows players to bring elements of their favorite anime series directly into their gaming worlds. Whether it's weapons from "Attack on Titans", clothing from "Naruto", or even buildings from "Spirited Away", this project goes all out to ensure the best quality and detail.</p> 
			<p>It's important to note that MineAnimeCreations isn't just about creating resource packs. It's a project that aims to create a community of anime and Minecraft enthusiasts who share a common passion for creativity and gaming art. It's a place where fans can come together to create, share ideas, and enjoy their favorite anime worlds in a new light.</p> 
			<p>Additionally, MineAnimeCreations actively communicates with its community through various social platforms. They regularly update their website with new models and textures, and also showcase their works on YouTube and TikTok. This allows them to receive feedback from their community and improve their works.</p> 
			<p>In the end, MineAnimeCreations is not just a project, it's a movement. It's a movement for those who want to see their favorite anime worlds come alive in Minecraft. It's a movement for those who want to be part of something bigger. And it's a movement for those who want to bring a little bit of anime magic into their gaming world.</p> 
			<p>But what makes MineAnimeCreations truly special? It's their pursuit of perfection. Every model, every texture is created with love and care. They strive for each element to be as accurate and detailed as possible. They don't just create models - they bring the world of anime to life.</p> 
			<p>And that's not all. MineAnimeCreations also strives to be accessible to everyone. They offer their resource packs for free so that everyone can enjoy them. They believe that everyone should have the opportunity to experience the joy of playing with their amazing resource packs.</p> 
			<p>In conclusion, it can be said that MineAnimeCreations is more than just a project. It's a platform for creativity. It's a community for idea exchange. And it's a place for those who want to see their favorite anime world come alive in Minecraft.</p>
		</div>
		<div id="AD">
            <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3448597201594127"
            crossorigin="anonymous"></script>
            <!-- catalogPageBottom2 -->
            <ins class="adsbygoogle"
                style="margin:10px;display:block"
                 data-ad-client="ca-pub-3448597201594127"
                 data-ad-slot="8569284456"
                 data-ad-format="horizontal"
                 data-full-width-responsive="true"></ins>
            <script>
                (adsbygoogle = window.adsbygoogle || []).push({});
            </script>
        </div>
        </div>
		<?php include "templates/footer.html"; ?>
    </div>
</body>
</html>
