<!DOCTYPE html>

<html>
    <head>
        <title>Cart | Hot Chop</title>
        <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">
    
    </head>
    <body>
    <?php
    session_start();
    
    require "connection.php";

    if (isset($_SESSION["u"])) {

        $email = $_SESSION["u"]["email"];

        $total = 0;
    }
    ?>
      <div class="row bg-warning">
      <?php include "header.php";?>
        <section class="h-100">
        <h1 class="offset-5 fw-bolder text-dark ">My Cart</h1>
    <div class="row d-flex justify-content-center my-0">
      
      <div class="col-md-7 ">
        
        <div class="card mb-4">
          <div class="card-header py-3">
            <h5 class="mb-0">Cart - 2 items</h5>
          </div>
          <div class="card-body">
          <?php


$cart_rs = Database::search("SELECT `cart`.`id`,`name`,`title`,`price`,`image_path`,`cart`.`qty` FROM `cart` 
                            INNER JOIN `product` ON `product`.`id`=`cart`.`product_id`
                            INNER JOIN `category` ON `category`.`id`=`product`.`category_id`");
$cart_num = $cart_rs->num_rows;

for ($x = 0; $x < $cart_num; $x++) {
    $cart_data = $cart_rs->fetch_assoc();

?>
            <!-- Single item -->
            <div class="row mt-3 bg-warning">
                                    <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                                        <!-- Image -->
                                        <div class="bg-image hover-overlay hover-zoom ripple rounded" data-mdb-ripple-color="light">
                                            <img src="<?php echo $cart_data["image_path"]; ?>" class="w-100" alt="Blue Jeans Jacket" />
                                            <a href="#!">
                                                <div class="mask" style="background-color: rgba(251, 251, 251, 0.2)"></div>
                                            </a>
                                        </div>
                                        <!-- Image -->
                                    </div>

                                    <?php
                                    $total = $total + (int) $cart_data["qty"] *  (int)$cart_data["price"];
                                    ?>


                                    <div class="col-lg-5 col-md-6 mb-4 mb-lg-0">
                                        <!-- Data -->
                                        <p><strong><?php echo $cart_data["title"]; ?></strong></p>
                                        
                                        <p>Category: <?php echo $cart_data["name"]; ?></p>
                                        <p class="fw-semibold fs-5">Price: <?php echo $cart_data["price"]; ?>.00</p>
                                        <!-- Data -->
                                    </div>

                                    <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                                        <!-- Quantity -->
                                        <div class="d-flex mb-4" style="max-width: 300px">
                                            <div data-mdb-input-init class="form-outline">
                                                <label class="form-label" for="form1">Quantity</label>
                                                <input onchange="changeQty(<?php echo $cart_data['id']; ?>);" id="qty_num" min="0" name="quantity" value="<?php echo $cart_data['qty']; ?>" type="number" class="form-control" />
                                            </div>
                                            
                                        </div>
                                        <!-- Quantity -->
                                        <button class="btn btn-danger fw-bold" onclick="deleteFromCart(<?php echo $cart_data['id']; ?>);">Delete</button>

                                    </div>
                                </div>
                                <!-- Single item -->

                            <?php

                            }
                            ?>
  <hr class="my-4" />

                        </div>
                    </div>

                    <div class="card mb-4 mb-lg-0">
                        <div class="card-body">
                            <p><strong>We accept</strong></p>
                            <img class="me-2" width="45px" src="images/payment_method/visa_img.png" alt="Visa" />
                            <img class="me-2" width="45px" src="images/payment_method/mastercard_img.png" alt="Mastercard" />
                            <img class="me-2" width="45px" src="images/payment_method/american_express_img.png" alt="American Express" />
                            <img class="me-2" width="45px" src="images/payment_method/paypal_img.png" alt="PayPal acceptance mark" />
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card mb-4">
                        <div class="card-header py-3">
                            <h5 class="mb-0">Summary</h5>
                        </div>
                        <div class="card-body">
                            <div class="col-6 mb-3">
                                <span class="fs-6 fw-bold">items (<?php echo $cart_num; ?>)</span>
                            </div>

                            <div class="col-12 mt-3">
                                <hr />
                            </div>
                            <div class="row">


                                <div class="col-4 mt-2">
                                    <span class="fs-4 fw-bold">Total</span>
                                </div>

                                <div class="col-8 mt-2 text-end">
                                    <span class="fs-4 fw-bold">Rs. <?php echo  $total; ?> .00</span>
                                </div>
                            </div>

                            <button type="button" data-mdb-button-init data-mdb-ripple-init class="btn col-12 btn-warning mt-4 btn-lg btn-block fw-semibold">
                                Go to checkout
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        

        <?php
        include "footer.php";
        ?>
        <script src="bootstrap.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>