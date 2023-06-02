<div id="pagination">
    				<?php
    				$queryParams = $_GET; // Получение существующих GET-параметров
    				unset($queryParams['page']); // Удаление параметра "page" из списка параметров

    				$queryString = http_build_query($queryParams); // Создание строки запроса без параметра "page"

    				for ($i = 1; $i <= $totalPages; $i++) {
    				    $pageLink = 'index.php?page=' . $i;
    				    if (!empty($queryString)) {
    				        $pageLink .= '&' . $queryString; // Добавление существующих GET-параметров к ссылке пагинации
    				    }
    				    ?>
    				    <a href="<?php echo $pageLink; ?>"><?php echo $i; ?></a>
    				<?php
    				}
    				?>
				</div>