<?php
    session_start();
    include "config/dbconn.php";

    if(isset($_POST['add']))
        {
            $id = (int)$_POST['id'];

            if(isset($_SESSION['cart'][$id]))
                {
                    $_SESSION['cart'][$id] = $_SESSION['cart'][$id] + 1;
                }else
                {
                    $_SESSION['cart'][$id] = 1;
                }

            header("Location: cart.php");
            exit;
        }

    if(isset($_POST['remove']))
        {
            $key = htmlspecialchars($_POST['key']);
            unset($_SESSION['cart'][$key]);
        }

    // $total will hold the price of everything
    $total = 0;

    $title = "Cart - KickStore";
    include "includes/header.php";
?>

    <div class="section">
        <h2>My Cart</h2>

        <?php
        
            if(empty($_SESSION['cart'])) { ?>
            <p>Your cart is empty.</p>
            <p><a href="products.php" class="button">Go to shop</a></p>
        <?php }else {  ?>
        <div class="scroll">
        <table>
            <tr>
                <th>Shoe</th>
                <th>Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
                <th>Clear</th>
            </tr>
            <?php
                // go through each item in the cart
                foreach($_SESSION['cart'] as $key => $qty) {

                    $id = (int)$key;
                    $result = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
                    $row = mysqli_fetch_assoc($result);

                
                    if(!$row)
                        {
                            unset($_SESSION['cart'][$key]);
                            continue;
                        }

                    $subtotal = $row["price"] * $qty;
                    $total = $total + $subtotal;
            ?>
            <tr>
                <td><img src="images/<?php echo $row["image"]; ?>" class="thumb"> <?php echo $row["name"]; ?></td>

                <td>K <?php echo number_format($row["price"], 2); ?></td>
                <td><?php echo $qty; ?></td>
                <td>K <?php echo number_format($subtotal, 2); ?></td>
                <td>
                    <form method="post">
                        <input type="hidden" name="key" value="<?php echo $key; ?>">
                        <input type="submit" name="remove" value="Remove">
                    </form>
                </td>
            </tr>
            <?php } ?>
        </table>
        </div>

        <h3>Total: K <?php echo number_format($total, 2); ?></h3>
        <p>
            <a href="products.php">Continue shopping</a> &nbsp;
            <a href="checkout.php" class="button">Checkout</a>
        </p>
        <?php } ?>
    </div>

    <?php include "includes/footer.php"; ?>