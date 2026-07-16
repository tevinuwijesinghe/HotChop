<?php

session_start();

require "connection.php";

?>

<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hot Chop | Menu</title>

    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="bootstrap.css">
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
    <!-- responsive style -->
    <link href="css/responsive.css" rel="stylesheet" />
    <link rel="icon" href="resource/bglogo.png" />

</head>

<body>

    <div class="container-fluid">
        
        <div class="row">
        <?php include "header.php" ?>
            

            <hr />

            <div class="col-12 justify-content-center">
                <div class="row mb-3">

                    <div class="offset-4 offset-lg-1 col-4 col-lg-1 logo " style=" margin-top: -12px; height: 100px;"></div>

                    <div class="col-12 col-lg-6">

                        <div class="input-group mb-3 mt-3">
                            <input type="text" class="form-control" id="kw" aria-label="Text input with dropdown button">

                            <select class="form-select" style="max-width: 250px;" id="c">
                                <option value="0"> All Categories </option>

                                <?php
                                $category_rs = Database::search("SELECT * FROM `category`");
                                $category_num = $category_rs->num_rows;
                                echo $category_num;


                                for ($x = 0; $x < $category_num; $x++) {

                                    $category_data = $category_rs->fetch_assoc();

                                ?>
                                    <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["name"]; ?></option>

                                <?php
                                }
                                ?>

                            </select>
                        </div>

                    </div>

                    <div class="col-12 col-lg-2 d-grid">
                        <button class="col-6 btn btn-warning border-2 border-dark fw-bold mt-3 mb-3" onclick="basicSearch(0);">Search</button>
                    </div>

                

                    <hr />
                    <div class="col-12" id="basicSearchResult">
                        <div class="row">


                            <!--categoris-->


                            <!--categories-->
                            <!--products-->

                            <section class="food_section layout_padding-bottom">
                                <div class="container">
                                    <div class="col-12">
                                        <div class="row justify-content-center gap-2">


                                            <div class="food_items row">
                                                <?php
                                                $product_rs = Database::search("SELECT * FROM `product`");
                                                $product_num = $product_rs->num_rows;



                                                for ($x = 0; $x < $product_num; $x++) {

                                                    $pdata = $product_rs->fetch_assoc();

                                                ?>

                                                    <div class="col-sm-6 col-lg-4 food_item <?php echo $pdata["category_id"]; ?> ">
                                                        <div class="box">
                                                            <div>
                                                                <div class="img-box">
                                                                    <img src="<?php echo $pdata["image_path"]; ?>" alt="">
                                                                </div>
                                                                <div class="detail-box">
                                                                    <h5 class="text-warning">
                                                                        <?php echo $pdata["title"]; ?>
                                                                    </h5>
                                                                    <p>
                                                                        <?php echo $pdata["description"]; ?>
                                                                    </p>
                                                                    <div class="options">
                                                                        <h6 class="fw-bold">Rs.
                                                                            <?php echo $pdata["price"]; ?>.00
                                                                        </h6>

                                                                        <a href="<?php echo "singleProductView.php?id=" . ($pdata["id"]); ?>" class="text-dark text-decoration-none fw-bolder" aria-hidden="true">View</a>
                                                                        <a href="" onclick="addItemToCart();" class="text-dark bi bi-cart-fill text-decoration-none" aria-hidden="true"></a>

                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php
                                                }
                                                ?>
                                            </div>



                                        </div>

                                    </div>

                                    <!--products-->


                                </div>

                        </div>
                    </div>



                </div>
                <?php include "footer.php" ?>



            </div>

        </div>



        <!-- jQery -->
        <script src="js/jquery-3.4.1.min.js"></script>
        <!-- popper js -->
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
        </script>
        <!-- bootstrap js -->
        <script src="js/bootstrap.js"></script>
        <!-- owl slider -->

        <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
        </script>
        <!-- isotope js -->
        <script src="https://unpkg.com/isotope-layout@3.0.4/dist/isotope.pkgd.min.js"></script>
        <!-- nice select -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script>
        <!-- custom js -->
        <script src="js/custom.js"></script>
        <script src="script.js"></script>

</body>


</html>