<?php
session_start();
include 'connect.php';

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$username = '';
if ($is_logged_in) {
    $user_id = $_SESSION['user_id'];
    $user_sql = "SELECT name FROM users WHERE id='$user_id'";
    $user_result = $conn->query($user_sql);
    if ($user_result && $user_result->num_rows > 0) {
        $user = $user_result->fetch_assoc();
        $username = $user['name'];
    }
}

// Get all available vehicles
$vehicles_sql = "SELECT * FROM vehicles WHERE availability='available' ORDER BY id DESC";
$vehicles_result = $conn->query($vehicles_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Vehicles - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #007BFF 0%, #FF4500 100%);
         color: white;
         padding: 80px 20px 40px;
         text-align: center;
      }
      .login-notice {
         background: #fff3cd;
         color: #856404;
         padding: 15px;
         text-align: center;
         border-radius: 5px;
         margin: 20px auto;
         max-width: 600px;
      }
   </style>
</head>
<body>
   <nav style="background: #2f3640; padding: 15px;">
      <a href="index.html" id="main-logo" style="color: white;">NepalWheels</a>
      <div id="nav-text">
         <a href="index.html" style="color: white;">Home</a>
         <a href="vehicle_index.php" style="color: white;">Vehicles</a>
         <a href="Aboutus.php" style="color: white;">AboutUs</a>
         <a href="contact.html" style="color: white;">Contact</a>
         <?php if ($is_logged_in): ?>
            <a href="<?php echo ($_SESSION['user_type'] == 'admin') ? 'admin_dashboard.php' : 'customer_dashboard.php'; ?>" style="color: white;">Dashboard</a>
            <a href="logout.php"><button>Logout</button></a>
         <?php else: ?>
            <a href="login.html"><button>Login</button></a>
         <?php endif; ?>
      </div>
   </nav>

   <div class="page-header">
      <?php if ($is_logged_in): ?>
         <p style="font-size: 18px; margin-bottom: 10px;">Welcome, <?php echo htmlspecialchars($username); ?>!</p>
      <?php endif; ?>
      <h1 style="font-size: 40px; margin: 20px 0;">Available Vehicles</h1>
      <p style="font-size: 18px;">Browse our fleet and rent your perfect ride</p>
   </div>

   <?php if (!$is_logged_in): ?>
      <div class="login-notice">
         <i class="fas fa-info-circle"></i> <strong>Please login to book vehicles.</strong>
         Don't have an account? <a href="signup.html" style="color: #007bff; font-weight: bold;">Sign up here</a>
      </div>
   <?php endif; ?>

   <div class="Vehicle-container" style="margin: 40px auto; padding: 20px;">
      <?php if ($vehicles_result && $vehicles_result->num_rows > 0): ?>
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
               <?php if ($is_logged_in): ?>
                  <a href="rent_vehicle.php?id=<?php echo $vehicle['id']; ?>"><button class="btn1">Book Now</button></a>
               <?php else: ?>
                  <a href="login.html"><button class="btn1">Login to Book</button></a>
               <?php endif; ?>
            </div>
         <?php endwhile; ?>
      <?php else: ?>
         <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-car" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No vehicles available at the moment</h2>
         </div>
      <?php endif; ?>
   </div>

   <footer>
      <div class="container">
         <div class="footer-content">
            <div class="footer-section">
               <h3>NepalWheels</h3>
               <p>Your trusted car rental partner in Nepal.</p>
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
                  <li><a href="index.html">Home</a></li>
                  <li><a href="vehicle_index.php">Vehicles</a></li>
                  <li><a href="Aboutus.html">About Us</a></li>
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