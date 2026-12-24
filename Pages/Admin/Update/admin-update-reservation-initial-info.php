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
    <title>Update Reservation</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");
    
        $bookingID = $_GET['id'];
        $bookingDetails = getBookingDetails($bookingID);

        $guestAccountID = $bookingDetails['GUEST_ACCOUNT_ID'];

        $hotelSelected = getHotelFromRoomID($bookingDetails['ROOM_ID']);
        $hotelID = $hotelSelected['HOTEL_ID'];

        if(isset($_POST['pickHotel']))
        {
            //check if the dropdowns have the correct value.
            if($_POST['hotels'] == "-1")
            {
                echo '<div class="warning"><p>Please pick a hotel.</p></div>';
            }
            else if($_POST['guestAccounts'] == "-1")
            {
                echo '<div class="warning"><p>Please pick a guest account.</p></div>';
            }
            else
            {
                $hotelID = $_POST['hotels'];
                $guestAccountID = $_POST['guestAccounts'];

                header("Location: admin-update-reservation-pick-room.php?bookingID=$bookingID&hotelID=$hotelID&guestAccountID=$guestAccountID");
                exit();
            }

        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1> Update Reservation</h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <legend>Initial Information</legend>

                <label class="form-label" for="guestAccounts">Guest Account:</label>
                <?php dropdownGuestAccountsSelected($guestAccountID)?>

                <label class="form-label" for="hotels">Hotel:</label>
                <?php dropdownHotelsSelected($hotelID)?>
                
                <input class="form-button" type="submit" name="pickHotel">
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