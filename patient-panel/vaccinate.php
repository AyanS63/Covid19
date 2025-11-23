<?php
session_start();
if(isset($_SESSION['username']))
{
  $patient_id =   $_SESSION['patient-id'] 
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
            <span class="d-block subheading">Covid-19</span>
            <h1 class="heading mb-3">Vaccination & Tests</h1>
            <p class="mb-5">Here are some details about vaccination & test of corona virus and also details about doses of vaccines like which dose is best as per your condition then you can choose any vaccine or test as per your requirements. If you have any type of confusion you can concern with our doctors who are specialist of it's virus.</p>
            <p class="mb-4"><a href="#" class="btn btn-primary">Learn more</a></p>



          </div>
          <div class="col-lg-6">
            <figure class="illustration-2">
              <img src="images/symptoms.png" alt="Image" class="img-fluid">
            </figure>
          </div>
          <div class="col-lg-6"></div>
        </div>
      </div>
    </div>


    <!-- MAIN -->


    <div class="site-section ">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">

            <div class="row">
              <div class="col-6 col-lg-6 mt-lg-5">
                <div class="media-v1 bg-1">
                  <div class="icon-wrap">
                    <span class="flaticon-stay-at-home"></span>
                  </div>
                  <div class="body">
                    <h3>Stay at home</h3>
                    <p> "Stay home, save lives, break the chain, 
                      In unity we stand, against COVID's reign."</p>
                  </div>
                </div>

                <div class="media-v1 bg-1">
                  <div class="icon-wrap">
                    <span class="flaticon-patient"></span>
                  </div>
                  <div class="body">
                    <h3>Wear facemask</h3>
                    <p>"Mask up for safety, be a health defender,
                    Cover up, stay strong, let's stop COVID together."</p>
                  </div>
                </div>
              </div>
              <div class="col-6 col-lg-6">
                <div class="media-v1 bg-1">
                  <div class="icon-wrap">
                    <span class="flaticon-social-distancing"></span>
                  </div>
                  <div class="body">
                    <h3>Keep social distancing</h3>
                    <p>
                    "Spread kindness, not the virus, stay six feet apart,
                     Social distancing is the shield, let compassion start."</p>
                  </div>
                </div>

                <div class="media-v1 bg-1">
                  <div class="icon-wrap">
                    <span class="flaticon-hand-washing"></span>
                  </div>
                  <div class="body">
                    <h3>Wash your hands</h3>
                    <p>
                    "Hand hygiene is the key, wash away the doubt,
                    Clean hands, strong defense, keep COVID out."</p>
                  </div>
                </div>
              </div>
              
            </div>
          </div>
          <div class="col-lg-5 ml-auto">
            <h2 class="section-heading mb-4">Methods Of Covid.19 Test</h2>
            <p>Testing methods can vary slightly depending on the specific test kit or procedure used, but these are the primary approaches used to detect COVID-19.</p>
            <p class="mb-4">There are a few different methods for COVID-19 testing:</p>

            <ul class="list-check list-unstyled mb-5">
              <li>Polymerase Chain Reaction (PCR) Test</li>
              <li>Antigen Test</li>
              <li>Antibody Test</li>
            </ul>
            <a href="test.php"><button type="button" class="btn btn-primary">Test Yourself</button></a>


  </div>
</div>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section">
      <div class="container">
        <div class="row mb-5">
          <div class="col-lg-7 mx-auto text-center">
            <span class="subheading">What you need to do</span>
            <h2 class="mb-4 section-heading">Vaccines</h2>
            <p>Here is complete infromation about vaccines doses..</p>
          </div>
        </div>
    
   <div class="container pb-5">
   <div class="row mb-3">
   <div class="col-sm-6 mb-3 mb-sm-0 mb-3">
    <div class="card">
      <div class="card-body feature-v1">
        <h5 class="card-title"><span class="flaticon-protection me-4"></span>Pfizer-BioNTech (Comirnaty)</h5>
        <p class="card-text">Doses: Initially a two-dose series, with the second dose administered a few weeks after the first.</p>
      </div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title"><span class="flaticon-protection me-4"></span>Moderna</h5>
        <p class="card-text">Doses: Initially a two-dose series, with the second dose administered a few weeks after the first.</p>
      </div>
    </div>
  </div>
</div>
<div class="row">
  <div class="col-sm-6 mb-3 mb-sm-0 mb-3">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title"><span class="flaticon-protection me-4"></span>Sinovac:</h5>
        <p class="card-text">Doses: Typically a two-dose series, with the second dose administered a few weeks after the first.</p>

    </div>
  </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title"><span class="flaticon-protection me-4"></span>AstraZeneca:</h5>
        <p class="card-text">The dosing schedule may vary by region, but it often involves two doses administered several weeks apart.</p>
      </div>
    </div>
  </div>
</div>
<div class="row  my-3">
  <div class="col-sm-3"></div>
<div class="col-sm-6 mb-3 mb-sm-0">
    <div class="card">
      <div class="card-body feature-v1">
        <h5 class="card-title"><span class="flaticon-protection me-4"></span>Johnson & Johnson's Janssen</h5>
        <p class="card-text">Doses: A single-dose vaccine.</p>

      </div>
    </div>
  </div>
</div>
        </div>
        <p  class="text-center"><a href="vaccine.php"><button type="button" class="btn btn-primary">Get Vaccinate</button></a></p>

    </div>
      </div></div>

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
</html>
<?php 
}
else{
    header("location: login.php");
}

?>