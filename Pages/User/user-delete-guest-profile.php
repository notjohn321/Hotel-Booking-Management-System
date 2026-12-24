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
        require_once("../../Database/databaseFunctions.php");
        session_start();


        //check if the profile ID belongs to the user
        $guestProfileID = $_GET['id'];

        $guestDetails = getGuestDetails($guestProfileID);
        $guestAccountID = $guestDetails['GUEST_ACCOUNT_ID'];
        $guestAccountUsername = getAccountUsername($guestAccountID);

        if($_SESSION['username'] == $guestAccountUsername)
        {
            deleteGuestProfile($guestProfileID);
        }
    
        header("location: user-manage-guest-profiles.php");
        exit();
    ?>
</body>
</html>