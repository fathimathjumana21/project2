<?php
include("config/db.php");
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <title></title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="style.css" rel="stylesheet">
</head>

<body>
    <!-- header section -->
    <header class="header">
        <a href="#" class="logo">flower<span>.</span></a>
        <div class="navbar">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#products">Products</a>
            <a href="#contact">Contact</a>
        </div>
        <div class="icons">
            <a href="#Account"><img src="assets\heratlogo.jpeg" alt=""></a>
            <a href="#Orders"><img src="assets\cartlogo.jpeg" alt=""></a>
            <a href="#Whishlists"><img src="assets\profilelogo.jpeg" alt=""></a>
        </div>
    </header>


    <!-- for main page -->
    <section class="flower">
        <div class="mainpage">
            <h1 class="heading">Fresh Flowers</h1>
            <span class="heading1">Natural & Beautiful Flowers</span>
            <p>
                Explore our fresh and vibrant flower collection. From elegant roses to bright lilies, each bouquet
                is crafted to add beauty and joy to any occasion. With premium quality and easy doorstep delivery,
                sharing happiness has never been simpler.

            </p>
            <button type="button" id="shopNow">Shop Now</button>
        </div>
        <div class="main">
            <img src="assets\main.png" alt="">
        </div>
    </section>


    <!-- about section -->
    <section class="about" id="section">
        <div class="aboutsection">
            <img src="assets\flowershop.jpeg" alt="">
            <div class="aboutcontent">
                <h1>About Us</h1>
                <p>
                    welcome to our flower shop,where nature's beauty blooms in every petal.
                    we are passionate about providing you with the freshest and most exquisite
                    flowers for all occassions.whether the celebrating a special moment or simply
                    brightening your day,our diverse sleection of flowers is sure to captivate your
                    senses.Discover thoughtful arrangements designed to suit every celebration,
                    mood, and moment. Our flowers are carefully handpicked to ensure lasting
                    freshness and unmatched charm. Whether you're expressing love, offering comfort,
                    or simply brightening someone’s day, we’re committed to delivering blooms that speak
                    from the heart. With us, every order becomes a beautiful experience — crafted with
                    care, delivered with love.

                </p>
            </div>
        </div>
    </section>


    <!-- for collections -->
    <div class="collectionhead">
        <h1>Latest Collections</h1>
    </div>

    <section class="collections">

<?php
$result = mysqli_query($conn, "SELECT * FROM products");

while ($row = mysqli_fetch_assoc($result)) {
?>
    <div class="collection">
        <img src="assets/<?php echo $row['image']; ?>" alt="">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
        <button type="button">Buy Now</button>
    </div>
<?php } ?>

</section>

    <!-- for footer section -->
    <section class="footer">
        <div class="forfooter">
            <h3>Quick links</h3>
            <ul>
                <li><a href="#Home">Home</a></li>
                <li><a href="#About">About</a></li>
                <li><a href="#Products">Products</a></li>
                <li><a href="#Contact">Contact</a></li>
            </ul>
        </div>
        <div class="forfooter">
            <h3>Locations</h3>
            <ul>
                <li><a href="#Account">My Account</a></li>
                <li><a href="#Orders">My Orders</a></li>
                <li><a href="#Whishlists">My Whishlists</a></li>
            </ul>
        </div>
        <div class="forfooter">
            <h3>Contact Info</h3>
            <p><strong>Phone Number:</strong><a href="">+1234567890</a></p>
            <p><strong>Email:</strong><a href="">jum@gmail.com</a></p>
            <p><strong>Address:</strong><a href="">Kasaragod,Kerala-671543</a></p>
        </div>

    </section>

</body>

</html>