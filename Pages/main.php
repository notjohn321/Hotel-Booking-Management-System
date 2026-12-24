<?php
    require_once("../Database/databaseFunctions.php");
    
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../index.php");
        exit();
    }

    //Checks if the account has the deleted flag active.
    if(checkIfDeleted($_SESSION['username']))
    {
        echo "Works";
        header("location: /Hotel-Booking-Management-System/Pages/account-deleted-warning.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <script src="../accessibility.js" defer></script>
    <title>Main</title>
</head>

<body>
    
    

    <div id="header"></div>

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