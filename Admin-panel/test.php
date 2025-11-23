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
								<h3 class="page-title">List of Test</h3>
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
						
							<!-- Recent Orders -->
							<div class="card card-table">
								<div class="card-header">
									<h4 class="card-title">Test List <button class="btn btn-primary float-right"><a href="generate_excel.php" download="vaccination_report.xlsx" class="btn-primary">Download Vaccination Report (Excel)</a></button></h4>
									
								</div>
								<?php
$query = "SELECT * FROM test ORDER BY id ASC";
$result = mysqli_query($connection, $query) or die("Failed to execute query: " . mysqli_error($connection));

if (mysqli_num_rows($result) > 0) {
    ?>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-center mb-0">
                <thead>
                    <tr>
                        <th>Patient Name</th>
                        <th>Gender</th>
                        <th>Selected Hospital</th>
                        <th>Test</th>
                        <th>Date</th>
                        <th>Request of Test</th>
                        <th>Action</th>
						<th>Result</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row["name"] . "</td>";
                        echo "<td>" . $row["gender"] . "</td>";
                        echo "<td>" . $row["hospital"] . " </td>";
                        echo "<td>" . $row["test"] . "</td>";
                        echo "<td>" . $row["date"] . "</td>";
                        echo "<td>" . $row["status"] . "</td>";
                    ?>
                        <td>
                            <form method="post" action="">
                                <button class="btn btn-primary" name="approveTest" value="<?php echo $row['id']; ?>">Approve</button>
                            </form>
                        </td>
                    <?php
					echo "<td>" . $row["result"] . "</td>";
                        echo "</tr>";
                    }

                    if (isset($_POST['approveTest'])) {
                        $id_to_approve_test = $_POST['approveTest'];
                        $updateTestStatus = "UPDATE test SET status='approved' WHERE `id` = '$id_to_approve_test'";
                        $updateResultTest = mysqli_query($connection, $updateTestStatus);

                        // Add error handling for update query
                        if (!$updateResultTest) {
                            die("Failed to update test status: " . mysqli_error($connection));
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
<?php
} else {
    echo "No records found";
}
?>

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