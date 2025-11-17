<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

$user_id = $_SESSION['user_id'];

// Get admin details
$user_sql = "SELECT name FROM users WHERE id='$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();
$username = $user['name'];

// Get statistics - FIXED: proper queries
$total_users_result = $conn->query("SELECT COUNT(*) as count FROM users WHERE user_type='customer'");
$total_users = $total_users_result->fetch_assoc()['count'];

$total_vehicles_result = $conn->query("SELECT COUNT(*) as count FROM vehicles");
$total_vehicles = $total_vehicles_result->fetch_assoc()['count'];

$pending_requests_result = $conn->query("SELECT COUNT(*) as count FROM rental_requests WHERE status='pending'");
$pending_requests = $pending_requests_result->fetch_assoc()['count'];

$accepted_requests_result = $conn->query("SELECT COUNT(*) as count FROM rental_requests WHERE status='accepted'");
$accepted_requests = $accepted_requests_result->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Admin Dashboard - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .admin-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
      }
      .welcome-section {
         display: flex;
         justify-content: space-between;
         align-items: center;
         max-width: 1200px;
         margin: 0 auto;
         flex-wrap: wrap;
         gap: 20px;
      }
      .stats-container {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
         gap: 20px;
         max-width: 1200px;
         margin: -30px auto 40px;
         padding: 0 20px;
      }
      .stat-card {
         background: white;
         padding: 25px;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
         text-align: center;
      }
      .stat-card i {
         font-size: 40px;
         margin-bottom: 15px;
      }
      .stat-card h3 {
         font-size: 32px;
         margin: 10px 0;
      }
      .admin-nav {
         background: white;
         box-shadow: 0 2px 5px rgba(0,0,0,0.1);
         padding: 20px;
         margin: 20px auto;
         max-width: 1200px;
         border-radius: 10px;
         display: flex;
         gap: 15px;
         flex-wrap: wrap;
         justify-content: center;
      }
      .admin-nav a {
         background: #ff3f34;
         color: white;
         padding: 12px 25px;
         border-radius: 5px;
         text-decoration: none;
         font-weight: bold;
         transition: 0.3s;
      }
      .admin-nav a:hover {
         background: #e63529;
         transform: translateY(-2px);
      }
   </style>
</head>
<body>
   <nav style="background: #2f3640; padding: 15px;">
      <a href="admin_dashboard.php" id="main-logo" style="color: white;">NepalWheels - Admin</a>
      <div id="nav-text">
         <a href="admin_dashboard.php" style="color: white;">Dashboard</a>
         <a href="manage_users.php" style="color: white;">Users</a>
         <a href="manage_vehicles.php" style="color: white;">Vehicles</a>
         <a href="manage_requests.php" style="color: white;">Requests</a>
         <a href="view_messages.php" style="color: white;">Messages</a>
         <a href="logout.php"><button>Logout</button></a>
      </div>
   </nav>

   <div class="admin-header">
      <div class="welcome-section">
         <div>
            <h1 style="font-size: 40px; margin-bottom: 10px;">Admin Dashboard</h1>
            <p style="font-size: 18px;"><i class="fas fa-user-shield"></i> Welcome, <?php echo htmlspecialchars($username); ?>!</p>
         </div>
      </div>
   </div>

   <div class="stats-container">
      <div class="stat-card">
         <i class="fas fa-users" style="color: #007bff;"></i>
         <h3><?php echo $total_users; ?></h3>
         <p>Total Customers</p>
      </div>
      <div class="stat-card">
         <i class="fas fa-car" style="color: #28a745;"></i>
         <h3><?php echo $total_vehicles; ?></h3>
         <p>Total Vehicles</p>
      </div>
      <div class="stat-card">
         <i class="fas fa-clock" style="color: #ffc107;"></i>
         <h3><?php echo $pending_requests; ?></h3>
         <p>Pending Requests</p>
      </div>
      <div class="stat-card">
         <i class="fas fa-check-circle" style="color: #ff3f34;"></i>
         <h3><?php echo $accepted_requests; ?></h3>
         <p>Accepted Rentals</p>
      </div>
   </div>

   <div class="admin-nav">
      <a href="manage_users.php"><i class="fas fa-users"></i> Manage Users</a>
      <a href="manage_vehicles.php"><i class="fas fa-car"></i> Manage Vehicles</a>
      <a href="manage_requests.php"><i class="fas fa-file-alt"></i> Manage Requests</a>
   </div>

   <div style="max-width: 1200px; margin: 40px auto; padding: 20px;">
      <h2 style="color: #ff3f34; text-align: center; margin-bottom: 30px;">Quick Overview</h2>
      
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
         <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #007bff; margin-bottom: 15px;"><i class="fas fa-info-circle"></i> System Overview</h3>
            <p>Welcome to the NepalWheels Admin Dashboard. From here you can manage all aspects of the car rental system including users, vehicles, and rental requests.</p>
         </div>

         <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #28a745; margin-bottom: 15px;"><i class="fas fa-tasks"></i> Quick Actions</h3>
            <ul style="list-style: none; padding: 0;">
               <li style="margin: 10px 0;"><a href="manage_requests.php" style="color: #333;"><i class="fas fa-arrow-right"></i> Review pending requests</a></li>
               <li style="margin: 10px 0;"><a href="manage_vehicles.php" style="color: #333;"><i class="fas fa-arrow-right"></i> Add new vehicles</a></li>
               <li style="margin: 10px 0;"><a href="manage_users.php" style="color: #333;"><i class="fas fa-arrow-right"></i> View customer list</a></li>
            </ul>
         </div>

         <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            <h3 style="color: #ffc107; margin-bottom: 15px;"><i class="fas fa-bell"></i> Notifications</h3>
            <p><strong><?php echo $pending_requests; ?></strong> rental request(s) waiting for your approval.</p>
            <?php if ($pending_requests > 0): ?>
               <a href="manage_requests.php"><button class="btn" style="margin-top: 10px;">View Requests</button></a>
            <?php endif; ?>
         </div>
      </div>
   </div>

   <footer>
      <div class="container">
         <div class="footer-content">
            <div class="footer-section">
               <h3>NepalWheels Admin</h3>
               <p>Managing Nepal's premier car rental service</p>
            </div>
            <div class="footer-section">
               <h3>Contact</h3>
               <p><i class="fas fa-map-marker-alt"></i> New Baneswor, Kathmandu</p>
               <p><i class="fas fa-phone"></i> +977 1 4782365</p>
            </div>
         </div>
         <div class="copyright">
            <p>&copy; 2023 NepalWheels. All rights reserved.</p>
         </div>
      </div>
   </footer>
</body>
</html>