<?php
    // start the session so we can end it
    session_start();

    // delete everything saved in the session (the user and the cart)
    session_destroy();

    // go back to the home page
    header("Location: index.php");
    exit;
?>
