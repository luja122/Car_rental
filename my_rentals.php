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

// Get rental requests
$rentals_sql = "SELECT rr.*, v.brand, v.model, v.image_url, v.price_per_day 
                FROM rental_requests rr 
                JOIN vehicles v ON rr.vehicle_id = v.id 
                WHERE rr.user_id='$user_id' 
                ORDER BY rr.request_date DESC";
$rentals_result = $conn->query($rentals_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>My Rentals - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #007BFF 0%, #FF4500 100%);
         color: white;
         padding: 80px 20px 40px;
         text-align: center;
      }
      .rentals-container {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
      }
      .rental-card {
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
         margin-bottom: 20px;
         padding: 20px;
         display: grid;
         grid-template-columns: 200px 1fr;
         gap: 20px;
      }
      .rental-card img {
         width: 100%;
         border-radius: 10px;
         object-fit: cover;
         height: 150px;
      }
      .rental-info h3 {
         color: #ff3f34;
         margin-bottom: 10px;
      }
      .rental-details {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 10px;
         margin: 15px 0;
      }
      .status-badge {
         display: inline-block;
         padding: 5px 15px;
         border-radius: 20px;
         font-weight: bold;
         font-size: 14px;
      }
      .status-pending {
         background: #ffc107;
         color: #000;
      }
      .status-accepted {
         background: #28a745;
         color: white;
      }
      .status-rejected {
         background: #dc3545;
         color: white;
      }
      .collection-message {
         background: #d4edda;
         border: 1px solid #c3e6cb;
         color: #155724;
         padding: 15px;
         border-radius: 5px;
         margin-top: 10px;
      }
      @media (max-width: 768px) {
         .rental-card {
            grid-template-columns: 1fr;
         }
         .rental-details {
            grid-template-columns: 1fr;
         }
      }
   </style>
</head>
<body>
   <nav style="background: #2f3640; padding: 15px;">
      <a href="customer_dashboard.php" id="main-logo" style="color: white;">NepalWheels</a>
      <div id="nav-text">
         <a href="customer_dashboard.php" style="color: white;">Home</a>
         <a href="vehicle.php" style="color: white;">Vehicles</a>
         <a href="my_rentals.php" style="color: white;">My Rentals</a>
         <a href="Aboutus.php" style="color: white;">AboutUs</a>
         <a href="contact.html" style="color: white;">Contact</a>
         <a href="logout.php"><button>Logout</button></a>
      </div>
   </nav>

   <div class="page-header">
      <h1 style="font-size: 40px; margin: 20px 0;">My Rental Requests</h1>
      <p style="font-size: 18px;">Track your vehicle rental requests</p>
   </div>

   <div class="rentals-container">
      <?php if ($rentals_result->num_rows > 0): ?>
         <?php while($rental = $rentals_result->fetch_assoc()): 
            $days = ceil((strtotime($rental['end_date']) - strtotime($rental['start_date'])) / (60 * 60 * 24));
            $total_cost = $days * $rental['price_per_day'];
         ?>
            <div class="rental-card">
               <img src="<?php echo htmlspecialchars($rental['image_url']); ?>" alt="">
               <div class="rental-info">
                  <h3><?php echo htmlspecialchars($rental['brand'] . ' ' . $rental['model']); ?></h3>
                  
                  <span class="status-badge status-<?php echo $rental['status']; ?>">
                     <?php echo strtoupper($rental['status']); ?>
                  </span>

                  <div class="rental-details">
                     <div>
                        <strong><i class="fas fa-calendar-check"></i> Start Date:</strong><br>
                        <?php echo date('M d, Y', strtotime($rental['start_date'])); ?>
                     </div>
                     <div>
                        <strong><i class="fas fa-calendar-times"></i> End Date:</strong><br>
                        <?php echo date('M d, Y', strtotime($rental['end_date'])); ?>
                     </div>
                     <div>
                        <strong><i class="fas fa-clock"></i> Duration:</strong><br>
                        <?php echo $days; ?> days
                     </div>
                     <div>
                        <strong><i class="fas fa-money-bill"></i> Total Cost:</strong><br>
                        Rs <?php echo number_format($total_cost); ?>
                     </div>
                     <div>
                        <strong><i class="fas fa-id-card"></i> License:</strong><br>
                        <?php echo htmlspecialchars($rental['license_number']); ?>
                     </div>
                     <div>
                        <strong><i class="fas fa-calendar"></i> Requested On:</strong><br>
                        <?php echo date('M d, Y', strtotime($rental['request_date'])); ?>
                     </div>
                  </div>

                  <?php if ($rental['status'] == 'accepted'): ?>
                     <div class="collection-message">
                        <strong><i class="fas fa-check-circle"></i> Approved!</strong><br>
                        Please collect your vehicle at our store location:<br>
                        <strong>New Baneswor, Kathmandu, Nepal</strong><br>
                        Contact: +977 1 4782365
                     </div>
                  <?php elseif ($rental['status'] == 'rejected'): ?>
                     <div style="background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; padding: 15px; border-radius: 5px; margin-top: 10px;">
                        <strong><i class="fas fa-times-circle"></i> Rejected</strong><br>
                        <?php echo !empty($rental['admin_message']) ? htmlspecialchars($rental['admin_message']) : 'Your request has been rejected.'; ?>
                     </div>
                  <?php endif; ?>
               </div>
            </div>
         <?php endwhile; ?>
      <?php else: ?>
         <div style="text-align: center; padding: 60px 20px;">
            <i class="fas fa-car" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No rental requests yet</h2>
            <a href="vehicle.php"><button class="btn">Browse Vehicles</button></a>
         </div>
      <?php endif; ?>
   </div>

   <footer>
      <div class="container">
         <div class="footer-content">
            <div class="footer-section">
               <h3>NepalWheels</h3>
               <p>Your trusted car rental partner in Nepal.</p>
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