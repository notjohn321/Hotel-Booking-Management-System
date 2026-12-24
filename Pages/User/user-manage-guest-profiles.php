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
    <link rel="stylesheet" href="../../style.css">
    <script src="../../accessibility.js" defer></script>
    <title>Profiles</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Manage Guest Profiles </h1>
    </div>

    <div class="body">
        <?php
            require_once("../../Database/databaseFunctions.php");
        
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
                                              FROM Guest g 
                                              INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = g.GUEST_ACCOUNT_ID)
                                              WHERE ga.guestAccount_Username = :username;");

            $totalStmt->bindValue(param: ":username", value: $_SESSION['username'], type: SQLITE3_TEXT);
            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);

            $selectQuery = "SELECT
                            g.GUEST_ID AS 'Guest ID',
                            g.guest_FirstName||' '||coalesce(g.guest_MiddleName||' ','')||g.guest_LastName AS 'Guest Name',
                            g.guest_TelNo AS 'Guest Telephone Number'
                            FROM Guest g
                            INNER JOIN GuestAccount ga ON (ga.GUEST_ACCOUNT_ID = g.GUEST_ACCOUNT_ID)
                            WHERE ga.guestAccount_Username = :username
                            ORDER BY ga.GUEST_ACCOUNT_ID
                            LIMIT :recordsPerPage
                            OFFSET :offset;";

            $stmt = $db->prepare(query: $selectQuery);
            $stmt->bindValue(param: ':username', value: $_SESSION['username'], type: SQLITE3_TEXT);
            $stmt->bindValue(param: ':recordsPerPage', value: $recordsPerPage, type: SQLITE3_TEXT);
            $stmt->bindValue(param: ':offset', value: $offset, type: SQLITE3_TEXT);

            $result = $stmt->execute();

            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>Guest Name</th>
                        <th>Guest Telephone Number</th>
                        <th colspan='2'>Action</th>
                    </tr>
                </thead>
                <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $guestID = $row['Guest ID'];
                $guestName = $row['Guest Name'];
                $guestTelNo = $row['Guest Telephone Number'];

                echo "
                <tr>
                    <td>$guestName</td>
                    <td>$guestTelNo</td>
                    <td><a href='Update/user-update-guest-profile.php?id=$guestID'>Update</a></td>
                    <td><a href='user-delete-guest-profile.php?id=$guestID'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "<tfoot>
                    <tr>
                        <colgroup>
                            <td colspan='4'><a href='user-add-guest-profile.php'>Add New User</a></td>
                        </colgroup>
                    </tr>
                  </tfoot>";
            echo "</table>";

            include("../../Pages/Objects/pagination.php");
            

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