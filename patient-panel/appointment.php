<?php
require "essentials/config.php";
session_start();
if(isset($_SESSION['username']))
{
  $patient_id = $_SESSION['patient-id'] ;
?>
<!doctype html>
<html lang="en">
<head>
  <title>Covid</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">    

  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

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

  <!-- <style>
    .form{
        border:1px solid #808080 ;
        border-radius: 12px;
        box-shadow: 2px #808080 ;

        
    }
  </style> -->

</head>
<body >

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
                <li><a href="profile.php" class="nav-link">Profile</a></li>
                <li><a href="logout.php" class="nav-link">Logout</a></li>
              </ul>
            </nav>
          </div>


          <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3" style="position: relative; top: 3px;"><a href="#" class="site-menu-toggle js-menu-toggle float-right"><span class="icon-menu h3 text-black"></span></a></div>

        </div>
      </div>

    </header>




    <!-- MAIN -->

    <section>
    <div class=" my-5 container ">
        <div class="row">
          <div class="col-md-6">
          <form action="" class="form p-5 form-group" method="post">
                    <label class="form-label">Name</label>
                    <input type="text" id="" name="appname"  class="form-control" required>
                  

                    <select name="apphospital" class="form-select form-select-lg my-3" required aria-label="Large select example">
                     <option selected>Choose Hospital</option>
                     <option value="Jinnah Hospital">Jinnah Hospital</option>
                     <option value="Indus Hospital">Indus Hospital</option>
                     <option value="Central Hospital">Central Hospital</option>
                     <option value="Civil Hospital">Civil Hospital</option>
                    </select>

                    <label class="form-label">Issue</label>
                    <textarea name="appissue" class="form-control" required cols="20" rows="6"></textarea>

                    <button type="submit" name="book" class="btn my-4 btn-primary"> Book</button>
               
            </form>
          </div>

          <div class="col-md-6 mt-5">
           <?php
               $query="SELECT * FROM `appointment` WHERE patient_id = $patient_id ;";
               $result=mysqli_query($connection,$query) or   die("failed to execute");          
               if(mysqli_num_rows($result) > 0){
                   ?>           
           <body>   
                   <table  cellpadding=7px>
                       <thead>
                           <tr>
                               <th>Patient Name</th>
                               <th>Selected Hospital</th>
                               <th>Issue</th>
                               <th>Status</th>  
                           </tr>
                       </thead>        
                   <?php
           while($row=mysqli_fetch_assoc($result)){
           echo "<tr>";
           echo "<td>".$row["name"]."</td>";
           echo "<td>".$row["hospital"]."</td>";
           echo "<td>".$row["issue"]." </td>";
           echo "<td>".$row["status"]." </td>";
           echo "<td>
           </td>";
           echo "</tr>";
           }
           echo "</table>";
               }else{
                   echo "record not found";
               }
               ?>

          </div>
        </div>
    </div>
</section>

<?php
// book appoointment 
if(isset($_POST["book"])){

    $appname=$_POST['appname'];
    $apphospital=$_POST['apphospital'];
    $appissue=$_POST['appissue'];
  

    $query= "INSERT INTO `appointment`(`name`,`patient_id`, `hospital`, `issue`) VALUES  ('$appname', '$patient_id','$apphospital','$appissue')";

$result=mysqli_query($connection,$query);
if(!$result){
echo " <script>alert('Failed to insert record.')</script>";

} 
else{
echo " <script>alert('Record Inserted Succesfully.')</script>";
// echo "<script>window.location.href='apointment.php';</script>";
} 
}
?>



    <div class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-4">
            <h2 class="footer-heading mb-4">About</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Modi cumque tenetur inventore veniam, hic vel ipsa necessitatibus ducimus architecto fugiat!</p>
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
</html>
<?php 
}
else{
    header("location: login.php");
}

?>