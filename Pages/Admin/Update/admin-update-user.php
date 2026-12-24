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
    <title>Update User</title>
</head>
<body>
    <?php
    require_once("../../../Database/databaseFunctions.php");
    
    $userID = $_GET['id'];
    $userDetails = getAccountDetails($userID);

    $username = $userDetails['guestAccount_Username'];
    $password = $userDetails['guestAccount_Password'];
    $isAdmin = $userDetails['guestAccount_IsAdmin'];
    $isDeleted = $userDetails['guestAccount_IsDeleted'];

    if(isset($_POST['updateUser']))
    {
        $userIsAdmin = isset($_POST['isAdmin']) ? 1 : 0;
        $userSoftDeleted = isset($_POST['isDeleted']) ? 1 : 0;

        updateGuestAccount($userID, $_POST['username'], $_POST['password'], $userIsAdmin, $userSoftDeleted );
        header("Location: ../admin-manage-users.php");
        exit();
    }

    ?>
    <div id="header"></div>

    <div class="heading">
        <h1>Update <?php echo $username?></h1>        
    </div>

    <div class="body">
        <form method="post">
            <fieldset>
                <legend>Update Guest Account</legend>
                <label class="form-label" for="username">Username:</label>
                <input class="form-text-input" type="text" id="username-input" name="username" required="true" pattern="^[a-zA-Z0-9_]{3,20}$" value="<?php echo $username?>">

                <label class="form-label" for="password">Password:</label>
                <input class="form-text-input" type="text" id="password-input" name="password" required="true" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$" value="<?php echo $password?>">

                <label class="form-label" for="isAdmin">Admin?</label>
                <input class="form-checkbox-input" type="checkbox" id="isAdmin-input" name="isAdmin" value="1"<?php echo ($isAdmin == 1) ? 'checked' : ''; ?>>

                <label class="form-label" for="isDeleted">Soft Deleted?</label>
                <input class="form-checkbox-input" type="checkbox" id="soft-deleted-input" name="isDeleted" value="1"<?php echo ($isDeleted == 1) ? 'checked' : ''; ?>>

                <input class="form-button" type="submit" name="updateUser">

                <p>Username must be between 3 and 20 characters. May only contain letters, numbers, and underscores.</p>
                <p>Password must be at least 8 characters long. Must include at least one lowercase letter, one uppercase letter, one digit, and one special character (@$!%*?&).</p>
                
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

