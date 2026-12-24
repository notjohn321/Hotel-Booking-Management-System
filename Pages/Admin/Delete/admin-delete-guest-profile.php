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
    <title>Document</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");

        $guestProfileID = $_GET['id'];
    
        deleteGuestProfile($guestProfileID);
        header("location: ../admin-manage-guest-profiles.php");
        exit();
    ?>
</body>
</html>