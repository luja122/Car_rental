<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

// Get all rental requests
$requests_sql = "SELECT rr.*, u.name as customer_name, u.email as customer_email, 
                 v.brand, v.model, v.image_url, v.price_per_day 
                 FROM rental_requests rr 
                 JOIN users u ON rr.user_id = u.id 
                 JOIN vehicles v ON rr.vehicle_id = v.id 
                 ORDER BY 
                 CASE rr.status 
                    WHEN 'pending' THEN 1 
                    WHEN 'accepted' THEN 2 
                    WHEN 'rejected' THEN 3 
                 END, rr.request_date DESC";
$requests_result = $conn->query($requests_sql);
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Requests - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }

      .requests-container {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
      }

      .request-card {
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
         margin-bottom: 20px;
         padding: 20px;
         display: grid;
         grid-template-columns: 150px 1fr auto;
         gap: 20px;
         align-items: center;
      }

      .request-card img {
         width: 100%;
         border-radius: 10px;
         height: 100px;
         object-fit: cover;
      }

      .request-info h3 {
         color: #ff3f34;
         margin-bottom: 10px;
      }

      .request-details {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
         gap: 10px;
         margin-top: 10px;
      }

      .status-badge {
         display: inline-block;
         padding: 5px 15px;
         border-radius: 20px;
         font-weight: bold;
         font-size: 14px;
         margin-bottom: 10px;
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

      .action-buttons {
         display: flex;
         flex-direction: column;
         gap: 10px;
      }

      .accept-btn {
         background: #28a745;
         color: white;
         padding: 10px 20px;
         border: none;
         border-radius: 5px;
         cursor: pointer;
         text-decoration: none;
         text-align: center;
      }

      .reject-btn {
         background: #dc3545;
         color: white;
         padding: 10px 20px;
         border: none;
         border-radius: 5px;
         cursor: pointer;
         text-decoration: none;
         text-align: center;
      }

      @media (max-width: 768px) {
         .request-card {
            grid-template-columns: 1fr;
         }

         .action-buttons {
            flex-direction: row;
         }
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
      <h1 style="font-size: 40px;">Manage Rental Requests</h1>
      <p style="font-size: 18px;">Review and approve customer rental requests</p>
   </div>

   <div class="requests-container">
      <?php if ($requests_result->num_rows > 0): ?>
         <?php while ($request = $requests_result->fetch_assoc()):
            $days = ceil((strtotime($request['end_date']) - strtotime($request['start_date'])) / (60 * 60 * 24));
            $total_cost = $days * $request['price_per_day'];
         ?>
            <div class="request-card">
               <img src="<?php echo htmlspecialchars($request['image_url']); ?>" alt="">

               <div class="request-info">
                  <span class="status-badge status-<?php echo $request['status']; ?>">
                     <?php echo strtoupper($request['status']); ?>
                  </span>

                  <h3><?php echo htmlspecialchars($request['brand'] . ' ' . $request['model']); ?></h3>

                  <p style="margin: 5px 0;">
                     <strong><i class="fas fa-user"></i> Customer:</strong>
                     <?php echo htmlspecialchars($request['customer_name']); ?>
                     (<?php echo htmlspecialchars($request['customer_email']); ?>)
                  </p>

                  <div class="request-details">
                     <div>
                        <strong>Start Date:</strong><br>
                        <?php echo date('M d, Y', strtotime($request['start_date'])); ?>
                     </div>
                     <div>
                        <strong>End Date:</strong><br>
                        <?php echo date('M d, Y', strtotime($request['end_date'])); ?>
                     </div>
                     <div>
                        <strong>Duration:</strong><br>
                        <?php echo $days; ?> days
                     </div>
                     <div>
                        <strong>Total Cost:</strong><br>
                        Rs <?php echo number_format($total_cost); ?>
                     </div>
                     <div>
                        <strong>License:</strong><br>
                        <?php echo htmlspecialchars($request['license_number']); ?>
                     </div>
                     <div>
                        <strong>License Front:</strong><br>
                        <a href="<?php echo $request['license_front']; ?>" target="_blank">
                           <img src="<?php echo $request['license_front']; ?>"
                              style="width:100px; height:auto; border-radius:5px;">
                        </a>
                     </div>

                     <div>
                        <strong>License Back:</strong><br>
                        <a href="<?php echo $request['license_back']; ?>" target="_blank">
                           <img src="<?php echo $request['license_back']; ?>"
                              style="width:100px; height:auto; border-radius:5px;">
                        </a>
                     </div>

                     <div>
                        <strong>Requested:</strong><br>
                        <?php echo date('M d, Y', strtotime($request['request_date'])); ?>
                     </div>
                  </div>
               </div>

               <?php if ($request['status'] == 'pending'): ?>
                  <div class="action-buttons">
                     <a href="process_request.php?action=accept&id=<?php echo $request['id']; ?>"
                        onclick="return confirm('Accept this rental request?')"
                        class="accept-btn">
                        <i class="fas fa-check"></i> Accept
                     </a>
                     <a href="process_request.php?action=reject&id=<?php echo $request['id']; ?>"
                        onclick="return confirm('Reject this rental request?')"
                        class="reject-btn">
                        <i class="fas fa-times"></i> Reject
                     </a>
                  </div>
               <?php endif; ?>
            </div>
         <?php endwhile; ?>
      <?php else: ?>
         <div style="text-align: center; padding: 60px; background: white; border-radius: 10px;">
            <i class="fas fa-file-alt" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No rental requests yet</h2>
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