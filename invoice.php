<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Invoice | Hot Chop</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/logo.svg" />
</head>

<body class="mt-2" style="background-color: #f7f7ff;">
<div class="row bg-warning">
<?php include "header.php";?>
    <div class="container-fluid ">
   
        <div class="row">
            <?php

            require "connection.php";
            session_start();
            

            if (isset($_SESSION["u"])) {
                $umail = $_SESSION["u"]["email"];
                $oid = $_GET["id"];
            ?>

                <div class="col-12 bg-secondary">
                    <hr />
                </div>
                <div class="row">
                    <div class="col-4">
                        <button class="btn btn-dark me-2"><i class="bi bi-printer-fill" onclick="printReport();"></i> Print</button>
                        <button class="btn btn-danger me-2"><i class="bi bi-filetype-pdf"></i> Export as PDF</button>
                    </div>
                    <div class="col-6  offset-2">
                        <h1>Invoice</h1>
                    </div>
                </div>

                <div class="col-12 bg-secondary">
                    <hr />
                </div>

                <div class="col-12 bg-warning" id="page">
                    <div class="row">

                        <div class="col-6">
                            <div class="ms-5 invoiceHeaderImage"></div>
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 text-black fw-bolder text-decoration-none text-start">
                                    <h1>Hot Chop</h1>
                                </div>
                                <div class="col-12 fw-bold text-start">
                                    <span>Rajagiriya, Sri Lanka.</span><br />
                                    <span>+940927999</span><br />
                                    <span>hotchop@gmail.com</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <hr class="border border-3 border-dark" />
                        </div>

                        <div class="col-12 mb-4">
                            <div class="row">

                                <?php

                                $address_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $umail . "'");
                                $address_data = $address_rs->fetch_assoc();

                                ?>

                                <div class="col-6">
                                    <h5 class="fw-bold">INVOICE TO :</h5>
                                    <lable class="fs-5"><?php echo $_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]; ?></lable></br>
                                    <span><?php echo $address_data["line1"] . " " . $address_data["line2"]; ?></span><br />
                                    <span><?php echo $umail; ?></span>
                                </div>

                                <?php

                                $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `order_id`='" . $oid . "'");
                                $invoice_data = $invoice_rs->fetch_assoc();

                                $item_rs = Database::search("SELECT * FROM `invoice_item` WHERE `invoice_order_id`='" . $oid . "'");
                                $item_data = $item_rs->fetch_assoc();

                                ?>

                                <div class="col-6 text-end mt-4">
                                    <lable class="text-primary fw-bold fs-5">INVOICE <?php echo $invoice_data["order_id"]; ?></lable><br/>
                                    <span class="fw-bold">Date & Time of Invoice : </span>&nbsp;
                                    <span class="fw-bold"><?php echo $invoice_data["date_selled"]; ?></span>
                                </div>

                            </div>
                        </div>

                        <div class="col-12">
                            <table class="table">
                                <thead>
                                    <tr class="border border-2 border-dark">
                                        <th>#</th>
                                        <th class="text-center border-2 border-dark text-center">Product Order ID  </th>
                                        <th class="text-center border-2 border-dark text-center">Unit Price</th>
                                        <th class="text-center border-2 border-dark text-center">Quantity</th>
                                        <th class="text-center border-2 border-dark text-center">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="border-2 border-dark text-center" style="height: 72px;">
                                        <td class="bg-dark text-warning fs-4"><?php echo $invoice_data["order_id"]; ?></td>
                                        <td >
                                            
                                            <?php
                                            echo $item_data["product_id"];
                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $item_data["product_id"] . "'");
                                            $product_data = $product_rs->fetch_assoc();
                                            ?>
                                            <span class="fw-bold text-black p-2"><?php echo $product_data["title"]; ?></span>
                                        </td>
                                        <td class="fw-bold fs-6  pt-3 bg-secondary text-white">Rs. <?php echo $product_data["price"]; ?> .00</td>
                                        <td class="fw-bold fs-6  pt-3"><?php echo $item_data["qty"]; ?></td>
                                        <td class="fw-bold fs-6  pt-3 bg-secondary text-white">Rs. <?php echo $invoice_data["total"]; ?> .00</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <?php

                                

                                    $delivery =$product_data["delivery_fee"];
                                    

                                    $t = $invoice_data["total"];
                                    $g = $t - $delivery;

                                    ?>
                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold">SUBTOTAL</td>
                                        <td class="text-end">Rs. <?php echo $g; ?> .00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold border-primary">Delivery Fee</td>
                                        <td class="text-end border-primary">Rs. <?php echo $delivery; ?> .00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="border-0"></td>
                                        <td class="fs-5 text-end fw-bold border-primary text-primary">GRAND TOTAL</td>
                                        <td class="fs-5 text-end fw-bold border-primary text-primary">Rs. <?php echo $t; ?> .00</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        

                        <div class="col-12 mt-3 mb-3 border-0 border-start border-5 border-primary rounded" style="background-color: #e7f2ff;">
                            <div class="row">
                                <div class="col-8 offset-4 mt-2 mb-2">
                                    
                                    <br />
                                    <label class="form-label  fs-1">Enjoy your meal.....</label>
                                    <span class="fs-1 fw-bold text-success">Thank You !</span>
                                </div>
                            </div>
                        </div>

                       
                        <div class="col-12 text-center mb-3">
                            <label class="form-label fs-5 text-black-50 fw-bold">
                                Invoice was created on a computer and is valid without the Signature and Seal.
                            </label>
                        </div>

                    </div>
                </div>
                
            <?php
            }

            ?>

           
        </div>
    </div>
    </div>
    <?php include "footer.php"; ?>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>
