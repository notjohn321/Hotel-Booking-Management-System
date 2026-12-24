
<?php
    $queryParams = $_GET;

    echo "<div class='pagination'>";

    if ($currentPage > 1)
    {
        $prevPage = $currentPage - 1;
        $queryParams['page'] = $prevPage;
        echo "<a href='?" . http_build_query($queryParams) . "'>Previous</a> ";
    }

    for($i = 1; $i <= $totalPages; $i++)
    {
        if($i == $currentPage)
        {
            echo "<strong>$i</strong> ";
        }
        else
        {
            $queryParams['page'] = $i;
            echo "<a href='?" . http_build_query($queryParams) . "'>$i</a> ";
        }
    }

    if ($currentPage < $totalPages)
    {
        $nextPage = $currentPage + 1;
        $queryParams['page'] = $nextPage;
        echo "<a href='?" . http_build_query($queryParams) . "'>Next</a>";
    }

    echo "</div>";
?>
