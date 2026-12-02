<?php
    session_start();
    include "config/dbconn.php";

    $message = null;
    $error = null;

    if(isset($_GET['message']))
        {
            $message = htmlspecialchars($_GET['message']);
        }

    // when the login button is pressed
    if(isset($_POST['submit']))
        {
            $username = htmlspecialchars($_POST["username"]);
            $password = $_POST["password"];

            // look for a user with that username
            $result = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
            $row = mysqli_fetch_assoc($result);

            // if the user exists and the password is correct
            if ($row && password_verify($password, $row["password"]))
                {
                    $_SESSION['user_id'] = $row["id"];
                    $_SESSION['firstname'] = $row["firstname"];
                    $_SESSION['lastname'] = $row["lastname"];

                    $_SESSION['role'] = "customer";
                    if(isset($row["role"]) && $row["role"] == "admin")
                        {
                            $_SESSION['role'] = "admin";

                            // admins go straight to the admin dashboard
                            header("Location: admin_dashboard.php");
                        }

                    // customers go to the home page and their name
                    header("Location: index.php");
                }else
                {
                    $error = "Wrong username or password.";
                }
        }

    $title = "Login - KickStore";
    include "includes/header.php";
?>

    <div class="section auth">
        <div class="auth-box">
            <h2>Login</h2>
            <p class="auth-sub">Welcome back to KickStore</p>

            <?php
                if($message) { ?>
                <p class="message"><?php echo $message; ?></p>
            <?php } ?>

            <?php
                // shows error message ("Wrong username or password")
                if($message) { ?>
                <p class="error"><?php echo $error; ?></p>
            <?php } ?>
            <form method="post" class="auth-form">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="enter your username" required>
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="enter your password" required>
                <input type="submit" name="submit" value="Login">
            </form>
            <p class="auth-link">New here? <a href="register.php">Create an account</a></p>
        </div>
    </div>
    <?php include "includes/footer.php"; ?>
