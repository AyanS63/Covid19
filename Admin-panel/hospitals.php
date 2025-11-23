<?php
require "essentials/config.php";
session_start();
if(isset($_SESSION['aname']))
{
	?>
<!DOCTYPE html>
<html lang="en">
    
<!-- Mirrored from dreamguys.co.in/demo/doccure/admin/doctor-list.php by HTTrack Website Copier/3.x [XR&CO'2014], Sat, 30 Nov 2019 04:12:51 GMT -->
<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
        <title>Covid - Hospital & Doctor List Page</title>
		
		<!-- Favicon -->
        <link rel="shortcut icon" type="image/x-icon" href="assets/img/images.png">
		
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="assets/css/bootstrap.min.css">
		
		<!-- Fontawesome CSS -->
        <link rel="stylesheet" href="assets/css/font-awesome.min.css">
		
		<!-- Feathericon CSS -->
        <link rel="stylesheet" href="assets/css/feathericon.min.css">
		
		<!-- Datatables CSS -->
		<link rel="stylesheet" href="assets/plugins/datatables/datatables.min.css">
		
		<!-- Main CSS -->
        <link rel="stylesheet" href="assets/css/style.css">
		
		<!--[if lt IE 9]>
			<script src="assets/js/html5shiv.min.js"></script>
			<script src="assets/js/respond.min.js"></script>
		<![endif]-->
    </head>
    <body>
	
		<!-- Main Wrapper -->
        <div class="main-wrapper">
		
			<!-- Header -->
            <div class="header">
			
				<!-- Logo -->
                <div class="header-left">
                    <a href="index.php" class="logo">
						<img src="assets/img/images.png" alt="Logo">
					</a>
					<a href="index.php" class="logo logo-small">
						<img src="assets/img/logo-small.png" alt="Logo" width="30" height="30">
					</a>
                </div>
				<!-- /Logo -->
				
				<a href="javascript:void(0);" id="toggle_btn">
					<i class="fe fe-text-align-left"></i>
				</a>
				
            </div>
			<!-- /Header -->
			
			<!-- Sidebar -->
            <div class="sidebar" id="sidebar">
                <div class="sidebar-inner slimscroll">
					<div id="sidebar-menu" class="sidebar-menu">
						<ul>
							<li class="menu-title"> 
								<span>Main</span>
							</li>
							<li class="active"> 
								<a href="index.php"><i class="fe fe-home"></i> <span>Dashboard</span></a>
							</li>
							<li> 
								<a href="appointment.php"><i class="fe fe-layout"></i> <span>Appointments</span></a>
							</li>
							<li> 
								<a href="hospitals.php"><i class="fe fe-user-plus"></i> <span>Hospitals</span></a>
							</li>
							<li> 
								<a href="patient.php"><i class="fe fe-user"></i> <span>Patients</span></a>
							</li>
						
							<li> 
								<a href="vaccine.php"><i class="fe fe-user"></i> <span>Vaccines</span></a>
							</li>
							<li> 
								<a href="test.php"><i class="fe fe-user"></i> <span>Test</span></a>
							</li>
							<li> 
								<a href="login.php"><i class="fe fe-vector"></i> <span>Login</span></a>
							</li>	
							<li> 
								<a href="logout.php"><i class="fe fe-vector"></i> <span>Logout</span></a>
							</li>							
								</ul>
							</li>
						</ul>
					</div>
                </div>
            </div>
			<!-- /Sidebar -->
			<!-- Page Wrapper -->
            <div class="page-wrapper">
                <div class="content container-fluid">
				
					<!-- Page Header -->
					<div class="page-header">
						<div class="row">
							<div class="col-sm-12">
								<h3 class="page-title">List of Hospitals</h3>
								<ul class="breadcrumb">
									<li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
									<li class="breadcrumb-item"><a href="javascript:(0);">Users</a></li>
									<li class="breadcrumb-item active">Doctor</li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /Page Header -->



					<section>
						<div class="container">
						<div class="row">
						<div class="col-md-12">
						<?php

$query = "SELECT * FROM hospital";
$result = mysqli_query($connection, $query) or die("Failed to execute query: " . mysqli_error($connection));

if (mysqli_num_rows($result) > 0) {
    // Admin approval code
    if (isset($_POST['approve'])) {
        $hospitalId = $_POST['hospital-id'];

		$updateLoginStatus1 = "UPDATE hospital SET status='approved', admin_approval='approved' WHERE `hospital-id` = '$hospitalId'";
		$updateResult1 = mysqli_query($connection, $updateLoginStatus1);

        if ($updateResult1) {
            echo "<script>alert('Hospital approved successfully.');</script>";
        } else {
            echo "<script>alert('Failed to approve hospital.');</script>";
        }
    }

    if (isset($_POST['reject'])) {
        $hospitalId = $_POST['hospital-id'];

		$updateLoginStatus2 = "UPDATE hospital SET status='rejected', admin_approval='rejected' WHERE `hospital-id` = '$hospitalId'";
		$updateResult2 = mysqli_query($connection, $updateLoginStatus2);

        if ($updateResult2) {
            echo "<script>alert('Hospital rejected successfully.');</script>";
        } else {
            echo "<script>alert('Failed to reject hospital.');</script>";
        }
    }
}
// Fetch hospitals for display
$query = "SELECT * FROM hospital";
$result = mysqli_query($connection, $query) or die("Failed to execute query: " . mysqli_error($connection));

if (mysqli_num_rows($result) > 0) {
    ?>
		<div class="card card-table">
								<div class="card-header">
									<h4 class="card-title">Hospital list - Approval</h4>
								</div>
								<div class="card-body">
									<div class="table-responsive">
        <table class="table table-hover table-center mb-0">
            <tr>
                <th>Hospital ID</th>
                <th>Hospital Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row["hospital-id"] . "</td>";
                echo "<td>" . $row["hospital_name"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["status"] . "</td>";
				?>
				<td>
				<form method='post'>
				<input type='hidden' name='hospital-id' value="<?php echo $row['hospital-id']; ?>" >
				<button class="btn btn-primary"  type="submit" name="approve">Approve</button>
				<button class="btn btn-primary" type='submit' name='reject'>Reject</button>
				</form>
				</td>
				<?php
                echo "</tr>";
            }
            ?>

    </body>
    </html>

    <?php
	
} else {
    echo "No records found";
}
?>


											</tbody>
										</table>
									</div>
								</div>
							</div>
							<!-- /Recent Orders -->
							
						</div>
					</div>
						</div>
					</section>
					<?php 
}
else{
    header("location: login.php");
}
?>