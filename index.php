<?php

    session_start();

    // connect to the database
    include "config/dbconn.php";

    // get the first 4 products to show as "Featured shoes"
    $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id LIMIT 4");

    // the page title (shown on the browser tab) and the top menu.
    $title = "KickStore - Step into style";
    include "includes/header.php";
?>

    <!-- big banner at the top of the page -->
    <div class="hero">
        <h1>Step into style.<br>Walk with confidence.</h1>
        <p>Formal shoes, sneakers, boots and loafers for work, special occasions and everyday life.</p>
        <a href="products.php" class="button">Shop now</a>
    </div>

    <!-- category cards. Each one opens the shop showing only that category -->
    <div class="section">
        <h2>Shop by category</h2>
        <div class="categories">
            <a href="products.php?category=Formal" class="category">
                <img src="images/shoe10.webp" alt="Formal shoes">
                <h4>Formal Shoes</h4>
            </a>
            <a href="products.php?category=Casual" class="category">
                <img src="images/shoe23.jpg" alt="Casual shoes">
                <h4>Casual Shoes</h4>
            </a>
            <a href="products.php?category=Boots" class="category">
                <img src="images/shoe7.jpeg" alt="Boots">
                <h4>Boots</h4>
            </a>
            <a href="products.php?category=Loafers" class="category">
                <img src="images/shoe3.webp" alt="Slip-ons and loafers">
                <h4>Slip-ons &amp; Loafers</h4>
            </a>
             <a href="products.php?category=Sports" class="category">
                <img src="images/shoe31.jpeg" alt="Sports">
                <h4>Sports</h4>
            </a>
            <a href="products.php?category=Sneakers" class="category">
                <img src="images/shoe17.jpg" alt="Sneakers">
                <h4>Sneakers</h4>
            </a>
        </div>
    </div>

    <!-- the 4 featured products from the database -->
    <div class="section light">
        <h2>Featured shoes</h2>
        <div class="products">
            <?php
                // go through the products one by one, each $row is one product
                while($row = mysqli_fetch_assoc($result)) { ?>
            <div class="product">
                <img src="images/<?php echo $row["image"]; ?>" alt="<?php echo $row["name"]; ?>">
                <h4><?php echo $row["name"]; ?></h4>
                <p class="tag"><?php echo $row["category"]; ?></p>
                <p class="price">K <?php echo number_format($row["price"], 2); ?></p>

                <!-- this form sends the product id and size to cart.php -->
                <form method="post" action="cart.php">
                    <input type="hidden" name="id" value="<?php echo $row["id"]; ?>">
                    <input type="submit" name="add" value="Add to cart">
                </form>
            </div>
            <?php } ?>
        </div>
        <p><a href="products.php" class="button">See all shoes</a></p>
    </div>

    <div class="section">
        <h2>Why shop with KickStore</h2>
        <div class="values">
            <div>
                <h4>Style</h4>
                <p>Footwear that helps you express your own look.</p>
            </div>
            <div>
                <h4>Choice</h4>
                <p>Smart formal designs to relaxed everyday shoes.</p>
            </div>
            <div>
                <h4>Value</h4>
                <p>Practical footwear choices that make sense for you.</p>
            </div>
        </div>
    </div>

    <?php include "includes/footer.php"; ?>
