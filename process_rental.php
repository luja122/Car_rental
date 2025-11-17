<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "customer") {
    header("Location: login.html");
    exit;
}

$user_id = $_SESSION['user_id'];
$vehicle_id = $_POST['vehicle_id'];
$start_date = $_POST['start_date'];
$end_date = $_POST['end_date'];
$license_number = $_POST['license_number'];

// ----------- FILE UPLOAD SETTINGS ---------------
$upload_dir = "uploads/licenses/";
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// ---------- UPLOAD FRONT IMAGE ---------------
$front_name = time() . "_front_" . basename($_FILES['license_front']['name']);
$front_path = $upload_dir . $front_name;
move_uploaded_file($_FILES['license_front']['tmp_name'], $front_path);

// ---------- UPLOAD BACK IMAGE ----------------
$back_name = time() . "_back_" . basename($_FILES['license_back']['name']);
$back_path = $upload_dir . $back_name;
move_uploaded_file($_FILES['license_back']['tmp_name'], $back_path);

// ---------- INSERT RENTAL REQUEST ------------
$sql = "INSERT INTO rental_requests (user_id, vehicle_id, start_date, end_date, license_number, license_front, license_back, status)
        VALUES ('$user_id', '$vehicle_id', '$start_date', '$end_date', '$license_number', '$front_path', '$back_path', 'pending')";

if ($conn->query($sql)) {
    echo "<script>alert('Rental request submitted successfully!'); window.location='my_rentals.php';</script>";
} else {
    echo "Error: " . $conn->error;
}
?>
