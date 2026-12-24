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
    <title>Update Room Type</title>
</head>
<body>
    <?php
    require_once("../../../Database/databaseFunctions.php");
    
    $roomTypeID = $_GET['id'];
    $roomTypeDetails = getRoomTypeDetails($roomTypeID);

    $roomTypeDescription = $roomTypeDetails['roomType_Desc'];
    $roomTypeArchived = $roomTypeDetails['roomType_IsArchived'];

    //updating room type
    if(isset($_POST['updateRoomType']))
    {   
        $roomTypeArchived = isset($_POST['roomTypeArchived']) ? 1 : 0;
        
        updateRoomType($roomTypeID, $_POST['roomTypeDesc'], $roomTypeArchived);
        header("Location: ../admin-manage-room-types.php");
        exit();

    }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1>Update <?php echo $roomTypeDescription?></h1>        
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                
                <legend>Update Room Type</legend>

                <label class="form-label" for="roomTypeDesc">Description:</label>
                <input class="form-text-input" type="text" id="room-type-description-input" name="roomTypeDesc" required="true" value="<?php echo $roomTypeDescription;?>">

                <label class="form-label" for="roomTypeArchived">Archived:</label>
                <input class="form-checkbox-input" type="checkbox" id="room-type-is-archived-input" name="roomTypeArchived" value="1"<?php echo ($roomTypeArchived == 1) ? 'checked' : ''; ?>>

                <input class="form-button" type="submit" name="updateRoomType">
                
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

