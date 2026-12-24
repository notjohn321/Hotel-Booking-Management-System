<?php
    //Checks if the user is logged in by checking if a session is set.
    session_start();
    if(!isset($_SESSION['username']))
    {
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../style.css">
    <script src="../../accessibility.js" defer></script>
    <title>Settings</title>
</head>
<body>
    <?php
    require_once("../../Database/databaseFunctions.php");
    if(isset($_POST['logoutUser']))
    {
        //clear the session
        session_unset();
        session_destroy();
        echo "Works";
        header("location: ../../index.php");
        exit();
    }
    else if(isset($_POST['deleteUser']))
    {
        //confirming that the user wants to delete their account
        echo '<script language="javascript">';
        echo 'if(confirm("Are you sure you want to delete your account? This action cannot be undone."))';
        echo '{ window.location.href = "../Objects/delete-user.php"; }';
        echo '</script>';
    }
    ?>

    <div id="header"> </div>

    <div class="heading">
        <h1> Accessibility Settings </h1>
    </div>

    <div class="body">
        <div class="settings-container">
            <form>
                <fieldset>
                    <legend>Text Options</legend>

                    <label class="form-label" for="font-size">Font Size:</label>
                    <input type="range" id="font-size" name="font-size" min="1" max="60" step="1" value="16">
                    <output for="font-size" id="font-size-output">16</output>px

                    <label class="form-label" for="text-weight">Text Weight:</label>
                    <input type="range" id="text-weight" name="text-weight" min="100" max="900" step="100" value="400">
                    <output for="text-weight" id="text-weight-output">400</output>

                    <label class="form-label" for="spacing">Spacing:</label>
                    <input type="range" id="spacing" name="spacing" min="0" max="100" step="1" value="10">
                    <output for="spacing" id="spacing-output">10</output>px

                    <label class="form-label" for="font-family">Font:</label>
                    <select id="font-family" name="font-family">
                        <option value="Serif">Serif</option>
                        <option value="Sans-Serif">Sans-Serif</option>
                        <option value="Arial" selected>Arial</option>
                        <option value="Monospace">Monospace</option>
                    </select>

                    <label class="form-label" for="text-color">Text Color:</label>
                    <input type="color" id="text-color" name="text-color" value="#000000">
                </fieldset>

                <fieldset>
                    <legend>Color Options</legend>

                    <label class="form-label" for="background-color">Background Color:</label>
                    <input type="color" id="background-color" name="background-color" value="#fcfbfb6c">

                    <label class="form-label" for="nav-bar-color">Navbar Color:</label>
                    <input type="color" id="nav-bar-color" name="nav-bar-color" value="#57cff4">

                    <label class="form-label" for="nav-bar-hover-color">Navbar Hover Color:</label>
                    <input type="color" id="nav-bar-hover-color" name="nav-bar-hover-color" value="#4eafcd">

                    <label class="form-label" for="nav-bar-active-color">Navbar Active Color:</label>
                    <input type="color" id="nav-bar-active-color" name="nav-bar-active-color" value="#4497b0">

                    <label class="form-label" for="dropdown-color">Dropdown Color:</label>
                    <input type="color" id="dropdown-color" name="dropdown-color" value="#ffffff">

                    <label class="form-label" for="dropdown-hover-color">Dropdown Hover Color:</label>
                    <input type="color" id="dropdown-hover-color" name="dropdown-hover-color" value="#ddd">

                    <label class="form-label" for="table-color">Table Color:</label>
                    <input type="color" id="table-color" name="table-color" value="#57cff4">

                    <label class="form-label" for="table-background-primary-color">Table Background Color (Primary):</label>
                    <input type="color" id="table-background-primary-color" name="table-background-primary-color" value="#f3f3f3">

                    <label class="form-label" for="table-background-secondary-color">Table Background Color (Secondary):</label>
                    <input type="color" id="table-background-secondary-color" name="table-background-secondary-color" value="#dddddd">

                </fieldset>
            </form>
        </div>
    </div>

    <div class="body">
        <button type="button" id="reset-settings" class="form-button"> Reset Accessibility Settings </button>
        
        <form method="post">
            <button type="submit" id="settings-logout-button" class="form-button" name="logoutUser"> Logout </button>
        </form>

        <form method="post">
            <button type="submit" id="delete-account-button" class="form-button delete-account-button" name="deleteUser"> Delete Account </button>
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