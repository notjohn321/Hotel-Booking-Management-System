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
    <title>Delete User</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");

        $guestAccountID = $_GET['id'];
        $username = getAccountUsername($guestAccountID);

        if(isset($_POST['softDeleteUser']))
        {
            softDeleteUser($username);
            header("location: ../admin-manage-users.php");
            exit();
        }

        if(isset($_POST['permaDeleteUser']))
        {
            permaDeleteUser($username);
            header("location: ../admin-manage-users.php");
            exit();

        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h2>Delete <?php echo $username?></h2>
    </div>
    <div class="body">
        <form method="post">
            <fieldset>
                <label class="form-label" for="softDelete">Soft Delete:</label>
                <input class="form-button" type="submit" name="softDeleteUser">
            </fieldset>
        </form>

        <form method="post">
            <fieldset>
                <label class="form-label" for="permaDelete"><strong>PERMANENT</strong> Delete:</label>
                <input class="form-button" type="submit" name="permaDeleteUser">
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