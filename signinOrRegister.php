<!DOCTYPE html>
<html>

<head>
    <!-- Basic -->
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <!-- Site Metas -->
   
    <link rel="icon" href="images/logononebg.png">

    <title> Hot Chop </title>

    <!-- bootstrap core css -->
    <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

    <!--owl slider stylesheet -->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
    <!-- nice select  -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css" integrity="sha512-CruCP+TD3yXzlvvijET8wV5WxxEh5H8P4cmz0RFbKK6FlZ2sYl3AEsKlLPHbniXKSrDdFewhbmBK5skbdsASbQ==" crossorigin="anonymous" />
    <!-- font awesome style -->

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" />
    <!-- responsive style -->
    <link href="css/responsive.css" rel="stylesheet" />
    <link href="style.css" rel="stylesheet" />

    <link href="bootstrap.css" rel="stylesheet" />

</head>

<body class="background1">

    <div class="container-fluid vh-100 d-flex justify-content-center">
        <div class="row align-content-center">

            <!-- header -->
            <div class="col-12">
                <div class="row">
                    <div class="col-12 logo"></div>
                    
                </div>
            </div>
            <!-- header -->

            <!-- content -->
            <div class="col-12 p-3">
                <div class="row ">
                
                    <div class="col-12 col-lg-6 " style="margin: auto;" id="signUpBox">
                        <div class="row g-2 " >
                            
                            <div class="col-12 d-none" id="msgdiv">
                                <div class="alert alert-danger" role="alert" id="alertdiv">
                                    <i class="bi bi-x-octagon-fill fs-7" id="msg">

                                    </i>
                                </div>
                            </div>
                            <div class="col-6 text-white">
                                <label class="form-label color:white">Last Name</label>
                                <input type="text" class="form-control" id="f" />
                            </div>
                            <div class="col-6 text-white">
                                <label class="form-label color:white">Last Name</label>
                                <input type="text" class="form-control" id="l" />
                            </div>
                            <div class="col-12 text-white">
                                <label class="form-label color:white">Email</label>
                                <input type="email" class="form-control" id="e" />
                            </div>
                            <div class="col-12 text-white">
                                <label class="form-label color:white">Password</label>
                                <input type="password" class="form-control" id="p" />
                            </div>
                            <div class="col-6 text-white">
                                <label class="form-label color:white">Mobile</label>
                                <input type="text" class="form-control" id="m" />
                            </div>
                            <div class="col-6 text-white">
                                <label class="form-label color:white">Title</label>
                                <select class="form-select" id="g">
                                <?php
                                    require "connection.php";
                                    $rs = Database::search("SELECT * FROM `gender`");
                                    $n = $rs->num_rows;
                                    for ($x = 0; $x < $n; $x++) {
                                        $d = $rs->fetch_assoc();
                                    ?>
                                        <option value="<?php echo $d["id"]; ?>"><?php echo $d["gender_name"]; ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <div class="col-12 col-lg-6 d-grid ">
                                <button  class="btn btn-warning" onclick="signUp();" >Register</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-dark" onclick="changeView();">Already have an account?Sign In</button>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 d-none" id="signInBox" style="margin: auto;">
                        <div class="row g-2">
                            <div class="col-12">
                                <p class="title2 text-white">Sign In</p>
                                <span class="text-danger" id="msg2"></span>
                            </div>

                           

                            <div class="col-12 text-white" >
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" id="email2"  />
                            </div>
                            <div class="col-12 text-white">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" id="password2"  />
                            </div>
                            <div class="col-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberme">
                                    <label class="form-check-label text-white">Remember Me</label>
                                </div>
                            </div>
                            <div class="col-6 text-end">
                                <a href="#" class="link-primary" onclick="forgotPassword();">Forgot Password?</a>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-warning" onclick="signIn();">Sign In</button>
                            </div>
                            <div class="col-12 col-lg-6 d-grid">
                                <button class="btn btn-danger" onclick="changeView();">New to HotChop ? Join Now</button>
                            </div>
                            <div class="col-12  d-grid">
                                <button class="btn btn-success" onclick="window.location.href='adminSignin.php';">Admin Log In</button>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <!-- content -->

            <!-- modal -->

            <div class="modal" tabindex="-1" id="forgotPasswordModal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title">Reset Password</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body bg-dark">
                            <div class="row g-3">

                                <div class="col-6">
                                    <label class="form-label text-white">New Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="npi"/>
                                        <button class="btn btn-outline-secondary" type="button" id="npb" 
                                        onclick="showPassword1();"><i id="e1" class="bi bi-eye-slash-fill"></i></button>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <label class="form-label text-white">Re-type Password</label>
                                    <div class="input-group mb-3">
                                        <input type="password" class="form-control" id="rnp"/>
                                        <button class="btn btn-outline-secondary" type="button" id="rnpb" 
                                        onclick="showPassword2();"><i id="e2" class="bi bi-eye-slash-fill"></i></button>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <label class="form-label text-white">Verification Code</label>
                                    <input type="text" class="form-control" id="vc"/>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer bg-warning">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" onclick="resetpw();">Reset Password</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- modal -->

            <!-- footer -->

            <div class="col-12 fixed-bottom d-none d-lg-block">
                <p class="text-center text-white">&copy; 2024 HotChop.lk || All Right Reserved</p>
            </div>

            <!-- footer -->

        </div>

    </div>

    <script src="script.js"></script>
    <script src="bootstrap.js"></script>
</body>

</html>