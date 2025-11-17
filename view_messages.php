<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

// Get all contact messages
$messages_sql = "SELECT cm.*, u.name as user_name 
                 FROM contact_messages cm 
                 LEFT JOIN users u ON cm.user_id = u.id 
                 ORDER BY cm.created_at DESC";
$messages_result = $conn->query($messages_sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Contact Messages - NepalWheels</title>
   <link rel="stylesheet" href="index-2.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
      .page-header {
         background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
         color: white;
         padding: 60px 20px 30px;
         text-align: center;
      }
      .messages-container {
         max-width: 1200px;
         margin: 40px auto;
         padding: 20px;
      }
      .message-card {
         background: white;
         border-radius: 10px;
         box-shadow: 0 4px 10px rgba(0,0,0,0.1);
         padding: 20px;
         margin-bottom: 20px;
      }
      .message-header {
         display: flex;
         justify-content: space-between;
         align-items: center;
         margin-bottom: 15px;
         padding-bottom: 15px;
         border-bottom: 2px solid #eee;
      }
      .user-badge {
         background: #28a745;
         color: white;
         padding: 5px 10px;
         border-radius: 5px;
         font-size: 12px;
      }
      .guest-badge {
         background: #6c757d;
         color: white;
         padding: 5px 10px;
         border-radius: 5px;
         font-size: 12px;
      }
      .message-content {
         padding: 15px;
         background: #f8f9fa;
         border-radius: 5px;
         margin-top: 15px;
      }
      .contact-info {
         display: grid;
         grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
         gap: 10px;
         margin-top: 15px;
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

   <div class="page-header">
      <h1 style="font-size: 40px;">Contact Messages</h1>
      <p style="font-size: 18px;">View customer inquiries and messages</p>
   </div>

   <div class="messages-container">
      <?php if ($messages_result && $messages_result->num_rows > 0): ?>
         <?php while($msg = $messages_result->fetch_assoc()): ?>
            <div class="message-card">
               <div class="message-header">
                  <div>
                     <h3 style="color: #ff3f34; margin: 0;">
                        <?php echo htmlspecialchars($msg['first_name'] . ' ' . $msg['last_name']); ?>
                     </h3>
                     <?php if ($msg['user_id']): ?>
                        <span class="user-badge"><i class="fas fa-user-check"></i> Registered User</span>
                        <?php if ($msg['user_name']): ?>
                           <small style="color: #666; margin-left: 10px;">
                              Account: <?php echo htmlspecialchars($msg['user_name']); ?>
                           </small>
                        <?php endif; ?>
                     <?php else: ?>
                        <span class="guest-badge"><i class="fas fa-user"></i> Guest</span>
                     <?php endif; ?>
                  </div>
                  <div style="text-align: right; color: #666;">
                     <i class="fas fa-clock"></i> 
                     <?php echo date('M d, Y - h:i A', strtotime($msg['created_at'])); ?>
                  </div>
               </div>

               <div class="contact-info">
                  <div>
                     <strong><i class="fas fa-envelope"></i> Email:</strong><br>
                     <a href="mailto:<?php echo $msg['email']; ?>" style="color: #007bff;">
                        <?php echo htmlspecialchars($msg['email']); ?>
                     </a>
                  </div>
                  <div>
                     <strong><i class="fas fa-phone"></i> Phone:</strong><br>
                     <a href="tel:<?php echo $msg['phone']; ?>" style="color: #007bff;">
                        <?php echo htmlspecialchars($msg['phone']); ?>
                     </a>
                  </div>
               </div>

               <div class="message-content">
                  <strong><i class="fas fa-comment"></i> Message:</strong><br>
                  <?php echo nl2br(htmlspecialchars($msg['message'])); ?>
               </div>
            </div>
         <?php endwhile; ?>
      <?php else: ?>
         <div style="text-align: center; padding: 60px; background: white; border-radius: 10px;">
            <i class="fas fa-inbox" style="font-size: 80px; color: #ddd;"></i>
            <h2 style="color: #666; margin: 20px 0;">No messages yet</h2>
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