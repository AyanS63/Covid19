<?php
session_start();
if(isset($_SESSION['username']))
{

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

</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">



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

    <div class="hero-v1">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mr-auto text-center text-lg-left">
            <span class="d-block subheading">Civil</span>
            <h1 class="heading mb-3">Civil Hospital</h1>
            <p class="mb-5">Welcome to our COVID-19 Information Hub. We understand the importance of staying informed during these challenging times. Our commitment is to provide you with accurate and up-to-date information about COVID-19.</p>



          </div>
          <div class="col-lg-6">
            <figure class="illustration">
              <img src="images/illustration.png" alt="Image" class="img-fluid">
            </figure>
          </div>
          
        </div>
      </div>
    </div>
    <!-- MAIN -->

    <div class="site-section">
      <div class="container">
        <div class="row mb-3">
          <div class="col-lg-7 text-center mx-auto">
            <h2 class="section-heading">Our Doctors</h2>
          </div>
        </div>

        <div class="row">
          <div class="col-lg-4">
            <div class="team">
              <img src="images/doc-4.jpg" alt="Image" class="img-fluid">
              <h3>Dr. Abeer Khan</h3>
              <p>Specialization: Infectious Diseases
               Education: Johns Hopkins University School of Medicine
               Current Position: Chief Infectious Disease Specialist at City General Hospital
               Achievements: Published research on respiratory viruses, active in community outreach.</p>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="team">
              <img src="images/doc-10.jpeg" alt="Image" class="img-fluid">
              <h3>Dr. Abdullah Rajput</h3>
              <p>Specialization: Pulmonology and Critical Care
               Education: Harvard Medical School, Fellowship at Cleveland Clinic
               Current Position: Director of the Intensive Care Unit at State Medical Center
              Achievements: Developed protocols for managing severe respiratory infections..</p>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="team">
              <img src="images/doc-14.jpeg" alt="Image" class="img-fluid">
              <h3>Dr. Filza </h3>
              <p>Specialization: Public Health and Epidemiology
               Education: Stanford University School of Medicine, PhD from London School of Hygiene
               Current Position: Lead Epidemiologist at the National Institute of Health
               Achievements: Groundbreaking research on disease transmission, contribution to public health policies during pandemics.</p>
            </div>
          </div>
        </div>
      </div>
      <p  class="text-center"><a href="appointment.php"><button type="button" class="btn btn-primary">Appointment</button></a></p>
    </div>


    <div class="site-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading">What you need to do</span>
            <h2 class="mb-4 section-heading">Get Vaccinated</h2>
            <p>
               "Guard your health, take a stand,
                Protect yourself."</p>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-6 ">
            <div class="row mt-5 pt-5">
              <div class="col-lg-6 do ">
                <h3>Vaccine</h3>
                <ul class="list-unstyled check">
                  <li>Pfizer-BioNTech (Comirnaty):</li>
                  <li>Moderna (Spikevax):</li>
                  <li>Johnson & Johnson's Janssen COVID-19 Vaccine:</li>
                  <li>AstraZeneca (Vaxzevria):</li>
                  <li>Sinopharm:Description:</li>
                  <li>Sinovac (CoronaVac):</li>
                  <p class=" text-center mb-4"><a href="vaccinate.php" class="btn text-center btn-success">Get Vaccinated</a></p>
                </ul>
              </div>
              <div class="col-lg-6 do ">
                <h3>Tests</h3>
                <ul class="list-unstyled check">
                  <li>PCR Test (Polymerase Chain Reaction):</li>
                  <li>Antigen Test:</li>
                  <li>Antibody Test (Serology Test):</li>
                  <li>Rapid Molecular Tests:</li>
                  <li>Saliva Tests:</li>
                  <li>CRISPR-based Tests:</li>
                  <p class=" text-center mb-4"><a href="vaccinate.php" class="btn text-center btn-success">Test Now</a></p>
                </ul>
              </div>
            </div>
          </div>
          <div class="col-lg-6">
            <img src="images/protect.png" alt="Image" class="img-fluid">
          </div>
        </div>
      </div>
    </div>
   
    <div class="site-footer">
      <div class="container">
        <div class="row">
          <div class="col-lg-4">
            <h2 class="footer-heading mb-4">About</h2>
            <p>COVID-19 most often causes respiratory symptoms that can feel much like a cold, the flu, or pneumonia. COVID-19 may attack more than your lungs and respiratory system.</p>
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
        <div class="row text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
              <p class="copyright"><small>
                <script>document.write(new Date().getFullYear());</script> This website is made up for a vaccination
              </small></p>

              </div>
            </div>

          </div>
        </div>
      </div>
    
  </div>

</body>
</html>
<?php 
}
else{
    header("location: login.php");
}

?>