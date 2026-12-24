<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <script src="../accessibility.js" defer></script>
    <title>Register</title>
</head>
<body>
    <?php
    require_once("Database/databaseFunctions.php");
    if(isset($_POST['createUser']))
    {
        //Check if the account's username is unique.
        if(doesUserExist($_POST['username']))
        {
            echo '<div class="warning"><p>Username already in use.</p></div>';
        }
        else
        {
            if(addUser(username: $_POST['username'], password: $_POST['password']))
            {
                session_start();
                $_SESSION['username'] = $_POST['username'];
                $_SESSION['admin'] = false;
                echo "Works";
                header("location: Pages/main.php");
                exit();
            }
        }

        
    }
    ?>

    <div class="body">
        <form class="register-form" method="post">
            <fieldset>
                <legend>Register</legend>

                <label class="form-label" for="username">Username:</label>
                <input class="form-text-input" type="text" id="register-username-input" name="username" required="true" pattern="^[a-zA-Z0-9_]{3,20}$">
                <p>Username must be between 3 and 20 characters. May only contain letters, numbers, and underscores.</p>

                <label class="form-label" for="password">Password:</label>
                <input class="form-text-input" type="password" id="register-password-input" name="password" required="true" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$">
                <p>Password must be at least 8 characters long. Must include at least one lowercase letter, one uppercase letter, one digit, and one special character (@$!%*?&).</p>

                <label class="form-label" for="confirm-password">Confirm Password:</label>
                <input class="form-text-input" type="password" id="register-confirm-password-input" name="confirm-password" required="true" pattern="^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$">
                <p>Passwords must match.</p>

                <input class="form-button" type="submit" name="createUser">
            </fieldset>
        </form>

        <a href="Pages/login.php">Already have an account? Log in here.</a>

    </div>
</body>
</html>