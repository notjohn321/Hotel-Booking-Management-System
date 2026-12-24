<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../../index.php");
        exit();
    }
    //Checks if the user is an admin.
    if($_SESSION['admin'] != 1)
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
    <link rel="stylesheet" href="../../../style.css">
    <script src="../../../accessibility.js" defer></script>
    <title>Update Reservation</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");
    
        $bookingID = $_GET['bookingID'];
        $bookingDetails = getBookingDetails($bookingID);
        
        $hotelID = $_GET['hotelID'];
        $guestAccountID = $_GET['guestAccountID'];

        $guestProfileSelectedID = $bookingDetails['GUEST_ID'];

        $username = getAccountUsername($guestAccountID);

        if(isset($_POST['pickRoom']))
        {
            if($_POST['guestProfiles'] == "-1")
            {
                echo '<div class="warning"><p>Please pick a profile.</p></div>';
            }
            else
            {
                $roomID = $_POST['pickRoom'];
                $guestID = $_POST['guestProfiles'];

                header("Location: admin-update-reservation.php?bookingID=$bookingID&hotelID=$hotelID&guestAccountID=$guestAccountID&guestID=$guestID&roomID=$roomID");
                exit();
            }
        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1> Update reservation</h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <legend>Booking Information</legend>

                <label class="form-label" for="guestProfiles">Guest Profile:</label>
                <?php dropdownGuestProfilesSelected($username, $guestProfileSelectedID)?>

                <label class="form-label" for="rooms">Rooms:</label>
                <?php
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
                                                      INNER JOIN RoomType rt ON (r.ROOM_TYPE_ID = rt.ROOM_TYPE_ID)
                                                      WHERE r.HOTEL_ID = :hotel_ID;");

                    $totalStmt->bindValue(param: ":hotel_ID", value: $hotelID, type: SQLITE3_TEXT);

                    $totalResult = $totalStmt->execute();
                    $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
                    $totalRecords = $totalRow['Total'];
                    $totalPages = ceil($totalRecords / $recordsPerPage);

                    $selectQuery = "SELECT r.ROOM_ID,
                                    r.room_Beds AS 'Beds',
                                    r.room_MaxGuests AS 'Max Guests',
                                    r.room_PricePerNightInPence AS 'Price Per Night (p)',
                                    rt.roomType_Desc AS 'Room Type'
                                    FROM Room r
                                    INNER JOIN RoomType rt ON (r.ROOM_TYPE_ID = rt.ROOM_TYPE_ID)
                                    WHERE r.HOTEL_ID = :hotel_ID
                                    ORDER BY r.ROOM_ID
                                    LIMIT :recordsPerPage
                                    OFFSET :offset;";

                    $stmt = $db->prepare(query: $selectQuery);

                    $stmt->bindValue(param: ":hotel_ID", value: $hotelID, type: SQLITE3_TEXT);
                    $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_INTEGER);
                    $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_INTEGER);

                    $result = $stmt->execute();

                    echo "<table>";
                    echo "<thead>
                            <tr>
                                <th>Room ID</th>
                                <th>Beds</th>
                                <th>Max Guests</th>
                                <th>Price Per Night (p)</th>
                                <th>Room Type</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>";

                    while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
                    {
                        $ROOM_ID = $row['ROOM_ID'];
                        $beds = $row['Beds'];
                        $maxGuests = $row['Max Guests'];
                        $priceInPence = $row['Price Per Night (p)'];
                        $price = $priceInPence / 100;
                        $roomType = $row['Room Type'];
                
                        echo "
                        <tr>
                            <td>$ROOM_ID</td>
                            <td>$beds</td>
                            <td>$maxGuests</td>
                            <td>£$price</td>
                            <td>$roomType</td>
                            <td><button type='submit' name='pickRoom' value='$ROOM_ID' class='form-button'>Pick</button></td>
                        </tr>";
                    }
                    echo "</tbody>";
                    echo "</table>";

                    //Pagination
                    $paginationURL = "?bookingID=$bookingID&hotelID=$hotelID&guestAccountID=$guestAccountID&page=";

                    echo "<div class='pagination'>";

                    if ($currentPage > 1)
                    {
                        $prevPage = $currentPage - 1;
                        echo "<a href='{$paginationURL}$prevPage'>Previous</a> ";
                    }

                    for($i = 1; $i <= $totalPages; $i++)
                    {
                        if($i == $currentPage)
                        {
                            echo "<strong>$i</strong> ";
                        }
                        else
                        {
                            echo "<a href='{$paginationURL}$i'>$i</a> ";
                        }
                    }

                    if ($currentPage < $totalPages)
                    {
                        $nextPage = $currentPage + 1;
                        echo "<a href='{$paginationURL}$nextPage'>Next</a>";
                    }

                    echo "</div>";
                
                    $result->finalize();
                    $totalResult->finalize();
                    $db->close();
                
                ?>
                
            </fieldset>
        </form>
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
