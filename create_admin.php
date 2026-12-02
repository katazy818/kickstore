<?php
    // this page creates the FIRST admin account.
    // it only works when there is no admin yet, and it deletes itself after the admin is created.

    // start the session and connect to the database
    session_start();
    include "config/dbconn.php";

    // $message is a green message, $error is a red message
    $message = null;
    $error = null;

    // step 1: make sure the database has the columns the admin pages need.
    // SHOW COLUMNS tells us if a column is already there, and ALTER TABLE adds it if it is missing
    $check = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'role'");
    if(mysqli_num_rows($check) == 0)
        {
            mysqli_query($conn, "ALTER TABLE users ADD role VARCHAR(20) DEFAULT 'customer'");
        }
    $check = mysqli_query($conn, "SHOW COLUMNS FROM orders LIKE 'status'");
    if(mysqli_num_rows($check) == 0)
        {
            mysqli_query($conn, "ALTER TABLE orders ADD status VARCHAR(20) DEFAULT 'Pending'");
        }

    // step 2: check if an admin already exists
    $result = mysqli_query($conn, "SELECT id FROM users WHERE role = 'admin'");
    $admin_exists = (mysqli_num_rows($result) > 0);

    // step 3: when the form is sent and there is no admin yet
    if(isset($_POST['submit']) && !$admin_exists)
        {
            // get the details from the form
            $firstname = htmlspecialchars($_POST["firstname"]);
            $lastname = htmlspecialchars($_POST["lastname"]);
            $username = htmlspecialchars($_POST["username"]);

            // password_hash turns the password into a secret code, so the real password is never saved
            $password = password_hash($_POST["password"], PASSWORD_DEFAULT);

            // check if the username is already used
            $check = mysqli_query($conn, "SELECT id FROM users WHERE username = '$username'");
            if(mysqli_num_rows($check) > 0)
                {
                    $error = "That username is already used. Please choose another one for the admin.";
                }else
                {
                    // save the new user with the role "admin"
                    mysqli_query($conn, "INSERT INTO users (username, password, firstname, lastname, role) VALUES ('$username', '$password', '$firstname', '$lastname', 'admin')");
                    $admin_exists = true;
                    $message = "The admin account was created. You can now login.";

                    // delete this file so nobody else can use it
                    @unlink(__FILE__);
                }
        }

    // the page title (shown on the browser tab) and the top menu.
    // header.php prints the start of the page: head, stylesheet and menu
    $title = "Create Admin - KickStore";
    include "includes/header.php";
?>

    <div class="section">
        <h2>Create the admin account</h2>

        <p class="message"><?php echo $message ?></p>
        <p class="error"><?php echo $error ?></p>

        <?php
            // if an admin already exists, do not show the form
            if($admin_exists) { ?>
            <p>An admin account exists.</p>
            <p><a href="login.php" class="button">Go to login</a></p>

            <?php
                // if this file is still in the folder, ask the owner to delete it
                if(file_exists(__FILE__)) { ?>
                <p class="error">Please delete <b>create_admin.php</b> from your kickstore folder.</p>
            <?php } ?>

        <?php }else { ?>
            <p>Fill in the details for the shop owner. This page only works once.</p>

            <!-- admin details form. "required" means the box cannot be left empty -->
            <form method="post" class="form">
                <input type="text" name="firstname" placeholder="first name" required><br><br>
                <input type="text" name="lastname" placeholder="last name" required><br><br>
                <input type="text" name="username" placeholder="admin username" required><br><br>
                <input type="password" name="password" placeholder="admin password" required><br><br>
                <input type="submit" name="submit" value="create admin">
            </form>
        <?php } ?>
    </div>

    <!-- the bottom part of the page -->
    <?php include "includes/footer.php"; ?>
</body>
</html>
