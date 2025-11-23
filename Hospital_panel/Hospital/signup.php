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


    <!-- MAIN -->

    <div class="site-section">
      <div class="container ">
        <span class="text-center display-1 text-primary"><h1>Signup Form</h1></span>
        <div class="row">
          <div class="col-lg-3"></div>
          <div class="col-lg-6 ">
            <form  action="process.php"  method="post" >
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Hospital Name</label>
                    <input name="hospital_name" type="text" class="form-control">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="email" class="form-control">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control">
                  </div>
                </div>
              </div>

              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                  <select name="role" class="form-select" aria-label="Default select example">
                  <option selected>Select Hospital</option>
                  <option value="Civil Hospital">Civil Hospital</option>
                  <option value="Jinnah Hospital">Jinnah Hospital</option>
                  <option value="Central Hospital">Central Hospital</option>
                  <option value="Indus Hospital">Indus Hospital</option>
                  </select>
                </div>
              </div>
              </div>
              
               <div class="row">
              <div class="col-lg-6">
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control">
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="form-group">
                    <label>location</label>
                    <input type="text" name="location" class="form-control">
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-lg-12">
                  <div class="form-group">
                    <label>Phone</label>
                    <input type="number" name="phone" class="form-control">
                </div>
                </div>
              </div>
              <p>Already registered? <a href="login.php">login here</a></p>
              <div class="row">
                <div class="col-lg-6">
                  <button type="submit" name="hospital-register" class="btn btn-primary">Register</button>
                </div>
</div>

            </form>
          </div>
        </div>
      </div>
    </div>
    </div>

  </div> <!-- .site-wrap -->
</body>
