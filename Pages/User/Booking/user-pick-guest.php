<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../../index.php");
        exit();
    }
    //checks if the user is an admin
    if($_SESSION['admin'] == 1)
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
    <title>Booking</title>
</head>
<body>
    <?php
    require_once("../../../Database/databaseFunctions.php");
    $username = $_SESSION['username'];

    //retrieving hotel information
    $hotelID = $_GET['id'];
    $hotelInfo = getHotelDetails($hotelID);

    //creating a new guest account
    if(isset($_POST['createGuest']))
    {

        $guestID = addGuestProfile(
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
        
        header("Location: user-pick-room.php?hotelID=$hotelID&guestID=$guestID");
        exit();

    }

    //picking existing guest account
    if(isset($_POST['pickGuestProfile']))
    {
        //find guest ID via value
        $guestID = $_POST['guestProfiles'];

        //check if a guest has actually picked a profile
        if($guestID == "-1")
        {
            echo '<div class="warning"><p>Please pick a guest account.</p></div>';
        }
        else
        {

            //send across info to user-pick-room.php
            header("location: user-pick-room.php?hotelID=$hotelID&guestID=$guestID");
            exit();
        }

    }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1>Booking for <?php echo $hotelInfo['hotel_Name'] ?></h1>        
    </div>

    <div class="heading">
        <h2>Please pick a guest profile or create a new one.</h2>
    </div>

    <div>

        <div class="body">
            <!-- Dropdown for all guest profiles that match the guest account ID. -->
            <form method="post">
                <fieldset>
                    <legend>Pick Existing Profile</legend>

                    <?php dropdownGuestProfiles($username) ?>

                    <input type="submit" class="form-button" name="pickGuestProfile">
                </fieldset>
            </form>
        </div>

        <div class="body">
             <!-- Form to create a new guest profile to use -->
             <form method="post">
                 <fieldset>
                     <legend>Create Guest Profile</legend>
         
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
         
                     <input class="form-button" type="submit" name="createGuest">
                 </fieldset>
             </form>
        </div>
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