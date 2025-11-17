<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Add Vehicle - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }
      .form-container {
         max-width: 600px;
         margin: 40px auto;
         padding: 30px;
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      }
      .form-group {
         margin-bottom: 20px;
      }
      .form-group label {
         display: block;
         margin-bottom: 8px;
         font-weight: bold;
         color: #333;
      }
      .form-group input, .form-group select {
         width: 100%;
         padding: 12px;
         border: 1px solid #ddd;
         border-radius: 5px;
         font-size: 16px;
      }
      .submit-btn {
         background: #28a745;
         color: white;
         padding: 15px;
         border: none;
         border-radius: 5px;
         width: 100%;
         font-size: 18px;
         cursor: pointer;
         font-weight: bold;
      }
      .submit-btn:hover {
         background: #218838;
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
      <h1 style="font-size: 40px;">Add New Vehicle</h1>
      <p style="font-size: 18px;">Add a vehicle to your inventory</p>
   </div>

   <div class="form-container">
      <form action="process_add_vehicle.php" method="POST" id="addVehicleForm">
         <div class="form-group">
            <label for="brand">Brand:</label>
            <input type="text" id="brand" name="brand" placeholder="e.g., Toyota" required>
         </div>

         <div class="form-group">
            <label for="model">Model:</label>
            <input type="text" id="model" name="model" placeholder="e.g., Land Cruiser" required>
         </div>

         <div class="form-group">
            <label for="vehicle_type">Vehicle Type:</label>
            <select id="vehicle_type" name="vehicle_type" required>
               <option value="">Select Type</option>
               <option value="SUV">SUV</option>
               <option value="Sedan">Sedan</option>
               <option value="Hatchback">Hatchback</option>
               <option value="Van">Van</option>
               <option value="Truck">Truck</option>
            </select>
         </div>

         <div class="form-group">
            <label for="seats">Number of Seats:</label>
            <input type="number" id="seats" name="seats" min="2" max="15" placeholder="e.g., 7" required>
         </div>

         <div class="form-group">
            <label for="fuel_type">Fuel Type:</label>
            <select id="fuel_type" name="fuel_type" required>
               <option value="">Select Fuel Type</option>
               <option value="Petrol">Petrol</option>
               <option value="Diesel">Diesel</option>
               <option value="Electric">Electric</option>
               <option value="Hybrid">Hybrid</option>
            </select>
         </div>

         <div class="form-group">
            <label for="price_per_day">Price Per Day (Rs):</label>
            <input type="number" id="price_per_day" name="price_per_day" min="1000" step="100" placeholder="e.g., 10000" required>
         </div>

         <div class="form-group">
            <label for="image_url">Image URL:</label>
            <input type="url" id="image_url" name="image_url" placeholder="https://example.com/image.jpg" required>
            <small style="color: #666; display: block; margin-top: 5px;">Enter the full URL of the vehicle image</small>
         </div>

         <button type="submit" class="submit-btn">
            <i class="fas fa-plus"></i> Add Vehicle
         </button>
      </form>
   </div>

   <footer>
      <div class="container">
         <div class="copyright">
            <p>&copy; 2023 NepalWheels. All rights reserved.</p>
         </div>
      </div>
   </footer>

   <script src="vehicle_validation.js"></script>
</body>
</html>