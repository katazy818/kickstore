<?php
    // this is the ONE header file for the whole website. Every page includes it.
    // it prints the start of the page (head, title, stylesheet) and the top menu.

    // $title is the text shown on the browser tab. Each page sets its own before including this file
    if(!isset($title))
        {
            $title = "KickStore";
        }

    // admin pages set $admin_page = true to get the admin menu. Shop pages get the shop menu
    if(!isset($admin_page))
        {
            $admin_page = false;
        }

    // $count is the number shown next to "Cart" in the shop menu
    $count = 0;

    // if the cart exists, add up all the quantities in it
    if(isset($_SESSION['cart']))
        {
            $count = array_sum($_SESSION['cart']);
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>
    <!-- the number after ?v= changes whenever style.css changes, so the browser never shows an old copy -->
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . "/../css/style.css"); ?>">
</head>
<body>
<div class="topbar">
    <!-- logo and name. In the admin it says ADMIN and goes to the dashboard -->
    <?php if($admin_page) { ?>
    <a href="admin_dashboard.php" class="brand">
        <img src="images/logo.png" alt="KickStore logo">
        <span>ADMIN</span>
    </a>
    <?php }else { ?>
    <a href="index.php" class="brand">
        <img src="images/logo.png" alt="KickStore logo">
        <span>KICKSTORE</span>
    </a>
    <?php } ?>

    <!-- menu button for phones. It is a hidden tick box with a label (the three lines). Tapping the label ticks the box, and the CSS then shows the links -->
    <input type="checkbox" id="menu-toggle" class="menu-toggle">
    <label for="menu-toggle" class="menu-icon">&#9776;</label>

    <!-- menu links -->
    <ul class="nav">
        <?php
            // the admin menu
            if($admin_page) { ?>
            <li><a href="admin_dashboard.php">Dashboard</a></li>
            <li><a href="index.php">View shop</a></li>
            <li><a href="logout.php">Logout</a></li>

        <?php }else {
            // the shop menu ?>
            <li><a href="index.php">Home</a></li>
            <li><a href="products.php">Shop</a></li>
            <li><a href="cart.php">Cart (<?php echo $count; ?>)</a></li>

            <?php
                // if the user is logged in, show their name and a logout link
                if(isset($_SESSION['user_id'])) { ?>
                <li><a href="orders.php" class="username"><?php echo $_SESSION['firstname'] . " " . $_SESSION['lastname']; ?></a></li>
                <?php
                    // admins also get a link to the admin dashboard
                    if(isset($_SESSION['role']) && $_SESSION['role'] == "admin") { ?>
                    <li><a href="admin_dashboard.php">Admin</a></li>
                <?php } ?>
                <li><a href="logout.php">Logout</a></li>
            <?php }else {
                // if not logged in, show login and register links ?>
                <li><a href="login.php">Login</a></li>
                <li><a href="register.php" class="btn-link">Register</a></li>
            <?php } ?>
        <?php } ?>
    </ul>
</div>
