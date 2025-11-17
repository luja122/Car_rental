<?php
include 'config.php';

if (!isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit;
}

// Handle update booking status
if ($_POST && isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $stmt = $pdo->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->execute([$status, $booking_id]);
    header('Location: bookings.php');
    exit;
}

// Handle delete booking
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: bookings.php');
    exit;
}

// Fetch all bookings with car and customer details
$bookings = $pdo->query("
    SELECT b.*, c.model, c.vehicle_number, cust.name as customer_name 
    FROM bookings b 
    JOIN cars c ON b.car_id = c.id 
    JOIN customers cust ON b.customer_id = cust.id
    ORDER BY b.created_at DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings - Car Rental Admin</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Car Rental Admin Panel</h1>
            <nav>
                <a href="dashboard.php">Dashboard</a>
                <a href="cars.php">Manage Cars</a>
                <a href="bookings.php">Manage Bookings</a>
                <a href="customers.php">Manage Customers</a>
                <a href="logout.php">Logout</a>
            </nav>
        </header>
        <main>
            <h2>Manage Bookings</h2>
            <div class="table-section">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Car</th>
                            <th>Customer</th>
                            <th>Booking Date</th>
                            <th>Return Date</th>
                            <th>Total Amount</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking): ?>
                        <tr>
                            <td><?php echo $booking['id']; ?></td>
                            <td><?php echo $booking['model'] . ' (' . $booking['vehicle_number'] . ')'; ?></td>
                            <td><?php echo $booking['customer_name']; ?></td>
                            <td><?php echo $booking['booking_date']; ?></td>
                            <td><?php echo $booking['return_date']; ?></td>
                            <td><?php echo $booking['total_amount']; ?></td>
                            <td>
                                <form method="POST" style="display:inline;">
                                    <input type="hidden" name="booking_id" value="<?php echo $booking['id']; ?>">
                                    <select name="status" onchange="this.form.submit()">
                                        <option value="pending" <?php echo $booking['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                        <option value="confirmed" <?php echo $booking['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                        <option value="returned" <?php echo $booking['status'] == 'returned' ? 'selected' : ''; ?>>Returned</option>
                                        <option value="cancelled" <?php echo $booking['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                    </select>
                                    <input type="hidden" name="update_status" value="1">
                                </form>
                            </td>
                            <td>
                                <a href="bookings.php?delete=<?php echo $booking['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>