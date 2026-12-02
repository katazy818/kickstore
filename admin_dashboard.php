<?php

    session_start();
    include "config/dbconn.php";

    if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
        {
            header("Location: login.php");
        }

    $statuses = array("Pending", "Confirmed", "Delivered", "Cancelled");
    $message = null;
    if(isset($_POST['approve']))
        {
            $order_id = (int)$_POST['order_id'];
            mysqli_query($conn, "UPDATE orders SET status = 'Confirmed' WHERE id = '$order_id'");
            $message = "Order #" . $order_id . " approved.";
        }

    // count all the products
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
    $row = mysqli_fetch_assoc($result);
    $total_products = $row["total"];

    // count all the orders
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders");
    $row = mysqli_fetch_assoc($result);
    $total_orders = $row["total"];

    // count the orders that are still waiting to be confirmed
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM orders WHERE status = 'Pending'");
    $row = mysqli_fetch_assoc($result);
    $pending_orders = $row["total"];

    // count the customers (everyone who is not an admin)
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM users WHERE role != 'admin'");
    $row = mysqli_fetch_assoc($result);
    $total_customers = $row["total"];

    // add up the money from all orders that were not cancelled
    $result = mysqli_query($conn, "SELECT SUM(total) AS total FROM orders WHERE status != 'Cancelled'");
    $row = mysqli_fetch_assoc($result);
    $total_sales = $row["total"];
    if($total_sales == null)
        {
            $total_sales = 0;
        }

    // get the 20 orders to show. Pending orders come first, then the newest ones
    $orders = mysqli_query($conn, "SELECT * FROM orders ORDER BY (status = 'Pending') DESC, id DESC LIMIT 20");

    $title = "Admin Dashboard - KickStore";
    include "includes/header.php";

?>

    <div class="section">
        <h2>Admin Dashboard</h2>
        <p>Welcome, <?php echo $_SESSION['firstname']; ?></p>

        <div class="stats">
            <div class="stat">
                <h3><?php echo $total_products; ?></h3>
                <p>Products</p>
            </div>
            <div class="stat">
                <h3><?php echo $total_orders; ?></h3>
                <p>Orders</p>
            </div>
            <div class="stat">
                <h3><?php echo $pending_orders; ?></h3>
                <p>Pending orders</p>
            </div>
            <div class="stat">
                <h3><?php echo $total_customers; ?></h3>
                <p>Customers</p>
            </div>
            <div class="stat">
                <h3>K <?php echo number_format($total_sales, 2); ?></h3>
                <p>Sales (not cancelled)</p>
            </div>
        </div>

        <h3>Orders</h3>
        <p class="message"><?php echo $message ?></p>

        <?php
            if(mysqli_num_rows($orders) == 0) { ?>
            <p>No orders yet.</p>
        <?php }else { ?>
        <div class="scroll">
        <table class="orders-table">
            <tr>
                <th>Order</th>
                <th>Customer</th>
                <th>Shoes ordered</th>
                <th>Total</th>
                <th>Status</th>
                <th>Approve / change status</th>
            </tr>
            <?php
                // go through the orders one by one, each $order is one order
                while($order = mysqli_fetch_assoc($orders)) {

                    $order_id = $order["id"];
                    $items = mysqli_query($conn, "SELECT order_items.size, order_items.quantity, products.name FROM order_items INNER JOIN products ON order_items.product_id = products.id WHERE order_items.order_id = '$order_id'");
            ?>
            <tr>
                <!-- data-label is the small title shown above each part when the table becomes cards on a phone -->
                <td data-label="Order">#<?php echo $order_id; ?><br><span class="small"><?php echo $order["created_at"]; ?></span></td>
                <td data-label="Customer">
                    <?php echo $order["fullname"]; ?><br>
                    <?php echo $order["phone"]; ?><br>
                    <span class="small"><?php echo $order["address"]; ?></span>
                </td>
                <td data-label="Shoes ordered">
                    <?php
                        while($item = mysqli_fetch_assoc($items)) {
                            echo $item["name"] . $item["quantity"] . "<br>";
                        }    
                    ?>
                </td>
                <td data-label="Total">K <?php echo number_format($order["total"], 2); ?></td>
                <td data-label="Status"><span class="badge <?php echo $order["status"]; ?>"><?php echo $order["status"]; ?></span></td>
                <td data-label="Approve / change status">
                    <?php
                        if($order["status"] == "Pending") { ?>

                        <form method="post" class="status-form">
                            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                            <input type="submit" name="approve" value="Approve" class="approve">
                        </form>

                    <?php } ?>
                    <form method="post" class="status-form">
                        <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                        <select name="status">
                            <?php
                                foreach($statuses as $s) { ?>
                                <option value="<?php echo $s; ?>" <?php if($s == $order["status"]) { echo "selected"; } ?>><?php echo $s; ?></option>
                            <?php } ?>
                        </select>
                        <input type="submit" name="update" value="Update">
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <?php } ?>
    </div>
<?php include "includes/footer.php"; ?>
