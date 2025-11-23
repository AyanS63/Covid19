

<?php

// Initialize variables
$username = $email = $password = $address = $location = $phone = "";

// Check if 'id' is set in the $_GET array
if (isset($_GET['patient-id'])) {
  $id = $_GET['patient-id'];

  require "essentials/config.php";

  $query = "SELECT * FROM `patient` WHERE `patient-id`=$id;";
  $result = mysqli_query($connection, $query);

  if ($result) {
    if (mysqli_num_rows($result) > 0) {
      while ($row = mysqli_fetch_assoc($result)) {
        $username = $row['username'];
        $email = $row['email'];
        $password = $row['password'];
        $address = $row['address'];
        $location = $row['location'];
        $phone = $row['phone'];

        // Your code to display or process the retrieved data goes here
      }
    } else {
      // Handle the case where no matching record is found for the given 'id'
      echo "No record found for the specified ID.";
    }

    // Free the result set
    mysqli_free_result($result);
  } else {
    // Handle the case where the query fails
    echo "Error executing query: " . mysqli_error($connection);
  }

  // Close the connection
  mysqli_close($connection);
} else {
  // Handle the case where 'id' is not set in the $_GET array
  echo "ID parameter is missing. Please provide a valid ID.";
  // Optionally, you can redirect the user to an error page:
  // header("Location: error.php");
  // exit();
}

// Rest of your HTML and form code...

?>


<!doctype html>
<html lang="en">

<head>
  <title>Covid</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="fonts/icomoon/style.css">

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/jquery-ui.css">
  <link rel="stylesheet" href="css/owl.carousel.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">
  <link rel="stylesheet" href="css/owl.theme.default.min.css">

  <link rel="stylesheet" href="css/jquery.fancybox.min.css">

  <link rel="stylesheet" href="css/bootstrap-datepicker.css">

  <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css">
  <link rel="stylesheet" href="fonts/flaticon-covid/font/flaticon.css">

  <link rel="stylesheet" href="css/aos.css">

  <link rel="stylesheet" href="css/style.css">

</head>

<body>


  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>


    <header class="site-navbar light js-sticky-header site-navbar-target" role="banner">

      <div class="container">
        <div class="row align-items-center">

          <div class="col-6 col-xl-2">
            <div class="mb-0 site-logo"><a href="index.php" class="mb-0">Covid-19<span class="text-primary">.</span> </a></div>
          </div>

          <div class="col-12 col-md-10 d-none d-xl-block">
            <nav class="site-navigation position-relative text-right" role="navigation">

              <ul class="site-menu main-menu js-clone-nav mr-auto d-none d-lg-block">
                <li class="active"><a href="index.php" class="nav-link">Home</a></li>
                <li><a href="about.php" class="nav-link">About</a></li>
                <li class="has-children">
                  <a href="#" class="nav-link">Hospitals</a>
                  <ul class="dropdown">
                    <li><a href="jinnah.php" class="nav-link">Jinnah Hospital</a></li>
                    <li><a href="central.php" class="nav-link"> Central Hospital</a></li>
                    <li><a href="indus.php" class="nav-link">Indus Hospital</a></li>
                    <li><a href="civil.php" class="nav-link">Civil Hospital</a></li>
                    <li class="has-children">
                  </ul>
                </li>
                <li><a href="vaccinate.php" class="nav-link">Vaccine & Test</a></li>
                <li><a href="login.php" class="nav-link">Login</a></li>
                <li><a href="profile.php" class="nav-link">Profile</a></li>
              </ul>
            </nav>
          </div>


          <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3" style="position: relative; top: 3px;"><a href="#" class="site-menu-toggle js-menu-toggle float-right"><span class="icon-menu h3 text-black"></span></a></div>

        </div>
      </div>

    </header>


    <!-- MAIN -->

    <div class="site-section">
      <div class="container">
        <span class="display-1 text-primary">
          <h1>Edit Profile</h1>
        </span>
        <div class="row">
          <div class="col-lg-6">
            <form action="process.php" method="post">
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                  <input type="hidden" name="patient_id"  value="<?php echo $id ?>">
                    <label>User name</label>
                    <input name="username" type="text" class="form-control" value="<?php echo $username ?>">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control" value="<?php echo $email ?>">
                  </div>
                </div>
              </div>
              <div class=" row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="<?php echo $password ?>">
                  </div>
                </div>
              </div>
              <div class="row">
              <div class="col-lg-6">
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" value="<?php echo $address ?>">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="location" class="form-control" value="<?php echo $location ?>">
                  </div>
                </div>
              </div>
                <div class=" row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Phone</label>
                    <input type="number" name="phone" class="form-control" value="<?php echo $phone ?>">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-6">
                  <button type="submit" name="edit_profile" class="btn btn-primary">Register</button>
                </div>
              </div>
            </form>
</div>
        <div class="col-lg-6">
          <img src="images/protect.png" alt="Image" class="img-fluid">
        </div>
          </div>
      </div>
    </div>
  </div>
  </div>
  </div>

  <div class="site-footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4">
          <h2 class="footer-heading mb-4">About</h2>
          <p>The hospital is known for its quality of treatment, expertise of doctors and technologically advanced services in health care.</p>
          <div class="my-5">
            <a href="#" class="pl-0 pr-3"><span class="icon-facebook"></span></a>
            <a href="#" class="pl-3 pr-3"><span class="icon-twitter"></span></a>
            <a href="#" class="pl-3 pr-3"><span class="icon-instagram"></span></a>
            <a href="#" class="pl-3 pr-3"><span class="icon-linkedin"></span></a>
          </div>
        </div>
        <div class="col-lg-8">
          <div class="row">
            <div class="col-lg-4">
              <h2 class="footer-heading mb-4">Quick Links</h2>
              <ul class="list-unstyled">
                <li><a href="#">Symptoms</a></li>
                <li><a href="#">Prevention</a></li>
                <li><a href="#">FAQs</a></li>
                <li><a href="#">About Coronavirus</a></li>
                <li><a href="#">Contact Us</a></li>
              </ul>
            </div>
            <div class="col-lg-4">
              <h2 class="footer-heading mb-4">Helpful Link</h2>
              <ul class="list-unstyled">
                <li><a href="#">Helathcare Professional</a></li>
                <li><a href="#">LGU Facilities</a></li>
                <li><a href="#">Protect Your Family</a></li>
                <li><a href="#">World Health</a></li>
              </ul>
            </div>
            <div class="col-lg-4">
              <h2 class="footer-heading mb-4">Resources</h2>
              <ul class="list-unstyled">
                <li><a href="#">WHO Website</a></li>
                <li><a href="#">CDC Website</a></li>
                <li><a href="#">Gov Website</a></li>
                <li><a href="#">DOH Website</a></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  </div>

  </div> <!-- .site-wrap -->

</body>