<!--
This is its own object since i use a button to hyperlink to this page.
This is specifically used when a Guest User or Admin User delete *THEIR OWN* account.
Admins deleting user accounts is managed in admin-delete-user.php.
-->
<?php
    require_once("../../Database/databaseFunctions.php");
    
    session_start();

    if(softDeleteUser(username: $_SESSION['username']))
    {
        session_unset();
        session_destroy();
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
    else
    {
        echo "Error deleting user.";
    }
?>