<!DOCTYPE html>
<html>

<head>
 
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />

  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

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


if (isset($_SESSION["u"])) {

    $data = $_SESSION["u"];

?>
<div class="col-2">
    <a class="text-lg-start text-warning"><b>Welcome </b><?php echo $data["fname"]; ?></a>|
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

          <ul class="navbar-nav ">
            <li class="nav-item ">
              <a class="nav-link" href="index.php">Home </a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="product.php">Menu</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="about.php">About</a>
            </li>
          </ul>
          
          <div class="user_option offset-lg-3 text-end">
            <a href="userProfile.php" class="user_link">
              <i class="fa fa-user" style="font-size: 35px;" aria-hidden="true"></i>
            </a>
            <a href="cart.php" class="user_link">
              <i class="bi bi-cart-fill" style="font-size: 35px;" aria-hidden="true"></i>
            </a>
            <a href="purchasingHistory.php" class="user_link">
            <i class="bi bi-alarm-fill" style="font-size: 35px;" aria-hidden="true"></i>
            </a>
            
            
          </div>
        </div>
      </nav>
    </div>

  </div>

</body>

</html>