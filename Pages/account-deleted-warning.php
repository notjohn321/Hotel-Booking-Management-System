<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Account Deleted</title>
</head>
<?php
    session_start();
    require_once("../Database/databaseFunctions.php");

    //checks if user is logged in
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../index.php");
        exit();
    }
    
    //this allows the user to restore account
    if(isset($_POST['restoreUser']))
    {
        //restores the user's account
        require_once("../Database/databaseFunctions.php");
        restoreUser(username: $_SESSION['username']);
        echo "Works";
        header("location: ../index.php");
        exit();
    }

    //this logs the user out
    if(isset($_POST['logoutUser']))
    {
        //clear the session
        session_unset();
        session_destroy();
        echo "Works";
        header("location: ../index.php");
        exit();
    }
    

?>

<body>
    <div class="heading">
        <h1> Account Deleted </h1>
    </div>

    <div class="body">
        <div>
            <form method="post">
                <label for="restore-account-button"> Would you like to restore it? </label>
                <button type="submit" id="restore-account-button" class="form-button" name="restoreUser"> Restore Account </button>
            </form>

            <form method="post" action="../index.php">
                <button type="submit" id="logout-button" class="form-button" name="logoutUser"> Logout </button>
            </form>
        </div>
    </div>
</body>
</html>