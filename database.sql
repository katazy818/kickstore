CREATE DATABASE IF NOT EXISTS kickstore;
USE kickstore;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50),
    password VARCHAR(255),
    firstname VARCHAR(50),
    lastname VARCHAR(50),
    role VARCHAR(20) DEFAULT 'customer'
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    category VARCHAR(30),
    description VARCHAR(255),
    price DECIMAL(10,2),
    image VARCHAR(100)
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    fullname VARCHAR(100),
    phone VARCHAR(30),
    address VARCHAR(255),
    total DECIMAL(10,2),
    status VARCHAR(20) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    size INT,
    quantity INT,
    price DECIMAL(10,2)
);

-- Prices are examples not real prices.
INSERT INTO products (name, category, description, price, image) VALUES
('Classic Brown Monk Strap', 'Formal', 'Polished brown leather with a buckle strap. Smart for work and special occasions.', 650.00, 'shoe1.webp'),
('Tan Leather Sneaker', 'Casual', 'Relaxed tan leather sneaker with a clean white sole for everyday wear.', 450.00, 'shoe2.webp'),
('Black Leather Slip-On', 'Loafers', 'Easy-to-wear black slip-on with a neat appearance.', 500.00, 'shoe3.webp'),
('Black Urban Sneaker', 'Casual', 'Lace-up black casual shoe with a comfortable grey sole.', 480.00, 'shoe4.webp'),
('Tan Ankle Boot', 'Boots', 'Smooth tan ankle boots that add a distinctive look to any outfit.', 700.00, 'shoe6.webp'),
('Brown Chelsea Boot', 'Boots', 'Brown leather Chelsea boots with elastic sides and a sturdy sole.', 750.00, 'shoe7.jpeg'),
('Croc Pattern Loafer', 'Loafers', 'Burgundy loafer with a textured finish and a metal bar detail.', 600.00, 'shoe8.jpeg'),
('Burgundy Monk Strap', 'Formal', 'Textured burgundy leather monk strap for formal events. Sizes 38-48.', 680.00, 'shoe9.jpg'),
('Black Casual Oxford', 'Formal', 'Black lace-up with a lightweight white sole, smart yet comfortable.', 550.00, 'shoe10.webp'),
('Rustic Brown Chelsea Boot', 'Boots', 'Rustic brown Chelsea boots with a stitched sole and pull tabs.', 780.00, 'shoe11.jpg');
('Black Retro High-Top Sneaker', 'Sneakers', 'Retro-style high-top sneaker in black with grey and white details and a cushioned sole.', 950.00, 'shoe12.jpg'),
('White and Pink Retro High-Top', 'Sneakers', 'White high-top sneaker with bright pink accents and a clean, sporty look.', 950.00, 'shoe13.jpg'),
('White and Yellow Retro High-Top', 'Sneakers', 'White high-top sneaker with yellow and navy details for a bold everyday style.', 950.00, 'shoe15.jpeg'),
('Red Retro High-Top Sneaker', 'Sneakers', 'Eye-catching red high-top sneaker with grey and black details.', 950.00, 'shoe16.jpg'),
('Purple Retro High-Top Sneaker', 'Sneakers', 'Purple high-top sneaker with green and black details and a chunky sole.', 950.00, 'shoe17.jpg'),
('Red Canvas Low-Top Sneaker', 'Sneakers', 'Classic low-top sneaker in red with a white side stripe and white sole.', 450.00, 'shoe22.jpg'),
('Black Suede Low-Top Sneaker', 'Sneakers', 'All-black low-top sneaker with a soft suede-style finish.', 450.00, 'shoe23.jpg'),
('All-Black Low-Top Sneaker', 'Sneakers', 'Plain black low-top sneaker that goes with almost any outfit.', 450.00, 'shoe24.jpg'),
('Cream and Red Stripe Low-Top Sneaker', 'Sneakers', 'Cream low-top sneaker with a red side stripe and a vintage look.', 450.00, 'shoe25.webp'),
('Black Canvas Low-Top Sneaker', 'Sneakers', 'Black low-top sneaker with a white side stripe and white sole edge.', 450.00, 'shoe26.jpg'),
('Sky Blue Low-Top Sneaker', 'Sneakers', 'Light blue low-top sneaker with a fresh, relaxed look for everyday wear.', 500.00, 'shoe36.jpg'),
('Pink Retro High-Top Sneaker', 'Sneakers', 'Soft pink high-top sneaker with a cream sole for a standout casual look.', 950.00, 'shoe48.jpeg'),
('Grey and Purple Retro High-Top', 'Sneakers', 'Grey-purple high-top sneaker with olive green sole details.', 950.00, 'shoe49.png'),
('Black, Red and Blue Retro High-Top', 'Sneakers', 'Black high-top sneaker with red and blue accents and a cushioned sole.', 950.00, 'shoe50.webp'),
('Black and Purple Retro High-Top', 'Sneakers', 'Black high-top sneaker with purple panels and a purple sole detail.', 950.00, 'shoe51.jpg'),
('Black Basketball Shoe', 'Sports', 'Mid-top basketball shoe in black with a grippy sole for the court.', 750.00, 'shoe19.jpg'),
('Teal and White Basketball Shoe', 'Sports', 'Mid-top basketball shoe in white, teal and coral with a breathable upper.', 750.00, 'shoe20.jpg'),
('Teal and Purple Basketball Shoe', 'Sports', 'Mid-top basketball shoe in teal and purple with a supportive fit.', 750.00, 'shoe21.webp'),
('Yellow and Black Basketball Shoe', 'Sports', 'Bright yellow and black mid-top basketball shoe with red sole details.', 750.00, 'shoe38.jpg'),
('White and Mint Basketball Shoe', 'Sports', 'White and mint mid-top basketball shoe with coral sole details.', 750.00, 'shoe40.jpg'),
('Black and Gold Air-Sole Trainer', 'Sports', 'Black trainer with gold details and a cushioned air-style sole.', 650.00, 'shoe28.jpg'),
('Black Chunky Running Shoe', 'Sports', 'Black running-style shoe with a thick cushioned sole.', 650.00, 'shoe34.jpg'),
('Black Air-Sole Trainer', 'Sports', 'All-black trainer with a thick air-style sole for comfort.', 650.00, 'shoe35.jpg'),
('Gold Football Boots', 'Sports', 'Gold football boots with a high ankle sock fit and studs for grass pitches.', 600.00, 'shoe29.jpeg'),
('Blue and White Football Boots', 'Sports', 'White and blue football boots with a high ankle sock fit and studs.', 600.00, 'shoe30.jpeg'),
('Black and White Football Boots', 'Sports', 'Black and white football boots with a high ankle sock fit and studs.', 600.00, 'shoe31.jpeg'),
('Black and Red Trail Shoe', 'Sports', 'Black outdoor trail shoe with red details and a grippy white sole.', 520.00, 'shoe47.webp'),
('Black Lace-Up Combat Boot', 'Boots', 'Tall black lace-up boot with a rugged tread sole.', 650.00, 'shoe32.jpg'),
('Brown Hiking Boot', 'Boots', 'Brown mid-height hiking boot with a thick rugged sole.', 700.00, 'shoe41.jpeg'),
('Black Hiking Boot', 'Boots', 'Black mid-height hiking boot with a thick rugged sole.', 700.00, 'shoe42.jpeg'),
('Tan Hiking Boot', 'Boots', 'Tan mid-height hiking boot with a thick rugged sole.', 700.00, 'shoe43.jpeg'),
('White Slip-On Sneaker', 'Casual', 'Clean white slip-on style shoe for relaxed everyday outfits.', 420.00, 'shoe33.jpg'),
('Black Casual Sneaker with White Sole', 'Casual', 'Smooth black lace-up sneaker with a white sole for a neat casual look.', 480.00, 'shoe37.jpg'),
('Black Everyday Sneaker', 'Casual', 'Black lace-up sneaker with a white sole, easy to dress up or down.', 480.00, 'shoe39.jpg'),
('Black Knit Walking Sneaker', 'Casual', 'Lightweight black knit sneaker made for comfortable walking.', 450.00, 'shoe45.webp'),
('Navy Knit Walking Sneaker', 'Casual', 'Lightweight navy knit sneaker made for comfortable walking.', 450.00, 'shoe46.webp'),
('Navy Slip-On Outdoor Shoe', 'Loafers', 'Navy slip-on shoe with a grippy outdoor sole and easy elastic sides.', 500.00, 'shoe44.jpeg');

