<?php
include 'connect.php';

echo "<h2>NepalWheels System Diagnostic</h2>";
echo "<style>body{font-family:Arial;padding:20px;} .success{color:green;} .error{color:red;} .info{color:blue;}</style>";

// Check database connection
echo "<h3>1. Database Connection</h3>";
if ($conn->connect_error) {
    echo "<p class='error'>❌ Connection failed: " . $conn->connect_error . "</p>";
} else {
    echo "<p class='success'>✅ Database connected successfully</p>";
}

// Check users table
echo "<h3>2. Users Table</h3>";
$users_check = $conn->query("DESCRIBE users");
if ($users_check) {
    echo "<p class='success'>✅ Users table exists</p>";
    echo "<table border='1' cellpadding='5'><tr><th>Field</th><th>Type</th></tr>";
    while($row = $users_check->fetch_assoc()) {
        echo "<tr><td>" . $row['Field'] . "</td><td>" . $row['Type'] . "</td></tr>";
    }
    echo "</table>";
    
    // Count users
    $count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];
    echo "<p class='info'>Total users: $count</p>";
    
    // Check admin
    $admin = $conn->query("SELECT * FROM users WHERE user_type='admin'")->fetch_assoc();
    if ($admin) {
        echo "<p class='success'>✅ Admin user exists: " . $admin['email'] . "</p>";
    } else {
        echo "<p class='error'>❌ No admin user found</p>";
    }
} else {
    echo "<p class='error'>❌ Users table not found: " . $conn->error . "</p>";
}

// Check vehicles table
echo "<h3>3. Vehicles Table</h3>";
$vehicles_check = $conn->query("DESCRIBE vehicles");
if ($vehicles_check) {
    echo "<p class='success'>✅ Vehicles table exists</p>";
    echo "<table border='1' cellpadding='5'><tr><th>Field</th><th>Type</th></tr>";
    $has_vehicle_type = false;
    while($row = $vehicles_check->fetch_assoc()) {
        echo "<tr><td>" . $row['Field'] . "</td><td>" . $row['Type'] . "</td></tr>";
        if ($row['Field'] == 'vehicle_type') {
            $has_vehicle_type = true;
        }
    }
    echo "</table>";
    
    if ($has_vehicle_type) {
        echo "<p class='success'>✅ vehicle_type column exists</p>";
    } else {
        echo "<p class='error'>❌ vehicle_type column missing! Run this SQL:</p>";
        echo "<code>ALTER TABLE vehicles ADD COLUMN vehicle_type VARCHAR(50) NOT NULL AFTER model;</code>";
    }
    
    // Count vehicles
    $count = $conn->query("SELECT COUNT(*) as total FROM vehicles")->fetch_assoc()['total'];
    echo "<p class='info'>Total vehicles: $count</p>";
} else {
    echo "<p class='error'>❌ Vehicles table not found: " . $conn->error . "</p>";
}

// Check rental_requests table
echo "<h3>4. Rental Requests Table</h3>";
$requests_check = $conn->query("DESCRIBE rental_requests");
if ($requests_check) {
    echo "<p class='success'>✅ Rental requests table exists</p>";
    
    // Count requests
    $count = $conn->query("SELECT COUNT(*) as total FROM rental_requests")->fetch_assoc()['total'];
    echo "<p class='info'>Total rental requests: $count</p>";
} else {
    echo "<p class='error'>❌ Rental requests table not found: " . $conn->error . "</p>";
}

// Test adding a vehicle
echo "<h3>5. Test Vehicle Insert</h3>";
$test_sql = "INSERT INTO vehicles (brand, model, vehicle_type, seats, fuel_type, price_per_day, image_url, availability) 
             VALUES ('Test', 'Model', 'SUV', 5, 'Petrol', 5000.00, 'https://example.com/image.jpg', 'available')";

if ($conn->query($test_sql)) {
    echo "<p class='success'>✅ Test vehicle added successfully</p>";
    // Delete test vehicle
    $conn->query("DELETE FROM vehicles WHERE brand='Test' AND model='Model'");
    echo "<p class='info'>Test vehicle removed</p>";
} else {
    echo "<p class='error'>❌ Failed to add test vehicle: " . $conn->error . "</p>";
}

// Session test
echo "<h3>6. PHP Session Test</h3>";
session_start();
$_SESSION['test'] = 'working';
if (isset($_SESSION['test'])) {
    echo "<p class='success'>✅ Sessions are working</p>";
} else {
    echo "<p class='error'>❌ Sessions not working</p>";
}

echo "<hr>";
echo "<p><strong>Recommendations:</strong></p>";
echo "<ul>";
echo "<li>If vehicle_type column is missing, run the SQL command shown above</li>";
echo "<li>Make sure admin email is: admin@nepalwheels.com</li>";
echo "<li>Make sure admin password hash is: 0192023a7bbd73250516f069df18b500 (password: admin123)</li>";
echo "<li>Check file permissions - all PHP files should be readable</li>";
echo "</ul>";

$conn->close();
?>