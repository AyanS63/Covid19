<?php
require "essentials/config.php";

if (isset($_POST['hospital-register'])) {
    // $hospital_name = mysqli_real_escape_string($connection, $_POST['hospital_name']);
    // $email = mysqli_real_escape_string($connection, $_POST['email']);
    // $password = mysqli_real_escape_string($connection, $_POST['password']);
    // $role = mysqli_real_escape_string($connection, $_POST['role']);
    // $address = mysqli_real_escape_string($connection, $_POST['address']);
    // $location = mysqli_real_escape_string($connection, $_POST['location']);
    // $phone = mysqli_real_escape_string($connection, $_POST['phone']);
    $hospital_name = $_POST['hospital_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $address = $_POST['address'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];

    // Encrypt the password
    $encrypted_password = password_hash($password, PASSWORD_BCRYPT);

    // Basic validation
    if (empty($hospital_name) || empty($email) || empty($password) || empty($role) || empty($address) || empty($location) || empty($phone)) {
        echo "<script>alert('Please fill in all fields.')</script>";
        echo "<script>window.location.href='signup.php';</script>"; // Redirect to signup page
        exit();
    }

    // Check if the user already exists
    $result = mysqli_query($connection, "SELECT * FROM `hospital` WHERE email='$email'");

    if ($result) {
        if (mysqli_num_rows($result) > 0) {
            echo "<script>alert('User Already Registered.')</script>";
            echo "<script>window.location.href='login.php';</script>"; // Redirect to login page
            exit();
        } else {
            // Insert a new user
            $insert = "INSERT INTO `hospital`(`hospital_name`, `email`, `password`, `role`, `address`, `location`, `phone`) 
            VALUES ('$hospital_name','$email','$encrypted_password', '$role' ,'$address', '$location', '$phone')";

            $result2 = mysqli_query($connection, $insert);

            if ($result2) {
                echo "<script>alert('Account created successfully.')</script>";
                echo "<script>window.location.href='login.php';</script>"; // Redirect to login page
                exit();
            } else {
                echo "<script>alert('Failed to create an account.')</script>";
            }
        }
    } else {
        echo "<script>alert('Database query failed.')</script>";
    }
}

// Login
require "essentials/config.php";

if (isset($_POST['Login'])) {
    $email = mysqli_real_escape_string($connection, $_POST['loginemail']);
    $password = mysqli_real_escape_string($connection, $_POST['loginpassword']);

    // Basic validation
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password.')</script>";
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }

    $retrieveQuery = "SELECT * FROM hospital WHERE email='$email'";
    $retrieveResult = mysqli_query($connection, $retrieveQuery);

    if ($retrieveResult && mysqli_num_rows($retrieveResult) > 0) {
        $user = mysqli_fetch_assoc($retrieveResult);

        if ($user['status'] === 'waiting for approval') {
            echo "<script>alert('Your account is still waiting for approval. Please wait for admin approval.')</script>";
            echo "<script>window.location.href='login.php';</script>";
            exit();
        }

        if ($user['status'] !== 'approved') {
            echo "<script>alert('Your account is not yet approved. Please wait for admin approval.')</script>";
            echo "<script>window.location.href='login.php';</script>";
            exit();
        }

        if (password_verify($password, $user['password'])) {
            session_start();
            $_SESSION['hospital-id'] = $user['hospital-id'];
            $_SESSION['hospital_name'] = $user['hospital_name'];
            $_SESSION['email'] = $user['email'];

            if ($user['admin_approval'] === 'approved') {
                echo "<script>window.location.href='index.php';</script>";
                exit();
            } else {
                echo "<script>alert('Your account is logged in, but admin approval is required. Please wait for admin approval.')</script>";
                echo "<script>window.location.href='login.php';</script>";
                exit();
            }
        } else {
            echo "<script>alert('Incorrect password.')</script>";
            echo "<script>window.location.href='login.php';</script>";
            exit();
        }
    } else {
        echo "<script>alert('User not found.')</script>";
        echo "<script>window.location.href='signup.php';</script>";
        exit();
    }
}
?>
