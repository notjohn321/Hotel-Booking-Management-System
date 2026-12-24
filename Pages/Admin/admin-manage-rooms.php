
<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
    //checks if the user is an admin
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
    <title>Manage Rooms</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Manage Rooms </h1>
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
                                              FROM Room r
                                              INNER JOIN Hotel h ON (h.HOTEL_ID = r.HOTEL_ID)
                                              INNER JOIN RoomType rt ON (rt.ROOM_TYPE_ID = r.ROOM_TYPE_ID);");

            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);

            $selectQuery = "SELECT r.HOTEL_ID AS 'Hotel ID',
                            h.hotel_Name AS 'Hotel Name',
                            r.ROOM_ID AS 'Room ID',
                            rt.roomType_Desc AS 'Room Type',
                            r.room_MaxGuests AS 'Max Guests',
                            r.room_Beds AS 'Beds',
                            r.room_PricePerNightInPence AS 'Price Per Night (p)'
                            FROM Room r
                            INNER JOIN Hotel h ON (h.HOTEL_ID = r.HOTEL_ID)
                            INNER JOIN RoomType rt ON (rt.ROOM_TYPE_ID = r.ROOM_TYPE_ID)
                            ORDER BY r.ROOM_ID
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
                        <th>Room ID</th>
                        <th>Room Type</th>
                        <th>Max # of Guests Allowed</th>
                        <th># of Beds</th>
                        <th>Price Per Night (p)</th>
                        <th colspan='2'>Actions</th>
                    </tr>
                </thead>
                <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $hotelID = $row['Hotel ID'];
                $hotelName = $row['Hotel Name'];
                $roomID = $row['Room ID'];
                $roomType = $row['Room Type'];
                $maxGuests = $row['Max Guests'];
                $beds = $row['Beds'];
                $pricePerNight = $row['Price Per Night (p)'];

                echo "
                <tr>
                    <td>$hotelID</td>
                    <td>$hotelName</td>
                    <td>$roomID</td>
                    <td>$roomType</td>
                    <td>$maxGuests</td>
                    <td>$beds</td>
                    <td>$pricePerNight</td>
                    <td><a href='Update/admin-update-room.php?id=$roomID'>Update</a></td>
                    <td><a href='Delete/admin-delete-room.php?id=$roomID'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "<tfoot>
                    <tr>
                        <colgroup>
                            <td colspan='9'><a href='Add/admin-add-room.php'>Add New Room</a></td>
                        </colgroup>
                    </tr>
                  </tfoot>";
            echo "</table>";

            //Pagination
            include("../../Pages/Objects/pagination.php");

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
