<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../../index.php");
        exit();
    }
    //checks if the user is an admin
    if($_SESSION['admin'] == 1)
    {
        echo "Works";
        header("location: ../../../index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/Hotel-Booking-Management-System/style.css">
    <script src="/Hotel-Booking-Management-System/accessibility.js" defer></script>
    <title>Booking</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Book a Reservation </h1>
    </div>

    <!-- Shows all the hotels that the user can pick -->
    <div class="body">
        <?php
            require_once("../../../Database/databaseFunctions.php");
        
            $db = connectToDB();

            //Pagination variables
            $recordsPerPage = 10;
            $currentPage = isset($_GET['page']) ? intval(value: $_GET['page']) : 1;
            if($currentPage < 1)
            {
                $currentPage = 1;
            }

            //calculate offset
            $offset = ($currentPage - 1) * $recordsPerPage;

            //count total records
            $totalStmt = $db->prepare(query: "SELECT COUNT(*) AS 'Total'
                                              FROM Hotel h;");

            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);


            $selectQuery = "SELECT 
                            h.HOTEL_ID,
                            h.hotel_Name AS 'Hotel Name',
                            h.hotel_TelNo AS 'Hotel Telephone Number',
                            a.address_LineOne||' '||coalesce(a.address_LineTwo||' ','')||a.address_City||' '||a.address_PostCode AS 'Address'
                            FROM Hotel h
                            INNER JOIN Address a ON (a.ADDRESS_ID = h.ADDRESS_ID)
                            LIMIT :recordsPerPage
                            OFFSET :offset;";

            $stmt = $db->prepare(query: $selectQuery);
            $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_TEXT);
            $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_TEXT);

            $result = $stmt->execute();

            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>Hotel Name</th>
                        <th>Hotel Telephone Number</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $name = $row['Hotel Name'];
                $telNo = $row['Hotel Telephone Number'];
                $address = $row['Address'];
                $hotelID = $row['HOTEL_ID'];

                echo "
                <tr>
                    <td>$name</td>
                    <td>$telNo</td>
                    <td>$address</td>
                    <td><a href='user-pick-guest.php?id=$hotelID'>Book</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "</table>";
            
            include("../../Objects/pagination.php");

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