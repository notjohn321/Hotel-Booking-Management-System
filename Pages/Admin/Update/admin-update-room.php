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
    <title>Update Room</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");
    
        $roomID = $_GET['id'];

        $roomDetails = getRoomDetails($roomID);
        $roomTypeID = $roomDetails['ROOM_TYPE_ID'];
        $hotelID = $roomDetails['HOTEL_ID'];
        $maxGuests = $roomDetails['room_MaxGuests'];
        $beds = $roomDetails['room_Beds'];
        $pricePerNight = $roomDetails['room_PricePerNightInPence'];

        if(isset($_POST['updateRoom']))
        {
            //check if the dropdowns have the correct value.
            if($_POST['hotels'] == "-1")
            {
                echo '<div class="warning"><p>Please pick a hotel.</p></div>';
            }
            else if($_POST['roomTypes'] == "-1")
            {
                echo '<div class="warning"><p>Please pick a room type.</p></div>';
            }
            else
            {
                updateRoom($roomID, $_POST['roomTypes'], $_POST['hotels'], $_POST['beds'], $_POST['maxGuests'], $_POST['cost']);
                header("Location: ../admin-manage-rooms.php");
                exit();
            }

        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1> Update room <?php echo $roomID?></h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <label class="form-label" for="roomTypes">Room Type:</label>
                <?php dropdownRoomTypesSelected($roomTypeID) ?>

                <label class="form-label" for="hotels">Hotel:</label>
                <?php dropdownHotelsSelected($hotelID)?>

                <label class="form-label" for="beds">Beds:</label>
                <input class="form-text-input" type="number" id="beds-input" name="beds" required="true" min="1" value="<?php echo $beds?>">

                <label class="form-label" for="maxGuests">Max Guests:</label>
                <input class="form-text-input" type="number" id="max-guests-input" name="maxGuests" required="true" min="1" value="<?php echo $maxGuests?>">

                <label class="form-label" for="cost">Price Per Night (p):</label>
                <input class="form-text-input" type="number" id="cost-input" name="cost" required="true" min="1" value="<?php echo $pricePerNight?>">

                <input class="form-button" type="submit" name="updateRoom">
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