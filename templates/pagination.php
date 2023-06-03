<?php
if ($totalPages > 1) { // Проверка доступности пагинации
?>

<div id="pagination">
    <?php
    $queryParams = $_GET;
    unset($queryParams['page']);
    $queryString = http_build_query($queryParams);

    $startPage = max(1, $page - 2);
    $endPage = min($startPage + 4, $totalPages);

    $showFirstButton = !in_array(1, range($startPage, $endPage));

    // Кнопка возврата на самое начало
    if ($showFirstButton) {
        $firstPageLink = 'index.php?page=1';
        if (!empty($queryString)) {
            $firstPageLink .= '&' . $queryString;
        }
        ?>
        <a href="<?php echo $firstPageLink; ?>"><<</a>
    <?php
    }

    // Кнопка перехода на 1 страницу назад
    if ($page > 1) {
        $prevPageLink = 'index.php?page=' . ($page - 1);
        if (!empty($queryString)) {
            $prevPageLink .= '&' . $queryString;
        }
        ?>
        <a href="<?php echo $prevPageLink; ?>"><</a>
    <?php
    }

    for ($i = $startPage; $i <= $endPage; $i++) {
        $pageLink = 'index.php?page=' . $i;
        if (!empty($queryString)) {
            $pageLink .= '&' . $queryString;
        }

        // Проверка, является ли текущая страница текущей
        $currentPageClass = ($i == $page) ? 'current-page' : '';
        ?>
        <a href="<?php echo $pageLink; ?>" class="<?php echo $currentPageClass; ?>"><?php echo $i; ?></a>
    <?php
    }

    // Кнопка перехода на 1 страницу вперед
    if ($page < $totalPages) {
        $nextPageLink = 'index.php?page=' . ($page + 1);
        if (!empty($queryString)) {
            $nextPageLink .= '&' . $queryString;
        }
        ?>
        <a href="<?php echo $nextPageLink; ?>">></a>
    <?php
    }
    ?>
    <?php
    $startItem = ($page - 1) * $itemsPerPage + 1;
    $endItem = min($startItem + $itemsPerPage - 1, $totalRows);
    ?>
    <span class="pagination-info">
        <?php echo "$startItem-$endItem of $totalRows"; ?>
    </span>
</div>
<?php
}
?>