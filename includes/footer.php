<?php
    // this is the bottom part of the page. It is included at the end of every page.
?>
<div class="footer">
    <div class="footer-grid">
        <!-- column 1: shop name and tagline -->
        <div>
            <h4>KICKSTORE</h4>
            <p>Step into style. Walk with confidence.</p>
        </div>

        <!-- column 2: links to each category -->
        <div>
            <h4>Shop</h4>
            <p><a href="products.php?category=Formal">Formal Shoes</a></p>
            <p><a href="products.php?category=Casual">Casual Shoes</a></p>
            <p><a href="products.php?category=Sneakers">Sneakers</a></p>
            <p><a href="products.php?category=Sports">Sports Shoes</a></p>
            <p><a href="products.php?category=Boots">Boots</a></p>
            <p><a href="products.php?category=Loafers">Slip-ons &amp; Loafers</a></p>
        </div>

        <!-- column 3: contact details -->
        <div>
            <h4>Contact us</h4>
            <p>Phone / WhatsApp: 0763061393</p>
            <p>Email: kickstore@gmail.com</p>
            <p>Chilenje, Lusaka</p>
            <p>Facebook: kickstore | TikTok: kickstore</p>
        </div>
    </div>

    <!-- date("Y") gives the current year -->
    <p class="copy">&copy; <?php echo date("Y"); ?> KickStore. All rights reserved.</p>
</div>
