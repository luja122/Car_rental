<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About_us.info</title>
    <link rel="stylesheet" href="Aboutus.css">
</head>

<body>
    <div class="nav-box">
        <a href="index.php" id="logo">NepalWheels</a>
        <nav>

            <?php
            // If user is logged in
            if (isset($_SESSION['user_id'])) {
                echo '
                <a href="customer_dashboard.php">Home</a>
                <a href="vehicle.php"> Vehicle</a>
                <a href="Aboutus.php">About Us</a>
                <a href="contact.html">Contact</a><a href="logout.php"><button>Logout</button></a>';
            }
            // If user is NOT logged in
            else {
                echo '
                <a href="index.php">Home</a>
                <a href="vehicle_index.php"> Vehicle</a>
                <a href="Aboutus.php">About Us</a>
                <a href="contact.html">Contact</a>
                <a href="login.php"><button>Login</button></a>';
            }
            ?>

        </nav>
    </div>

    <div class="topic">
        <h1>About_Us</h1>
        <p>We are Nepal's Largest Self Drive Vehicle Rental Company, with 100s of fleets</p>
    </div>

    <div class="car-img">
        <img src="images/ferrari-inner.jpg" alt="">
        <img src="images/mustang.jpg" alt="">
        <img src="images/svj.jpg" alt="">
        <img src="images/pagani.jpg" alt="">
    </div>

    <div class="Text-one">
        <div class="text">
            <h1>About NepalWheels</h1>
            <p>
                Welcome to NepalWheels, Nepal's largest self-drive vehicle rental service provider...
            </p>
        </div>
    </div>

    <div class="text-2">
        <h2>NepalWheels: Empowering Your Journey</h2>
        <p>Experience excellence in every mile</p>
    </div>

    <div class="box-container">
        <div class="box-1">
            <h5>Easy and Quick Online Booking</h5>
            <p>Reserve your vehicle in minutes...</p>
        </div>

        <!-- You can keep the remaining boxes as they are -->
    </div>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>NepalWheels</h3>
                    <p>Your trusted car rental partner in Nepal...</p>
                </div>

                <div class="footer-section">
                    <h3>Quick Links</h3>
                    <?php
                    // If user is logged in
                    if (isset($_SESSION['user_id'])) {
                        echo '
                        <ul class="footer-links">
                        <li><a href="customer_dashboard.php">Home</a></li>
                        <li><a href="vehicle.php">Vehicles</a></li>
                        <li><a href="aboutus.php">About Us</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>';
                    }
                    // If user is NOT logged in
                    else {
                        echo '
                        <<ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="vehicle_index">Vehicles</a></li>
                        <li><a href="aboutus.php">About Us</a></li>
                        <li><a href="contact.html">Contact</a></li>
                    </ul>';
                    }
                    ?>
                    
                </div>

                <div class="footer-section">
                    <h3>Contact Us</h3>
                    <p>New Baneswor, Kathmandu</p>
                </div>
            </div>

            <div class="copyright">
                <p>&copy; 2023 NepalWheels. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>

</html>