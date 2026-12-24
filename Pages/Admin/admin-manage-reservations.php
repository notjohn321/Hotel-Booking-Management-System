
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
    <title>Manage Reservations</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Manage Reservations </h1>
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
                                              FROM Booking b
                                              INNER JOIN Guest g ON (g.GUEST_ID = b.GUEST_ID)
                                              INNER JOIN Room r ON (r.ROOM_ID = b.ROOM_ID)
                                              INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = b.GUEST_ACCOUNT_ID)
                                              INNER JOIN RoomType rt ON (rt.ROOM_TYPE_ID = r.ROOM_TYPE_ID)
                                              INNER JOIN Hotel h ON (h.HOTEL_ID = r.HOTEL_ID);");

            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);

            $selectQuery = "SELECT b.BOOKING_ID AS 'Booking ID',
                            ga.guestAccount_Username AS 'Guest Account Username',
                            g.guest_FirstName||' '||coalesce(g.guest_MiddleName||' ','')||g.guest_LastName AS 'Guest Name',
                            g.guest_TelNo AS 'Telephone Number',
                            b.booking_NumOfGuests AS 'Number of Guests',
                            h.hotel_Name AS 'Hotel Name',
                            b.ROOM_ID AS 'Room ID',
                            rt.roomType_Desc AS 'Room Type',
                            b.booking_StartDate AS 'Booking Start Date',
                            b.booking_EndDate AS 'Booking End Date'
                            FROM Booking b
                            INNER JOIN Guest g ON (g.GUEST_ID = b.GUEST_ID)
                            INNER JOIN Room r ON (r.ROOM_ID = b.ROOM_ID)
                            INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = b.GUEST_ACCOUNT_ID)
                            INNER JOIN RoomType rt ON (rt.ROOM_TYPE_ID = r.ROOM_TYPE_ID)
                            INNER JOIN Hotel h ON (h.HOTEL_ID = r.HOTEL_ID)
                            ORDER BY b.BOOKING_ID
                            LIMIT :recordsPerPage
                            OFFSET :offset;";

            $stmt = $db->prepare(query: $selectQuery);

            $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_INTEGER);
            $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_INTEGER);

            $result = $stmt->execute();

            echo "<table>";
            echo "<thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Hotel Name</th>
                    <th>Guest Account Username</th>
                    <th>Guest Name</th>
                    <th>Guest Telephone Number</th>
                    <th>Room ID</th>
                    <th>Room Type</th>
                    <th># of Guests</th>
                    <th>Booking Start Date</th>
                    <th>Booking End Date</th>
                    <th colspan='2'>Actions</th>
                </tr>
            </thead>
            <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $bookingID = $row['Booking ID'];
                $guestAccountUsername = $row['Guest Account Username'];
                $guestName = $row['Guest Name'];
                $telNo = $row['Telephone Number'];
                $numOfGuests = $row['Number of Guests'];
                $hotelName = $row['Hotel Name'];
                $roomID = $row['Room ID'];
                $roomType = $row['Room Type'];
                $bookingStart = $row['Booking Start Date'];
                $bookingEnd = $row['Booking End Date'];

                echo "
                <tr>
                    <td>$bookingID</td>
                    <td>$hotelName</td>
                    <td>$guestAccountUsername</td>
                    <td>$guestName</td>
                    <td>$telNo</td>
                    <td>$roomID</td>
                    <td>$roomType</td>
                    <td>$numOfGuests</td>
                    <td>$bookingStart</td>
                    <td>$bookingEnd</td>
                    <td><a href='Update/admin-update-reservation-initial-info.php?id=$bookingID'>Update</a></td>
                    <td><a href='Delete/admin-delete-reservation.php?id=$bookingID'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "<tfoot>
                      <tr>
                          <colgroup>
                              <td colspan='13'><a href='Add/admin-add-reservation-initial-info.php'>Add New Reservation</a></td>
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
