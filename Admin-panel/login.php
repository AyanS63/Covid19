<!DOCTYPE html>
<html lang="en">
<?php 

require "essentials/config.php";

?>
<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:46 GMT -->
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <title>Login</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/images.png">

		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
		
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
    </head>
    <body>
	
		<!-- Main Wrapper -->
        <div class="main-wrapper login-body">
            <div class="login-wrapper">
            	<div class="container">
                	<div class="loginbox">
                    	<div class="login-left">
							<img class="img-fluid" src="assets/img/images.png" alt="Logo">
                        </div>
                        <div class="login-right">
							<div class="login-right-wrap">
								<h1>Login</h1>
								<p class="account-subtitle">Access to our dashboard</p>
								
								<!-- Form -->
								<form action="" method="post" class="form-group">
									<div class="form-group">
										<input class="form-control"  name="loginemail" type="email" placeholder="Email">
									</div>
									<div class="form-group">
										<input class="form-control"  name="loginpassword" type="password" placeholder="Password">
									</div>
									<div class="form-group">
										<button class="btn login-btn-primary btn-block"  name="admin" type="submit">Login</button>
									</div>
								</form>

								<?php

if (isset($_POST['admin'])) {
    // Your database connection and other initializations

    $email = mysqli_real_escape_string($connection, $_POST['loginemail']);
    $pass = mysqli_real_escape_string($connection, $_POST['loginpassword']);

    $query = "SELECT * FROM `admin` WHERE email='$email';";
    $result = mysqli_query($connection, $query) or die("failed to login");

    if(mysqli_num_rows($result) > 0){
		$row = mysqli_fetch_assoc($result);
	//	print_r($row); // Check what data is fetched from the database

        $registeredEmail = $row['email'];
        $registeredPass = $row['password']; 
        $registeredUsername = $row['username'];
if($registeredPass==$pass){

	$matchPass = true; 
}else{
	$matchPass = false; 

}

        if ($matchPass) {
			session_start();
            $_SESSION['aname'] = $registeredUsername;
            $_SESSION['aemail'] = $registeredEmail;

            // Send headers before any output
            echo "<script>alert('Login Success')
			window.location.href='index.php';</script>";
            exit(); // Ensure script execution stops after redirect JavaScript
        } else {
            echo "<script>alert('Invalid Credentials')</script>";
        }
    } else {
        echo "<script>alert('You are not an admin. Please login to your relevant panel')
		window.location.href='../main.php';
		</script>";
       
        exit(); // Ensure script execution stops after redirect JavaScript
    }
}
?>

  
								<!-- /Form -->
								
								
							</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
		<!-- /Main Wrapper -->
		
		<!-- jQuery -->
        <script src="assets/js/jquery-3.2.1.min.js"></script>
		
		<!-- Bootstrap Core JS -->
        <script src="assets/js/popper.min.js"></script>
        <script src="assets/js/bootstrap.min.js"></script>
		
		<!-- Custom JS -->
		<script src="assets/js/script.js"></script>
		
    </body>

<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:46 GMT -->
</html>