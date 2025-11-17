<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "customer") {
   header("Location: login.html");
   exit;
}

$user_id = $_SESSION['user_id'];

// Get user details
$user_sql = "SELECT name FROM users WHERE id='$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();
$username = $user['name'];

// Get top 3 available vehicles
$vehicles_sql = "SELECT * FROM vehicles WHERE availability='available' ORDER BY id DESC LIMIT 3";
$vehicles_result = $conn->query($vehicles_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Car rental System</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .welcome-msg {
         color: white;
         font-size: 18px;
         background: rgba(0, 0, 0, 0.5);
         padding: 10px 20px;
         border-radius: 10px;
         display: inline-block;
         margin: 20px;
      }
   </style>
</head>

<body>
   <div id="top-part">
      <nav>
         <a href="customer_dashboard.php" id="main-logo">NepalWheels</a>
         <div id="nav-text">
            <a href="customer_dashboard.php">Home</a>
            <a href="vehicle.php">Vehicles</a>
            <a href="my_rentals.php">My Rentals</a>
            <a href="Aboutus.php">AboutUs</a>
            <a href="contact.html">Contact</a>
            <a href="logout.php"><button>Logout</button></a>
         </div>
      </nav>
      <br>
      <div style="text-align: center; padding: 20px;">
         <div class="welcome-msg">
            <i class="fas fa-user"></i> Hello, <?php echo htmlspecialchars($username); ?>!
         </div>
      </div>
      
      <div id="box-one">
         <h1 id="text-one">Explore Nepal with Confidence</h1>
         <p id="text-two">Rent a car across Nepal at affordable prices. Experience the beauty of Nepal with our reliable rental service.</p>
         <br>
         <a href="vehicle.php"><button class="btn">Book Now</button></a>
      </div>
      <br><br>
   </div>
   
   <h1 style="text-align: center; color: #ff3f34; margin-top: 40px;">Popular Vehicles</h1>
   <br>
   <p style="text-align: center;">Choose from our well-maintained fleet.</p>
   <div class="Vehicle-container">
      <?php while($vehicle = $vehicles_result->fetch_assoc()): ?>
         <div class="vehicle-details">
            <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" alt="" class="vehicle-image">
            <h3 style="color: #ff3f34;"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h3>
            <h3 style="color: #ff3f34;">Rs <?php echo number_format($vehicle['price_per_day']); ?> / day</h3>
            <div class="vehicle-icon">
               <span><i class="fas fa-car"></i> <?php echo htmlspecialchars($vehicle['vehicle_type']); ?></span>
               <span><i class="fas fa-user"></i> <?php echo $vehicle['seats']; ?> Seats</span>
               <span><i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($vehicle['fuel_type']); ?></span>
            </div>
            <a href="rent_vehicle.php?id=<?php echo $vehicle['id']; ?>"><button class="btn1">Book Now</button></a>
         </div>
      <?php endwhile; ?>
   </div>
   
   <div class="Customer-says">
      <h1 style="margin-bottom: 20px; color:rgb(0, 0, 0)">What Our Customers Say</h1>
      <p>Hear from travelers who have explored Nepal with us</p>
      <div class="comment-container">
         <div class="comment-box">
            <p style="font-style: italic;">"Rented a Toyota SUV for our family trip to Pokhara. The vehicle was in excellent condition and perfect for Nepal's roads. Highly recommended!"</p>
            <div class="person-detail">
               <div class="person-img">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ0JD2LyJFdXYhQgwP56-v31UZQqAhKDPkFFg&s" alt="">
               </div>
               <div class="person-name">
                  <h4>Rajesh Shrestha</h4>
                  <p>Kathmandu, Nepal</p>
               </div>
            </div>
         </div>

         <div class="comment-box">
            <p style="font-style: italic;">"The booking process was smooth, and the car was delivered to my hotel right on time. Great service for a reasonable price."</p>
            <div class="person-detail">
               <div class="person-img">
                  <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRCd8DjTJbqINd8LvjjLh0phXjIpySm6OY3dA&s" alt="">
               </div>
               <div class="person-name">
                  <h4>Sarah Johnson</h4>
                  <p>Tourist from UK</p>
               </div>
            </div>
         </div>
         
         <div class="comment-box">
            <p style="font-style: italic;">"I've used NepalWheels multiple times for business trips. Their cars are always clean, well-maintained, and their customer service is excellent."</p>
            <div class="person-detail">
               <div class="person-img">
                  <img src="https://media.istockphoto.com/id/583710772/photo/man-looking-at-camera.jpg?s=612x612&w=0&k=20&c=S0sW-8RJnc61XMIvM6Y9_M1E5J5HQk4v0hK5V5DQCgM=" alt="">
               </div>
               <div class="person-name">
                  <h4>Anil Kumar</h4>
                  <p>Pokhara, Nepal</p>
               </div>
            </div>
         </div>
      </div>
   </div>
   
   <footer>
      <div class="container">
         <div class="footer-content">
            <div class="footer-section">
               <h3>NepalWheels</h3>
               <p>Your trusted car rental partner in Nepal. Explore the beauty of Nepal with our reliable and affordable rental services.</p>
               <div class="social-icons">
                  <a href="#"><i class="fab fa-facebook"></i></a>
                  <a href="#"><i class="fab fa-twitter"></i></a>
                  <a href="#"><i class="fab fa-instagram"></i></a>
                  <a href="#"><i class="fab fa-linkedin"></i></a>
               </div>
            </div>

            <div class="footer-section">
               <h3>Quick Links</h3>
               <ul class="footer-links">
                  <li><a href="customer_dashboard.php">Home</a></li>
                  <li><a href="vehicle.php">Vehicles</a></li>
                  <li><a href="my_rentals.php">My Rentals</a></li>
                  <li><a href="Aboutus.php">About Us</a></li>
                  <li><a href="contact.html">Contact</a></li>
               </ul>
            </div>

            <div class="footer-section">
               <h3>Contact Us</h3>
               <p><i class="fas fa-map-marker-alt"></i> New Baneswor, Kathmandu, Nepal</p>
               <p><i class="fas fa-phone"></i> +977 1 4782365</p>
               <p><i class="fas fa-envelope"></i> info@nepalwheels.com</p>
            </div>
         </div>

         <div class="copyright">
            <p>&copy; 2023 NepalWheels. All rights reserved.</p>
         </div>
      </div>
   </footer>
</body>
</html>