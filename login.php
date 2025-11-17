<?php
session_start();
include 'connect.php'; // make sure this has $conn = new mysqli(...);

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']); // same as in DB

    $sql = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = $conn->query($sql);

    if($result->num_rows == 1){
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_type'] = $user['user_type'];

        if($user['user_type'] == 'admin'){
            header("Location: admin_dashboard.php");
            exit();
        } else {
            header("Location: customer_dashboard.php");
            exit();
        }
    } else {
        echo "<script>alert('Invalid email or password'); window.location='login.html';</script>";
    }
}
?>
