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

// Handle sorting
$order = "ORDER BY id DESC";
if (isset($_GET['sort'])) {
    $sort = $_GET['sort'];
    if ($sort == 'price_low') {
        $order = "ORDER BY price_per_day ASC";
    } elseif ($sort == 'price_high') {
        $order = "ORDER BY price_per_day DESC";
    } elseif ($sort == 'seats') {
        $order = "ORDER BY seats DESC";
    }
}

// Handle search
$search_results = null;
$search_query = '';
if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search_query = $_GET['search'];
    $search = mysqli_real_escape_string($conn, $search_query);
    $search_sql = "SELECT * FROM vehicles WHERE (brand LIKE '%$search%' OR model LIKE '%$search%' OR vehicle_type LIKE '%$search%') AND availability='available' $order";
    $search_results = $conn->query($search_sql);
}

// Get all available vehicles
$vehicles_sql = "SELECT * FROM vehicles WHERE availability='available' $order";
$vehicles_result = $conn->query($vehicles_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>All Vehicles - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #007BFF 0%, #FF4500 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }
      .welcome-msg {
         display: inline-block;
         background: rgba(255, 255, 255, 0.2);
         padding: 10px 20px;
         border-radius: 10px;
         margin-bottom: 20px;
      }
      .search-section {
         text-align: center;
         margin: 40px auto;
         max-width: 600px;
         padding: 0 20px;
      }
      .search-bar {
         display: flex;
         gap: 10px;
         background: white;
         padding: 10px;
         border-radius: 10px;
         box-shadow: 0 4px 15px rgba(0,0,0,0.15);
      }
      .search-bar input {
         flex: 1;
         padding: 15px;
         border: 2px solid #ddd;
         border-radius: 8px;
         font-size: 16px;
      }
      .search-bar input:focus {
         outline: none;
         border-color: #ff3f34;
      }
      .search-bar button {
         background-color: #ff3f34;
         color: white;
         padding: 15px 30px;
         border: none;
         border-radius: 8px;
         cursor: pointer;
         font-weight: bold;
         font-size: 16px;
         transition: 0.3s;
      }
      .search-bar button:hover {
         background-color: #e63529;
         transform: translateY(-2px);
      }
      .sort-container {
         text-align: center;
         margin: 30px 0;
         padding: 0 20px;
      }
      .sort-container select {
         padding: 12px 20px;
         border-radius: 8px;
         border: 2px solid #ddd;
         font-size: 16px;
         cursor: pointer;
         background: white;
         min-width: 250px;
      }
      .sort-container select:focus {
         outline: none;
         border-color: #ff3f34;
      }
      .section-title {
         text-align: center;
         color: #ff3f34;
         margin: 40px 0 20px;
         font-size: 32px;
      }
      .clear-search {
         display: inline-block;
         margin: 10px 0;
         padding: 10px 20px;
         background: #6c757d;
         color: white;
         text-decoration: none;
         border-radius: 5px;
         font-size: 14px;
      }
      .clear-search:hover {
         background: #5a6268;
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
      <div class="welcome-msg">
         <i class="fas fa-user"></i> Hello, <?php echo htmlspecialchars($username); ?>!
      </div>
      <h1 style="font-size: 40px; margin: 20px 0;">All Available Vehicles</h1>
      <p style="font-size: 18px;">Find your perfect ride for exploring Nepal</p>
   </div>

   <div class="search-section">
      <form method="GET" action="vehicle.php" class="search-bar">
         <input type="text" name="search" placeholder="Search by brand, model or type..." value="<?php echo htmlspecialchars($search_query); ?>" required>
         <input type="hidden" name="sort" value="<?php echo isset($_GET['sort']) ? htmlspecialchars($_GET['sort']) : ''; ?>">
         <button type="submit"><i class="fas fa-search"></i> Search</button>
      </form>
   </div>

   <div class="sort-container">
      <label for="sort"><i class="fas fa-sort"></i> <strong>Sort by:</strong></label>
      <select id="sort" onchange="sortVehicles(this.value)">
         <option value="">Latest</option>
         <option value="price_low" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_low') ? 'selected' : ''; ?>>Price: Low to High</option>
         <option value="price_high" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'price_high') ? 'selected' : ''; ?>>Price: High to Low</option>
         <option value="seats" <?php echo (isset($_GET['sort']) && $_GET['sort'] == 'seats') ? 'selected' : ''; ?>>Most Seats</option>
      </select>
   </div>

   <script>
      function sortVehicles(sortValue) {
         const searchParam = new URLSearchParams(window.location.search).get('search') || '';
         let url = 'vehicle.php?';
         if (searchParam) url += 'search=' + encodeURIComponent(searchParam) + '&';
         if (sortValue) url += 'sort=' + sortValue;
         window.location.href = url;
      }
   </script>

   <?php if ($search_results !== null): ?>
      <h1 class="section-title">
         <i class="fas fa-search"></i> Search Results for "<?php echo htmlspecialchars($search_query); ?>"
      </h1>
      <div style="text-align: center;">
         <a href="vehicle.php" class="clear-search"><i class="fas fa-times"></i> Clear Search</a>
      </div>
      
      <div class="Vehicle-container" style="margin-bottom: 60px;">
         <?php if ($search_results->num_rows > 0): ?>
            <?php while($vehicle = $search_results->fetch_assoc()): ?>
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
         <?php else: ?>
            <div style="text-align: center; width: 100%; padding: 60px 20px;">
               <i class="fas fa-car" style="font-size: 80px; color: #ddd;"></i>
               <h2 style="color: #666; margin: 20px 0;">No vehicles found matching "<?php echo htmlspecialchars($search_query); ?>"</h2>
               <a href="vehicle.php"><button class="btn">View All Vehicles</button></a>
            </div>
         <?php endif; ?>
      </div>
   <?php endif; ?>

   <h1 class="section-title">
      <?php echo ($search_results !== null) ? 'All Available Vehicles' : 'Available Vehicles'; ?>
   </h1>
   
   <div class="Vehicle-container" style="margin-bottom: 60px;">
      <?php if ($vehicles_result->num_rows > 0): ?>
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
      <?php else: ?>
         <div style="text-align: center; width: 100%; padding: 60px 20px;">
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