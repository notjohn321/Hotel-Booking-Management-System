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
    
        //retrieving hotel information
        $hotelID = $_GET['hotelID'];
        $hotelInfo = getHotelDetails($hotelID);

        $roomID = $_GET['roomID'];

        $roomDetails = getRoomDetails($roomID);
        $maxGuestQTY = $roomDetails['room_MaxGuests']; 

        //retrieving guest information
        $guestID = $_GET['guestID'];
        $guestInfo = getGuestDetails($guestID);

        $guestAccountID = getAccountID($_SESSION['username']);

        if(isset($_POST['createBooking']))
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
                return;
            }
            //if room isnt avaliable
            else if(!checkRoomAvailability($startDate, $endDate, $roomID))
            {
                echo '<div class="warning"><p>Room is not avaliable in that date range.</p></div>';
                return;
            }
            //if the guest size is too big
            else if(!checkGuestQtyValid($_POST['guestQuantity'], $roomID))
            {
                echo '<div class="warning"><p>Maximum guest quantity exceeded.</p></div>';
                return;
            }

            addBooking($startDate, $endDate, $_POST['guestQuantity'], $guestID, $guestAccountID, $roomID);
            header("Location: ../user-show-reservations.php");
            exit();

            
        }

    ?>

    <div id="header"></div>

    <div class="heading">
        <h1>Booking for <?php echo $hotelInfo['hotel_Name']?></h1>
    </div>

    <div class="heading">
        <h2>Enter booking information</h2>
    </div>

    <div class="heading">
        <h3>Guest Profile: <?php echo $guestInfo['guest_FirstName']?></h3>
    </div>


    <div class="body">

        <form method="post">
            <fieldset>
                <label class="form-label" for="guestQuantity">Amount of Guests:</label>
                <input class="form-text-input" type="number" id="guest-amount" name="guestQuantity" required="true" min="1" max="<?php echo $maxGuestQTY?>">

                <label class="form-label" for="startDate">Start Date:</label>
                <input class="form-text-input" type="date" id="booking-start-date" name="startDate" required="true">

                <label class="form-label" for="endDate">End Date:</label>
                <input class="form-text-input" type="date" id="booking-end-date" name="endDate" required="true">

                <input class="form-button" type="submit" name="createBooking">
                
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