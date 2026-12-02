<?php
    // start the session and connect to the database
    session_start();
    include "config/dbconn.php";

    // only logged in users can see orders, others are sent to the login page
    if(!isset($_SESSION['user_id']))
        {
            header("Location: login.php?message=Please login to see your orders");
            exit;
        }

    // get all the orders of the logged in user, newest first
    $user_id = $_SESSION['user_id'];
    $orders = mysqli_query($conn, "SELECT * FROM orders WHERE user_id = '$user_id' ORDER BY id DESC");

    // the page title (shown on the browser tab) and the top menu.
    // header.php prints the start of the page: head, stylesheet and menu
    $title = "My Orders - KickStore";
    include "includes/header.php";
?>

    <div class="section">
        <h2>My Orders</h2>

        <?php
            // after checkout we come here with ?placed=1, so show a thank you message
            if(isset($_GET['placed'])) { ?>
            <p class="message">Thank you! Your order has been placed. KickStore will contact you to confirm it.</p>
        <?php } ?>

        <?php
            // if the user has no orders yet
            if(mysqli_num_rows($orders) == 0) { ?>
            <p>You have no orders yet.</p>
        <?php } ?>

        <?php
            // go through the orders one by one, each $order is one order
            while($order = mysqli_fetch_assoc($orders)) {

                // get the shoes inside this order. INNER JOIN adds the shoe name from the products table
                $order_id = $order["id"];
                $items = mysqli_query($conn, "SELECT order_items.size, order_items.quantity, order_items.price, products.name FROM order_items INNER JOIN products ON order_items.product_id = products.id WHERE order_items.order_id = '$order_id'");
        ?>
        <h3>Order #<?php echo $order_id; ?> - <?php echo $order["created_at"]; ?>
            <?php
                // show the status (Pending, Confirmed, Delivered or Cancelled)
                if(isset($order["status"])) { ?>
                <span class="badge <?php echo $order["status"]; ?>"><?php echo $order["status"]; ?></span>
            <?php } ?>
        </h3>
        <div class="scroll">
        <table>
            <tr>
                <th>Shoe</th>
                <th>Size</th>
                <th>Price</th>
                <th>Qty</th>
            </tr>
            <?php
                // go through the shoes in this order
                while($item = mysqli_fetch_assoc($items)) { ?>
            <tr>
                <td><?php echo $item["name"]; ?></td>
                <td><?php echo $item["size"]; ?></td>
                <td>K <?php echo number_format($item["price"], 2); ?></td>
                <td><?php echo $item["quantity"]; ?></td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <p><b>Total: K <?php echo number_format($order["total"], 2); ?></b></p>
        <?php } ?>
    </div>

    <!-- the bottom part of the page -->
    <?php include "includes/footer.php"; ?>
</body>
</html>
