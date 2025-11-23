<?php
require "essentials/config.php";

// signup 

if (isset($_POST['register'])) {

    
    $username = mysqli_real_escape_string($connection, $_POST['username']);
    $email = mysqli_real_escape_string($connection, $_POST['email']);
    $password = mysqli_real_escape_string($connection, $_POST['password']);
    $address = mysqli_real_escape_string($connection, $_POST['address']);
    $location = mysqli_real_escape_string($connection, $_POST['location']);
    $phone = mysqli_real_escape_string($connection, $_POST['phone']);

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($address) || empty($location) || empty($phone)) {
        echo "<script>alert('Please fill in all fields.')</script>";
        echo "<script>window.location.href='signup.php';</script>";
        exit();
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<script>alert('Invalid email format.')</script>";
        echo "<script>window.location.href='signup.php';</script>";
        exit();
    }

    // Check if the email is already registered
    $checkQuery = "SELECT * FROM patient WHERE email='$email'";
    $checkResult = mysqli_query($connection, $checkQuery);

    if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('User already registered.')</script>";
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }

    // Encrypt password
    $encrypted_password = password_hash($password, PASSWORD_BCRYPT);

    // Insert a new user
    $addQuery = "INSERT INTO patient (username, email, password, address, location, phone) VALUES ('$username','$email','$encrypted_password','$address','$location','$phone')";

    $result = mysqli_query($connection, $addQuery);

    if ($result) {
        header("location: login.php");
        exit();
    } else {
        echo "<script>alert('Failed to create an account.')</script>";
        echo "<script>window.location.href='signup.php';</script>";
        exit();
    }
};

// login 

if (isset($_POST['Login'])) {
    $email = mysqli_real_escape_string($connection, $_POST['loginemail']);
    $password = mysqli_real_escape_string($connection, $_POST['loginpassword']);

    // Basic validation
    if (empty($email) || empty($password)) {
        echo "<script>alert('Please enter both email and password.')</script>";
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }

    // Retrieve user information based on the provided email
    $retrieveQuery = "SELECT * FROM patient WHERE email='$email'";
    $retrieveResult = mysqli_query($connection, $retrieveQuery);

    if ($retrieveResult && mysqli_num_rows($retrieveResult) > 0) {
        $user = mysqli_fetch_assoc($retrieveResult);


        if (password_verify($password, $user['password'])) {

            session_start();
            $_SESSION['patient-id'] = $user['patient-id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['username'] = $user['username'];
            echo "<script>window.location.href='profile.php';</script>";
            exit();

            echo "<script>alert('Incorrect password.')</script>";
            echo "<script>window.location.href='login.php';</script>";
            exit();
        }
    } else {

        echo "<script>alert('User not found.')</script>";
        echo "<script>window.location.href='login.php';</script>";
        exit();
    }
};

 

//   profile edit 
if (isset($_POST['edit_profile'])) {
    session_start();

    // Assuming you store user information in sessions
    $patient_id = $_SESSION['patient-id'];

    $username = $_POST['username'];
    $email =  $_POST['email'];
    $password = $_POST['password'];
    $address = $_POST['address'];
    $location = $_POST['location'];
    $phone = $_POST['phone'];

    // Basic validation
    if (empty($username) || empty($email) || empty($password) || empty($address) || empty($location) ||   empty($phone)) {
        echo "<script>alert('Please fill in all fields.')</script>";
        echo "<script>window.location.href='edit_profile.php';</script>";
        exit();
    }

    // Update user profile
    $updatequery = "UPDATE `patient` SET `username`='$username', `email`='$email', `password`='$password', `address`='$address', `location`='$location', `phone`='$phone' WHERE `patient-id`='$patient_id'";
    
    $updateResult = mysqli_query($connection, $updatequery);
    
    if ($updateResult) {
        // Update successful, redirect to the profile page or dashboard
        echo "<script>window.location.href='profile.php';</script>";
        exit();
    } else {
        // Failed to update profile
        echo "<script>alert('Failed to update profile.')</script>";
        echo "<script>window.location.href='edit_profile.php';</script>";
        exit();
    }
    
};








