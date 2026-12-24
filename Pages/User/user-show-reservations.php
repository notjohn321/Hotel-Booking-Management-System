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
    if($_SESSION['admin'] == 1)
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
    <link rel="stylesheet" href="/Hotel-Booking-Management-System/style.css">
    <script src="/Hotel-Booking-Management-System/accessibility.js" defer></script>
    <title>Reservations</title>
</head>
<body>
    <div id="header"> </div>

    <div class="heading">
        <h1> Current Reservations </h1>
    </div>

    <div class="body">
        <?php
        require_once("../../Database/databaseFunctions.php");
        
        $db = connectToDB();

        //Pagination variables
        $recordsPerPage = 5;
        $currentPage = isset($_GET['page']) ? intval(value: $_GET['page']) : 1;
        if($currentPage < 1)
        {
            $currentPage = 1;
        }

        //calculate offset
        $offset = ($currentPage - 1) * $recordsPerPage;

        //count total records
        $totalStmt = $db->prepare(query: "SELECT COUNT(*) AS 'Total'
                                          FROM Booking g 
                                          INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = g.GUEST_ACCOUNT_ID)
                                          WHERE ga.guestAccount_Username = :username;");

        $totalStmt->bindValue(param: ":username", value: $_SESSION['username'], type: SQLITE3_TEXT);
        $totalResult = $totalStmt->execute();
        $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
        $totalRecords = $totalRow['Total'];
        $totalPages = ceil($totalRecords / $recordsPerPage);

        $selectQuery = "SELECT 
                        b.BOOKING_ID AS 'Booking ID',
                        g.guest_FirstName||' '||coalesce(g.guest_MiddleName||'','')||' '||g.guest_LastName AS 'Guest Name',
                        g.guest_TelNo AS 'Guest Telephone Number',
                        b.booking_NumOfGuests AS 'Number of Guests',
                        h.hotel_Name AS 'Hotel Name',
                        r.ROOM_ID AS 'Room ID',
                        rt.roomType_Desc AS 'Room Type',
                        b.booking_StartDate AS 'Booking Start Date',
                        b.booking_EndDate AS 'Booking End Date' 
                        FROM Booking b 
                        INNER JOIN Guest g ON (g.GUEST_ID = b.GUEST_ID),
                        GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = b.GUEST_ACCOUNT_ID),
                        Room r ON (r.ROOM_ID = b.ROOM_ID),
                        Hotel h ON (h.HOTEL_ID = r.HOTEL_ID),
                        RoomType rt ON (rt.ROOM_TYPE_ID = r.ROOM_TYPE_ID)
                        WHERE ga.guestAccount_Username = :username
                        LIMIT :recordsPerPage
                        OFFSET :offset;";

        $stmt = $db->prepare(query : $selectQuery);
        $stmt->bindValue(param: ":username", value: $_SESSION['username'], type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_TEXT);
        $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_TEXT);

        $result = $stmt->execute();

        echo "<table>";
        echo "<thead>
                <tr>
                    <th>Guest Name</th>
                    <th>Guest Telephone Number</th>
                    <th>Number of Guests</th>
                    <th>Hotel Name</th>
                    <th>Room ID</th>
                    <th>Room Type</th>
                    <th>Booking Start Date</th>
                    <th>Booking End Date</th>
                    <th colspan='2'>Actions</th>
                </tr>
            </thead>
            <tbody>";


        while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
        {
            $bookingID = $row['Booking ID'];
            $name = $row['Guest Name'];
            $telNo = $row['Guest Telephone Number'];
            $guestNum = $row['Number of Guests'];
            $hotelName = $row['Hotel Name'];
            $roomID = $row['Room ID'];
            $roomType = $row['Room Type'];
            $bookingStart = $row['Booking Start Date'];
            $bookingEnd = $row['Booking End Date'];

            echo "
            <tr>
                <td>$name</td>
                <td>$telNo</td>
                <td>$guestNum</td>
                <td>$hotelName</td>
                <td>$roomID</td>
                <td>$roomType</td>
                <td>$bookingStart</td>
                <td>$bookingEnd</td>
                <td><a href='Update/user-update-reservation-initial-info.php?id=$bookingID'>Edit</a></td>
                <td><a href='user-cancel-reservation.php?id=$bookingID'>Cancel</a></td>
            </tr>";
        }

        echo "</table>";

        include("../Objects/pagination.php");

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
        loadHTML('/Hotel-Booking-Management-System/Pages/Objects/pagination.php', 'pagination');
    </script>
</body>
</html>