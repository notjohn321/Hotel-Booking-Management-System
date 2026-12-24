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
    <link rel="stylesheet" href="/Hotel-Booking-Management-System/style.css">
    <script src="/Hotel-Booking-Management-System/accessibility.js" defer></script>
    <title>Add Profile</title>
</head>
<body>
    <?php
    require_once("../../../Database/databaseFunctions.php");

    //creating a new guest account
    if(isset($_POST['addGuest']))
    {

        if($_POST['guestAccounts'] == "-1")
        {
            echo '<div class="warning"><p>Please pick a guest account</p></div>';
        }
        else
        {
            $username = getAccountUsername($_POST['guestAccounts']);

            addGuestProfile(
                $_POST['guestFirstName'],
                $_POST['guestMiddleName'],
                $_POST['guestLastName'],
                $_POST['guestTelNo'],
                $_POST['addressLineOne'],
                $_POST['addressLineTwo'],
                $_POST['addressCity'],
                $_POST['addressPostCode'],
                $username
            );

            header("Location: ../admin-manage-guest-profiles.php");
            exit();
        }
        

    }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1>Add Guest Profile</h1>        
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <legend>Add Guest Profile</legend>

                <label class="form-label" for="guestAccounts">Guest Accounts:</label>
                <?php dropdownGuestAccounts()?>

                <label class="form-label" for="guestFirstName">First Name:</label>
                <input class="form-text-input" type="text" id="guest-first-name-input" name="guestFirstName" required="true">

                <label class="form-label" for="guestMiddleName">Middle Name:</label>
                <input class="form-text-input" type="text" id="guest-middle-name-input" name="guestMiddleName">

                <label class="form-label" for="guestLastName">Last Name:</label>
                <input class="form-text-input" type="text" id="guest-last-name-input" name="guestLastName" required="true">

                <label class="form-label" for="guestTelNo">Telephone Number:</label>
                <input class="form-text-input" type="text" id="guest-telno-input" name="guestTelNo" required="true" pattern="^(((\+44\s?\d{4}|\(?0\d{4}\)?)\s?\d{3}\s?\d{3})|((\+44\s?\d{3}|\(?0\d{3}\)?)\s?\d{3}\s?\d{4})|((\+44\s?\d{2}|\(?0\d{2}\)?)\s?\d{4}\s?\d{4}))(\s?\#(\d{4}|\d{3}))?$">

                <label class="form-label" for="addressLineOne">Address Line One:</label>
                <input class="form-text-input" type="text" id="address-line-one-input" name="addressLineOne" required="true">

                <label class="form-label" for="addressLineTwo">Address Line Two:</label>
                <input class="form-text-input" type="text" id="address-line-two-input" name="addressLineTwo">

                <label class="form-label" for="addressCity">City:</label>
                <input class="form-text-input" type="text" id="address-city-input" name="addressCity" required="true">

                <label class="form-label" for="addressPostCode">Post Code:</label>
                <input class="form-text-input" type="text" id="address-post-code-input" name="addressPostCode" required="true" pattern="^[A-Z]{1,2}\d[A-Z\d]? ?\d[A-Z]{2}$">

                <input class="form-button" type="submit" name="addGuest">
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

