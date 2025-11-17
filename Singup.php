<?php
session_start();
include 'connect.php'; // Database connection file

if(isset($_POST['signup'])){
    // Get form data and sanitize
    $name = mysqli_real_escape_string($conn, trim($_POST['Name']));
    $email = mysqli_real_escape_string($conn, trim($_POST['Email']));
    $password = $_POST['Password'];
    $confirm_password = $_POST['Confirm_Password'];
    
    // Server-side validation
    $errors = array();
    
    // Check if fields are empty
    if(empty($name)){
        $errors[] = "Name is required";
    }
    
    if(empty($email)){
        $errors[] = "Email is required";
    } elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors[] = "Invalid email format";
    }
    
    if(empty($password)){
        $errors[] = "Password is required";
    } elseif(strlen($password) < 6){
        $errors[] = "Password must be at least 6 characters";
    }
    
    if($password !== $confirm_password){
        $errors[] = "Passwords do not match";
    }
    
    // Check if email already exists
    if(empty($errors)){
        $check_email = "SELECT * FROM users WHERE email='$email' LIMIT 1";
        $result = $conn->query($check_email);
        
        if($result->num_rows > 0){
            $errors[] = "Email already registered";
        }
    }
    
    // If no errors, insert into database
    if(empty($errors)){
        $hashed_password = md5($password);
        $user_type = 'customer'; // Default user type
        
        $sql = "INSERT INTO users (name, email, password, user_type) VALUES ('$name', '$email', '$hashed_password', '$user_type')";
        
        if($conn->query($sql) === TRUE){
            echo "<script>alert('Registration successful! Please login.'); window.location='login.html';</script>";
            exit();
        } else {
            echo "<script>alert('Error: " . $conn->error . "'); window.location='signup.html';</script>";
        }
    } else {
        // Display errors
        $error_message = implode("\\n", $errors);
        echo "<script>alert('$error_message'); window.location='signup.html';</script>";
    }
    
    $conn->close();
}
?>