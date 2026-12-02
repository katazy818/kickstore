<?php
    session_start();
    include "config/dbconn.php";
    $error = null;

    if(isset($_POST['submit']))
        {
            // get the details from the form
            $firstname = htmlspecialchars($_POST["firstname"]);
            $lastname = htmlspecialchars($_POST["lastname"]);
            $username = htmlspecialchars($_POST["username"]);

            // password_hash turns the password into a secret code, so the real password is never saved
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

            // checks if the username is already used
            $check = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
            if (mysqli_num_rows($check) > 0)
                {
                    $error = "That username is already taken. Please choose another one.";
                }else
                {
                    // save the new user
                    mysqli_query($conn, "INSERT INTO users (username, password, firstname, lastname) VALUES ('$username', '$password', '$firstname', '$lastname')");
                    header("Location: login.php?message=Account created, please login");
                }
        }

    $title = "Register - KickStore";
    include "includes/header.php";
?>

    <div class="section auth">
        <div class="auth-box">
            <h2>Create Account</h2>
            <p class="auth-sub">Join KickStore and start shopping</p>
            <?php
                // show the red error message e.g "That username is already taken"
                if($error) { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>

            <form method="post" class="auth-form">
                <div class="auth-row">
                    <div>
                        <label for="firstname">First name</label>
                        <input type="text" id="firstname" name="firstname" placeholder="first name" required>
                    </div>
                    <div>
                        <label for="lastname">Last name</label>
                        <input type="text" id="lastname" name="lastname" placeholder="last name" required>
                    </div>
                </div>
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="choose a username" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="choose a password" required>
                <input type="submit" name="submit" value="Register">
            </form>
            <p class="auth-link">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
    <?php include "includes/footer.php"; ?>
