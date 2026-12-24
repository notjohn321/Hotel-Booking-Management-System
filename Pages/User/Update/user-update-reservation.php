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
    <link rel="stylesheet" href="../../../style.css">
    <script src="../../../accessibility.js" defer></script>
    <title>Update Reservation</title>
</head>
<body>
    <?php    
        require_once("../../../Database/databaseFunctions.php");
    
        $bookingID = $_GET['bookingID'];
        $hotelID = $_GET['hotelID'];
        $roomID = $_GET['roomID'];
        $guestID = $_GET['guestID'];

        $guestAccountID = getAccountID($_SESSION['username']);

        $roomDetails = getRoomDetails($roomID);
        $maxGuestQTY = $roomDetails['room_MaxGuests'];

        $bookingDetails = getBookingDetails($bookingID);
        $guestNum = $bookingDetails['booking_NumOfGuests'];
        $startDate = $bookingDetails['booking_StartDate'];
        $endDate = $bookingDetails['booking_EndDate'];

        if(isset($_POST['updateBooking']))
        {
            //date strings
            $startDate = $_POST['startDate'];
            $endDate = $_POST['endDate'];

            //check if the date range is valid
            //create datetime objects
            $start = DateTime::createFromFormat('!Y-m-d', $startDate);
            $end = DateTime::createFromFormat('!Y-m-d', $endDate);

            //validity checker
            if($end <= $start)
            {
                echo '<div class="warning"><p>Date range invalid.</p></div>';
            }
            //if room isnt avaliable
            else if(!checkRoomAvailabilityWhenUpdating($startDate, $endDate, $roomID, $bookingID))
            {
                echo '<div class="warning"><p>Room is not avaliable in that date range.</p></div>';
            }
            //if the guest size is too big
            else if(!checkGuestQtyValid($_POST['guestQuantity'], $roomID))
            {
                echo '<div class="warning"><p>Maximum guest quantity exceeded.</p></div>';
            }
            else
            {
                updateBooking($bookingID, $startDate, $endDate, $_POST['guestQuantity'], $guestID, $guestAccountID, $roomID);

                header("Location: ../user-show-reservations.php");
                exit();
            }
            
            
        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1> Update Booking</h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <label class="form-label" for="guestQuantity">Amount of Guests:</label>
                <input class="form-text-input" type="number" id="guest-amount" name="guestQuantity" required="true" min="1" max="<?php echo $maxGuestQTY?>"value='<?php echo $guestNum?>'>

                <label class="form-label" for="startDate">Start Date:</label>
                <input class="form-text-input" type="date" id="booking-start-date" name="startDate" required="true" value='<?php echo $startDate?>'>

                <label class="form-label" for="endDate">End Date:</label>
                <input class="form-text-input" type="date" id="booking-end-date" name="endDate" required="true" value='<?php echo $endDate?>'>

                <input class="form-button" type="submit" name="updateBooking">
                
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