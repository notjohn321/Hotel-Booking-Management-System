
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
    <title>Manage Users</title>
</head>
<body>
    <div id="header"></div>

    <div class="heading">
        <h1> Manage Users </h1>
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
                                              FROM GuestAccount ga;");

            $totalResult = $totalStmt->execute();
            $totalRow = $totalResult->fetchArray(SQLITE3_ASSOC);
            $totalRecords = $totalRow['Total'];
            $totalPages = ceil($totalRecords / $recordsPerPage);

            $selectQuery = "SELECT ga.GUEST_ACCOUNT_ID AS 'Guest Account ID',
                            ga.guestAccount_Username AS 'Username',
                            ga.guestAccount_Password AS 'Password',
                            ga.guestAccount_IsAdmin AS 'isAdmin',
                            ga.guestAccount_IsDeleted AS 'isDeleted'
                            FROM GuestAccount ga
                            ORDER BY ga.GUEST_ACCOUNT_ID
                            LIMIT :recordsPerPage
                            OFFSET :offset;";

            $stmt = $db->prepare(query: $selectQuery);

            $stmt->bindValue(param: ":recordsPerPage", value: $recordsPerPage, type: SQLITE3_INTEGER);
            $stmt->bindValue(param: ":offset", value: $offset, type: SQLITE3_INTEGER);

            $result = $stmt->execute();

            echo "<table>";
            echo "<thead>
                    <tr>
                        <th>Guest Account ID</th>
                        <th>Username</th>
                        <th>Password</th>
                        <th>Is Admin?</th>
                        <th>Is Deleted?</th>
                        <th colspan='2'>Action</th>
                    </tr>
                </thead>
                <tbody>";

            while($row = $result->fetchArray(mode: SQLITE3_ASSOC))
            {
                $guestAccountID = $row['Guest Account ID'];
                $username = $row['Username'];
                $password = $row['Password'];
                $isAdminBool = $row['isAdmin'];

                if($isAdminBool)
                {
                    $isAdmin = "True";
                }
                else
                {
                    $isAdmin = "False";
                }

                $isDeletedBool = $row['isDeleted'];

                if($isDeletedBool)
                {
                    $isDeleted = "True";
                }
                else
                {
                    $isDeleted = "False";
                }

                echo "
                <tr>
                    <td>$guestAccountID</td>
                    <td>$username</td>
                    <td>$password</td>
                    <td>$isAdmin</td>
                    <td>$isDeleted</td>
                    <td><a href='Update/admin-update-user.php?id=$guestAccountID'>Update</a></td>
                    <td><a href='Delete/admin-delete-user.php?id=$guestAccountID'>Delete</a></td>
                </tr>";
            }
            echo "</tbody>";
            echo "<tfoot>
                    <tr>
                        <colgroup>
                            <td colspan='7'><a href='Add/admin-add-user.php'>Add New User</a></td>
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
