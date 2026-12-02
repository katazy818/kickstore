<?php
    // start the session and connect to the database
    session_start();
    include "config/dbconn.php";

    // only logged in users can checkout, others are sent to the login page
    if(!isset($_SESSION['user_id']))
        {
            header("Location: login.php?message=Please login to checkout");
            exit;
        }

    // if the cart is empty there is nothing to buy, so go back to the cart
    if(empty($_SESSION['cart']))
        {
            header("Location: cart.php");
            exit;
        }

    // when "Place order" is pressed
    if(isset($_POST['order']))
        {
            // get the logged in user and the delivery details from the form
            $user_id = $_SESSION['user_id'];
            $fullname = htmlspecialchars($_POST["fullname"]);
            $phone = htmlspecialchars($_POST["phone"]);
            $address = htmlspecialchars($_POST["address"]);

            // $total will be worked out while we save each item
            $total = 0;

            // save the order first with a total of 0, we update the total later
            mysqli_query($conn, "INSERT INTO orders (user_id, fullname, phone, address, total) VALUES ('$user_id', '$fullname', '$phone', '$address', 0)");

            // get the id of the order we just saved
            $order_id = mysqli_insert_id($conn);

            // go through each item in the cart
            foreach($_SESSION['cart'] as $id => $qty)
                {
                    $result = mysqli_query($conn, "SELECT price FROM products WHERE id = '$id'");
                    $row = mysqli_fetch_assoc($result);

                    if(!$row)
                        {
                            continue;
                        }
                    $price = $row["price"];

                    // add price x quantity to the total
                    $total = $total + ($price * $qty);

                    // save this item in the order_items table
                    mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ('$order_id', '$id', '$qty', '$price')");
                }

            // now save the real total in the order
            mysqli_query($conn, "UPDATE orders SET total = '$total' WHERE id = '$order_id'");

            // empty the cart and show the user their orders
            unset($_SESSION['cart']);
            header("Location: orders.php?placed=1");
        }

    $total = 0;
    $title = "Checkout - KickStore";
    include "includes/header.php";
?>

    <div class="section">
        <h2>Checkout</h2>

        <div class="scroll">
        <table>
            <tr>
                <th>Shoe</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
            <?php
                // go through each item in the cart
                foreach($_SESSION['cart'] as $id => $qty) {
                
                    $result = mysqli_query($conn, "SELECT name, price FROM products WHERE id = '$id'");
                    $row = mysqli_fetch_assoc($result);

                    // if the shoe was deleted from the shop, skip it
                    if(!$row)
                        {
                            continue;
                        }

                    // subtotal = price x quantity, then add it to the total
                    $subtotal = $row["price"] * $qty;
                    $total = $total + $subtotal;
            ?>
            <tr>
                <td><?php echo $row["name"]; ?></td>
                <td><?php echo $qty; ?></td>
                <td>K <?php echo number_format($subtotal, 2); ?></td>
            </tr>
            <?php } ?>
        </table>
        </div>
        <h3>Total: K <?php echo number_format($total, 2); ?></h3>

        <!-- delivery details form -->

        <h3>Delivery details</h3>
        <form method="post" class="form">
            <input type="text" name="fullname" placeholder="full name" value="<?php echo $_SESSION['firstname'] . " " . $_SESSION['lastname']; ?>" required><br><br>
            <input type="text" name="phone" placeholder="phone number" required><br><br>
            <input type="text" name="address" placeholder="delivery address" required><br><br>
            <input type="submit" name="order" value="Place order">
        </form>
        <p class="small">Payment is arranged with KickStore when your order is confirmed.</p>
    </div>

    <?php include "includes/footer.php"; ?>
