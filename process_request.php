<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_type'] != "admin") {
   header("Location: login.html");
   exit;
}

if (isset($_GET['action']) && isset($_GET['id'])) {
    $action = $_GET['action'];
    $request_id = intval($_GET['id']);

    // Get request details
    $check_sql = "SELECT * FROM rental_requests WHERE id='$request_id'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        $request = $check_result->fetch_assoc();
        
        if ($action == 'accept') {
            // Update request status to accepted
            $update_sql = "UPDATE rental_requests SET status='accepted', admin_message='Your rental request has been approved. Please collect your vehicle at our store location: New Baneswor, Kathmandu, Nepal. Contact: +977 1 4782365' WHERE id='$request_id'";
            
            if ($conn->query($update_sql)) {
                // Update vehicle availability to rented
                $vehicle_id = $request['vehicle_id'];
                $vehicle_sql = "UPDATE vehicles SET availability='rented' WHERE id='$vehicle_id'";
                $conn->query($vehicle_sql);
                
                echo "<script>alert('Request accepted successfully!'); window.location='manage_requests.php';</script>";
            } else {
                echo "<script>alert('Error updating request'); window.location='manage_requests.php';</script>";
            }
            
        } elseif ($action == 'reject') {
            // Update request status to rejected
            $update_sql = "UPDATE rental_requests SET status='rejected', admin_message='We regret to inform you that your rental request has been rejected. Please contact us for more information.' WHERE id='$request_id'";
            
            if ($conn->query($update_sql)) {
                echo "<script>alert('Request rejected'); window.location='manage_requests.php';</script>";
            } else {
                echo "<script>alert('Error updating request'); window.location='manage_requests.php';</script>";
            }
        } else {
            header("Location: manage_requests.php");
            exit;
        }
    } else {
        echo "<script>alert('Request not found'); window.location='manage_requests.php';</script>";
    }

    $conn->close();
} else {
    header("Location: manage_requests.php");
    exit;
}
?>