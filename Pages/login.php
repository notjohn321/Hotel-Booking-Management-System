<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="..\style.css">
    <script src="../accessibility.js" defer></script>
    <title>Login</title>
</head>
<body>
    <?php
    require_once("../Database/databaseFunctions.php");
    if(isset($_POST['loginUser']))
    {
        if(confirmUserDetails(username: $_POST['username'], password: $_POST['password']))
        {
            session_start();
            $_SESSION['username'] = $_POST['username'];
            $_SESSION['admin'] = checkIfAdmin(username: $_POST['username']);

            header("location: main.php");
            exit();
        }
    }
    ?>

    <div class="body">
        <form class="login-form" method="post">
            <fieldset>
                <legend>Login</legend>

                <label class="form-label" for="username">Username:</label>
                <input class="form-text-input" type="text" id="login-username-input" name="username">

                <label class="form-label" for="password">Password:</label>
                <input class="form-text-input" type="password" id="login-password-input" name="password">

                <input class="form-button" type="submit" name="loginUser">
            </fieldset>
        </form>

    </div>

    <div class="body">
        <a href="..\index.php">Don't have an account? Register here.</a>
    </div>

</body>
</html>