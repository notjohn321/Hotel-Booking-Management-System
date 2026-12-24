
<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
    //Checks if the user is an admin.
    if($_SESSION['admin'] != 1)
    {
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">
    <script src="../../accessibility.js" defer></script>
    <title>Manage Hotels</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Manage Hotels </h1>
    </div>

    <div class="body">
        <?php
            require_once("../../Database/databaseFunctions.php");
        
            $db = connectToDB();

            //Pagination variables
            $recordsPerPage = 5;
            $currentPage = isset($_GET['page']) ? intval($_GET['page']) : 1;
            if($currentPage < 1)
            {
                $currentPage = 1;
            }

            //calculate offset
            $offset = ($currentPage - 1) * $recordsPerPage;

            //count total records
            $totalStmt = $db->prepare(query: "SELECT COUNT(*) AS 'Total'
                                              FROM Hotel;");

            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);

            $selectQuery = "SELECT 
                            h.HOTEL_ID AS 'Hotel ID',
                            h.hotel_Name AS 'Hotel Name',
                            a.address_LineOne||' '||coalesce(a.address_LineTwo||' ','')AS 'Address',
                            a.address_City AS 'City',
                            a.address_PostCode AS 'Post Code',
                            h.hotel_TelNo AS 'Phone Number'
                            FROM Hotel h
                            INNER JOIN Address a ON (a.ADDRESS_ID = h.ADDRESS_ID)
                            ORDER BY h.HOTEL_ID
                            LIMIT :recordsPerPage
                            OFFSET :offset;";

            $stmt = $db->prepare(query: $selectQuery);
            $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_INTEGER);
            $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_INTEGER);

            $result = $stmt->execute();

            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>Hotel ID</th>
                        <th>Hotel Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Post Code</th>
                        <th>Phone Number</th>
                        <th colspan='2'>Action</th>
                    </tr>
                </thead>
                <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $hotelID = $row['Hotel ID'];
                $name = $row['Hotel Name'];
                $address = $row['Address'];
                $city = $row['City'];
                $postCode = $row['Post Code'];
                $telNo = $row['Phone Number'];

                echo "
                <tr>
                    <td>$hotelID</td>
                    <td>$name</td>
                    <td>$address</td>
                    <td>$city</td>
                    <td>$postCode</td>
                    <td>$telNo</td>
                    <td><a href='Update/admin-update-hotel.php?id=$hotelID'>Update</a></td>
                    <td><a href='Delete/admin-delete-hotel.php?id=$hotelID'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "<tfoot>
                    <tr>
                        <colgroup>
                            <td colspan='8'><a href='Add/admin-add-hotel.php'>Add New Hotel</a></td>
                        </colgroup>
                    </tr>
                  </tfoot>";
            echo "</table>";

            //Pagination
            echo "<div class='pagination'>";

            if ($currentPage > 1)
            {
                $prevPage = $currentPage - 1;
                echo "<a href='?page=$prevPage'>Previous</a> ";
            }

            for($i = 1; $i <= $totalPages; $i++)
            {
                if($i == $currentPage)
                {
                    echo "<strong>$i</strong> ";
                }
                else
                {
                    echo "<a href='?page=$i'>$i</a> ";
                }
            }

            if ($currentPage < $totalPages)
            {
                $nextPage = $currentPage + 1;
                echo "<a href='?page=$nextPage'>Next</a>";
            }

            echo "</div>";

            $result->finalize();
            $totalResult->finalize();
            $db->close();

        ?>
    </div>

    <script>
        function loadHTML(url, elementID)
        {
            fetch(url)

                .then(response => response.text())

                .then(data => 
                {
                    document.getElementById(elementID).innerHTML = data;
                }) 

                .catch(error => console.error('Error loading HTML:', error));
        }

        loadHTML('/Hotel-Booking-Management-System/Pages/Objects/navbar.php', 'header');
    </script>
</body>
</html>
