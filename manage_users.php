<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

// Handle user deletion
if (isset($_GET['delete'])) {
    $delete_id = intval($_GET['delete']);
    $delete_sql = "DELETE FROM users WHERE id='$delete_id' AND user_type='customer'";
    if ($conn->query($delete_sql)) {
        echo "<script>alert('User deleted successfully');</script>";
    } else {
        echo "<script>alert('Error deleting user');</script>";
    }
}

// Get all customers
$users_sql = "SELECT * FROM users WHERE user_type='customer' ORDER BY created_at DESC";
$users_result = $conn->query($users_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Manage Users - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }
      .users-container {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
      }
      .user-table {
         width: 100%;
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
         overflow: hidden;
      }
      .user-table table {
         width: 100%;
         border-collapse: collapse;
      }
      .user-table th {
         background: #2f3640;
         color: white;
         padding: 15px;
         text-align: left;
      }
      .user-table td {
         padding: 15px;
         border-bottom: 1px solid #eee;
      }
      .user-table tr:hover {
         background: #f9f9f9;
      }
      .delete-btn {
         background: #dc3545;
         color: white;
         padding: 8px 15px;
         border: none;
         border-radius: 5px;
         cursor: pointer;
         text-decoration: none;
         display: inline-block;
      }
      .delete-btn:hover {
         background: #c82333;
      }
      @media (max-width: 768px) {
         .user-table {
            overflow-x: auto;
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
      <h1 style="font-size: 40px;">Manage Users</h1>
      <p style="font-size: 18px;">View and manage customer accounts</p>
   </div>

   <div class="users-container">
      <?php if ($users_result->num_rows > 0): ?>
         <div class="user-table">
            <table>
               <thead>
                  <tr>
                     <th>ID</th>
                     <th>Name</th>
                     <th>Email</th>
                     <th>Registered On</th>
                     <th>Action</th>
                  </tr>
               </thead>
               <tbody>
                  <?php while($user = $users_result->fetch_assoc()): ?>
                     <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><i class="fas fa-user"></i> <?php echo htmlspecialchars($user['name']); ?></td>
                        <td><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></td>
                        <td><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        <td>
                           <a href="?delete=<?php echo $user['id']; ?>" 
                              onclick="return confirm('Are you sure you want to delete this user?')" 
                              class="delete-btn">
                              <i class="fas fa-trash"></i> Delete
                           </a>
                        </td>
                     </tr>
                  <?php endwhile; ?>
               </tbody>
            </table>
         </div>
      <?php else: ?>
         <div style="text-align: center; padding: 60px; background: white; border-radius: 10px;">
            <i class="fas fa-users" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No customers registered yet</h2>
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