<?php
    // start the session and connect to the database
    session_start();
    include "config/dbconn.php";

    // by default, get all the products
    $category = null;
    $sql = "SELECT * FROM products";

    // if the link has ?category=something, only get products in that category
    if(isset($_GET['category']))
        {
            $category = htmlspecialchars($_GET['category']);
            $sql = "SELECT * FROM products WHERE category = '$category'";
        }
    $result = mysqli_query($conn, $sql);
    include "includes/header.php";
?>

    <div class="section">
        <h2>Shop</h2>

        <!-- category buttons -->
        <div class="filters">
            <a href="products.php">All</a>
            <a href="products.php?category=Formal">Formal Shoes</a>
            <a href="products.php?category=Casual">Casual Shoes</a>
            <a href="products.php?category=Boots">Boots</a>
            <a href="products.php?category=Loafers">Slip-ons &amp; Loafers</a>
            <a href="products.php?category=Sports">Sports</a>
            <a href="products.php?category=Sneakers">Sneakers</a>
            
        </div>

        <?php
            // if the query found nothing, show a message
            if(mysqli_num_rows($result) == 0) { ?>
            <p>No shoes found in this category.</p>
        <?php } ?>

        <div class="products">
            <?php
                // go through the products one by one, each $row is one product
                while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="product">
                <img src="images/<?php echo $row["image"]; ?>" alt="<?php echo $row["name"]; ?>">
                <h4><?php echo $row["name"]; ?></h4>
                <p class="tag"><?php echo $row["category"]; ?></p>
                <p class="description"><?php echo $row["description"]; ?></p>
                <p class="price">K <?php echo number_format($row["price"], 2); ?></p>

                <!-- this form sends the product id and size to cart.php -->
                <form method="post" action="cart.php">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <input type="submit" name="add" value="Add to cart">
                </form>
            </div>
            <?php } ?>
        </div>
    </div>

    <?php include "includes/footer.php"; ?>
