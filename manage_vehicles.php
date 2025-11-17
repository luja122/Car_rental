<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

// Handle vehicle deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM vehicles WHERE id='$delete_id'";
    if ($conn->query($delete_sql)) {
        echo "<script>alert('Vehicle deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting vehicle');</script>";
    }
}

// Get all vehicles
$vehicles_sql = "SELECT * FROM vehicles ORDER BY created_at DESC";
$vehicles_result = $conn->query($vehicles_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Vehicles - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }
      .vehicles-container {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
      }
      .add-vehicle-btn {
         background: #28a745;
         color: white;
         padding: 15px 30px;
         border: none;
         border-radius: 5px;
         font-size: 18px;
         cursor: pointer;
         text-decoration: none;
         display: inline-block;
         margin-bottom: 30px;
      }
      .vehicle-grid {
         display: grid;
         grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
         gap: 20px;
      }
      .vehicle-card {
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
         overflow: hidden;
      }
      .vehicle-card img {
         width: 100%;
         height: 200px;
         object-fit: cover;
      }
      .vehicle-info {
         padding: 20px;
      }
      .vehicle-details {
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 10px;
         margin: 15px 0;
      }
      .delete-btn {
         background: #dc3545;
         color: white;
         padding: 10px 20px;
         border: none;
         border-radius: 5px;
         cursor: pointer;
         width: 100%;
      }
      .status-available {
         background: #28a745;
         color: white;
         padding: 5px 10px;
         border-radius: 5px;
         font-size: 14px;
         display: inline-block;
      }
      .status-rented {
         background: #ffc107;
         color: #000;
         padding: 5px 10px;
         border-radius: 5px;
         font-size: 14px;
         display: inline-block;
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
         <a href="logout.php"><button>Logout</button></a>
      </div>
   </nav>

   <div class="page-header">
      <h1 style="font-size: 40px;">Manage Vehicles</h1>
      <p style="font-size: 18px;">View and manage vehicle inventory</p>
   </div>

   <div class="vehicles-container">
      <a href="add_vehicle.php" class="add-vehicle-btn">
         <i class="fas fa-plus"></i> Add New Vehicle
      </a>

      <?php if ($vehicles_result->num_rows > 0): ?>
         <div class="vehicle-grid">
            <?php while($vehicle = $vehicles_result->fetch_assoc()): ?>
               <div class="vehicle-card">
                  <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" alt="">
                  <div class="vehicle-info">
                     <h3 style="color: #ff3f34; margin-bottom: 10px;">
                        <?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?>
                     </h3>
                     
                     <span class="status-<?php echo $vehicle['availability']; ?>">
                        <?php echo strtoupper($vehicle['availability']); ?>
                     </span>

                     <div class="vehicle-details">
                        <div>
                           <strong>Type:</strong><br>
                           <?php echo htmlspecialchars($vehicle['vehicle_type']); ?>
                        </div>
                        <div>
                           <strong>Seats:</strong><br>
                           <?php echo $vehicle['seats']; ?> Seats
                        </div>
                        <div>
                           <strong>Fuel:</strong><br>
                           <?php echo htmlspecialchars($vehicle['fuel_type']); ?>
                        </div>
                        <div>
                           <strong>Price:</strong><br>
                           Rs <?php echo number_format($vehicle['price_per_day']); ?>/day
                        </div>
                     </div>

                     <button onclick="if(confirm('Delete this vehicle?')) window.location='?delete=<?php echo $vehicle['id']; ?>'" class="delete-btn">
                        <i class="fas fa-trash"></i> Delete Vehicle
                     </button>
                  </div>
               </div>
            <?php endwhile; ?>
         </div>
      <?php else: ?>
         <div style="text-align: center; padding: 60px; background: white; border-radius: 10px;">
            <i class="fas fa-car" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No vehicles added yet</h2>
            <a href="add_vehicle.php" class="add-vehicle-btn">Add First Vehicle</a>
         </div>
      <?php endif; ?>
   </div>

   <footer>
      <div class="container">
         <div class="copyright">
            <p>&copy; 2023 NepalWheels. All rights reserved.</p>
         </div>
      </div>
   </footer>
</body>
</html>