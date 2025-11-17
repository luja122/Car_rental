<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "customer") {
   header("Location: login.html");
   exit;
}

$user_id = $_SESSION['user_id'];
$vehicle_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get vehicle details
$vehicle_sql = "SELECT * FROM vehicles WHERE id='$vehicle_id' AND availability='available'";
$vehicle_result = $conn->query($vehicle_sql);

if ($vehicle_result->num_rows == 0) {
   echo "<script>alert('Vehicle not available'); window.location='vehicle.php';</script>";
   exit;
}

$vehicle = $vehicle_result->fetch_assoc();

// Get user details
$user_sql = "SELECT name FROM users WHERE id='$user_id'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Rent Vehicle - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .rental-container {
         max-width: 900px;
         margin: 40px auto;
         padding: 20px;
         display: grid;
         grid-template-columns: 1fr 1fr;
         gap: 40px;
      }

      .vehicle-info {
         background: white;
         padding: 20px;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
      }

      .vehicle-info img {
         width: 100%;
         border-radius: 10px;
      }

      .rental-form {
         background: white;
         padding: 30px;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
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

      .form-group input {
         width: 100%;
         padding: 10px;
         border: 1px solid #ddd;
         border-radius: 5px;
         font-size: 16px;
      }

      .terms-box {
         background: #f9f9f9;
         padding: 15px;
         border-radius: 5px;
         max-height: 150px;
         overflow-y: scroll;
         border: 1px solid #ddd;
         margin-bottom: 10px;
      }

      .checkbox-group {
         display: flex;
         align-items: center;
         gap: 10px;
      }

      .checkbox-group input[type="checkbox"] {
         width: auto;
      }

      @media (max-width: 768px) {
         .rental-container {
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
         <a href="logout.php"><button>Logout</button></a>
      </div>
   </nav>

   <div class="rental-container">
      <div class="vehicle-info">
         <img src="<?php echo htmlspecialchars($vehicle['image_url']); ?>" alt="">
         <h2 style="color: #ff3f34; margin: 20px 0;"><?php echo htmlspecialchars($vehicle['brand'] . ' ' . $vehicle['model']); ?></h2>
         <h3 style="color: #ff3f34;">Rs <?php echo number_format($vehicle['price_per_day']); ?> / day</h3>
         <div class="vehicle-icon" style="margin: 20px 0;">
            <span><i class="fas fa-car"></i> <?php echo htmlspecialchars($vehicle['vehicle_type']); ?></span>
            <span><i class="fas fa-user"></i> <?php echo $vehicle['seats']; ?> Seats</span>
            <span><i class="fas fa-gas-pump"></i> <?php echo htmlspecialchars($vehicle['fuel_type']); ?></span>
         </div>
      </div>

      <div class="rental-form">
         <h2 style="color: #ff3f34; margin-bottom: 20px;">Rental Request Form</h2>
            <form action="process_rental.php" method="POST" id="rentalForm" enctype="multipart/form-data">

            <input type="hidden" name="vehicle_id" value="<?php echo $vehicle['id']; ?>">

            <div class="form-group">
               <label for="start_date">Start Date:</label>
               <input type="date" id="start_date" name="start_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
               <label for="end_date">End Date:</label>
               <input type="date" id="end_date" name="end_date" required min="<?php echo date('Y-m-d'); ?>">
            </div>

            <div class="form-group">
               <label for="license_number">Driving License Number:</label>
               <input type="text" id="license_number" name="license_number" placeholder="Enter your license number" required>
            </div>

            <div class="form-group">
               <label for="license_front">Upload License (Front Side):</label>
               <input type="file" name="license_front" id="license_front" accept="image/*" required>
            </div>

            <div class="form-group">
               <label for="license_back">Upload License (Back Side):</label>
               <input type="file" name="license_back" id="license_back" accept="image/*" required>
            </div>


            <div class="form-group">
               <label>Terms and Conditions:</label>
               <div class="terms-box">
                  <h4>Rental Terms and Conditions</h4>
                  <p><strong>1. Age Requirement:</strong> Driver must be at least 21 years old.</p>
                  <p><strong>2. Valid License:</strong> A valid driving license is mandatory.</p>
                  <p><strong>3. Security Deposit:</strong> A refundable security deposit is required.</p>
                  <p><strong>4. Fuel Policy:</strong> Return vehicle with same fuel level.</p>
                  <p><strong>5. Insurance:</strong> Basic insurance is included.</p>
                  <p><strong>6. Damages:</strong> Any damages will be charged to the renter.</p>
                  <p><strong>7. Late Return:</strong> Additional charges apply for late returns.</p>
                  <p><strong>8. Cancellation:</strong> Cancellation must be made 24 hours in advance.</p>
                  <p><strong>9. Traffic Violations:</strong> All fines are responsibility of renter.</p>
                  <p><strong>10. Usage:</strong> Vehicle should not be used for illegal activities.</p>
               </div>
               <div class="checkbox-group">
                  <input type="checkbox" id="terms" name="terms" required>
                  <label for="terms" style="font-weight: normal;">I accept the terms and conditions</label>
               </div>
            </div>

            <button type="submit" class="btn" style="width: 100%; margin: 0;">Submit Rental Request</button>
         </form>
      </div>
   </div>

   <script src="rental_validation.js"></script>
</body>

</html>