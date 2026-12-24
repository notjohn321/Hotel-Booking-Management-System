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
    <title>Add Room Type</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");
    
        if(isset($_POST['addRoomType']))
        {
            addRoomType($_POST['description']);
            header("Location: ../admin-manage-room-types.php");
            exit();

        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1> Add new room type</h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <label class="form-label" for="description">Description:</label>
                <input class="form-text-input" type="text" id="room-type-description-input" name="description" required="true">

                <input class="form-button" type="submit" name="addRoomType">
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