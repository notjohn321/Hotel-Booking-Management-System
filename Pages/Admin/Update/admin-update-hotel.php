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
    <title>Update Hotel</title>
</head>
<body>
    <?php
        require_once("../../../Database/databaseFunctions.php");
    
        $hotelID = $_GET['id'];

        $hotelDetails = getHotelDetails($hotelID);
        $hotelName = $hotelDetails['hotel_Name'];
        $hotelTelNo = $hotelDetails['hotel_TelNo'];

        $addressID = $hotelDetails['ADDRESS_ID'];
        $addressDetails = getAddressDetails($addressID);
        $addressLineOne = $addressDetails['address_LineOne'];
        $addressLineTwo = $addressDetails['address_LineTwo'];
        $addressCity = $addressDetails['address_City'];
        $addressPostCode = $addressDetails['address_PostCode'];

        if(isset($_POST['updateHotel']))
        {
            updateAddress($addressID, $_POST['addressLineOne'], $_POST['addressLineTwo'], $_POST['city'], $_POST['postCode']);
            updateHotel($hotelID, $_POST['hotelName'], $_POST['hotelTelNo']);

            header("Location: ../admin-manage-hotels.php");
            exit();
        }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1>Update <?php echo $hotelName ?></h1>
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <label class="form-label" for="hotelName">Hotel Name:</label>
                <input class="form-text-input" type="text" id="hotel-name-input" name="hotelName" required="true" value="<?php echo $hotelName?>">

                <label class="form-label" for="hotelTelNo">Telephone Number:</label>
                <input class="form-text-input" type="text" id="hotel-telNo-input" name="hotelTelNo" required="true" value="<?php echo $hotelTelNo?>" pattern="^(((\+44\s?\d{4}|\(?0\d{4}\)?)\s?\d{3}\s?\d{3})|((\+44\s?\d{3}|\(?0\d{3}\)?)\s?\d{3}\s?\d{4})|((\+44\s?\d{2}|\(?0\d{2}\)?)\s?\d{4}\s?\d{4}))(\s?\#(\d{4}|\d{3}))?$">

                <label class="form-label" for="addressLineOne">Address Line One:</label>
                <input class="form-text-input" type="text" id="address-line-one-input" name="addressLineOne" required="true" value="<?php echo $addressLineOne?>">

                <label class="form-label" for="addressLineTwo">Address Line Two:</label>
                <input class="form-text-input" type="text" id="address-line-two-input" name="addressLineTwo" value="<?php echo $addressLineTwo ?>">

                <label class="form-label" for="city">City:</label>
                <input class="form-text-input" type="text" id="city-input" name="city" required="true" value="<?php echo $addressCity?>">

                <label class="form-label" for="postCode">Post Code:</label>
                <input class="form-text-input" type="text" id="post-code-input" name="postCode" required="true" value="<?php echo $addressPostCode?>" pattern="^[A-Z]{1,2}\d[A-Z\d]? ?\d[A-Z]{2}$">

                <input class="form-button" type="submit" name="updateHotel">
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