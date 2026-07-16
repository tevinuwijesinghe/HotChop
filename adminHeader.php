<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">

  <title> HotChop </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <!-- nice select  -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <link href="style.css" rel="stylesheet" />
  <link href="bootstrap.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />


</head>

<body>

  <div class="container-fluid justify-content-center bg-dark">
    <div class="row mt-1">

      <nav class="navbar navbar-expand-lg custom_nav-container">
        <div class="col-lg-2 col-2 logo"></div>
        <a class="navbar-brand text-dark text-bg-warning rounded-2" href="">
          <span>
            HotChop
          </span>
        </a>
        <a >
        <?php

    session_start();
if (isset($_SESSION["au"])) {

    $data = $_SESSION["au"];

?>
<div class="col-2">
    <a class="text-lg-start text-warning"><b>Welcome </b><?php echo $data["name"]; ?></a>|
    <a class="text-lg-start fw-bold text-white" onclick="signout();">Sign Out</a>
    </div>
<?php

} else {

?>

    <a href="signinOrRegister.php" class="text-decoration-none fw-bold">Sign In or Register</a> 

<?php

}

?>


        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""> </span>
        </button>

        <div class="collapse navbar-collapse text-lg-start" id="navbarSupportedContent">

          <h1 class="text-white">WELCOME TO ADMIN PANEL</h1>
            
          </div>
        </div>
      </nav>
    </div>

  </div>

</body>

</html>