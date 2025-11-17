<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $brand = mysqli_real_escape_string($conn, trim($_POST['brand']));
    $model = mysqli_real_escape_string($conn, trim($_POST['model']));
    $vehicle_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
    $seats = intval($_POST['seats']);
    $fuel_type = mysqli_real_escape_string($conn, $_POST['fuel_type']);
    $price_per_day = floatval($_POST['price_per_day']);
    $image_url = mysqli_real_escape_string($conn, trim($_POST['image_url']));

    $errors = array();

    // Server-side validation
    if (empty($brand) || strlen($brand) < 2) {
        $errors[] = "Brand must be at least 2 characters";
    }

    if (empty($model) || strlen($model) < 2) {
        $errors[] = "Model must be at least 2 characters";
    }

    if (empty($vehicle_type)) {
        $errors[] = "Vehicle type is required";
    }

    if ($seats < 2 || $seats > 15) {
        $errors[] = "Seats must be between 2 and 15";
    }

    if (empty($fuel_type)) {
        $errors[] = "Fuel type is required";
    }

    if ($price_per_day < 1000) {
        $errors[] = "Price must be at least Rs 1000";
    }

    if (empty($image_url) || !filter_var($image_url, FILTER_VALIDATE_URL)) {
        $errors[] = "Valid image URL is required";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO vehicles (brand, model, vehicle_type, seats, fuel_type, price_per_day, image_url, availability) 
                VALUES ('$brand', '$model', '$vehicle_type', '$seats', '$fuel_type', '$price_per_day', '$image_url', 'available')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Vehicle added successfully!'); window.location='manage_vehicles.php';</script>";
        } else {
            echo "<script>alert('Error adding vehicle: " . $conn->error . "'); window.location='add_vehicle.php';</script>";
        }
    } else {
        $error_message = implode("\\n", $errors);
        echo "<script>alert('$error_message'); window.history.back();</script>";
    }

    $conn->close();
} else {
    header("Location: add_vehicle.php");
    exit;
}
?>