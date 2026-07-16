<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hot Chop | Purchasing History</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/bglogo.png" />

    <style>
        body {
            background-color: #f8f9fa;
        }

        .container {
            margin-top: 50px;
        }

        h1 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 50px;
        }

        table {
            width: 100%;
            margin-bottom: 50px;
        }

        th,
        td {
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #343a40;
            color: #fff;
            font-size: 1.2rem;
            text-transform: uppercase;
        }

        tr {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e9ecef;
        }

        @media (max-width: 767px) {

            th,
            td {
                font-size: 0.9rem;
                padding: 5px;
            }

            th {
                font-size: 1rem;
            }
        }
    </style>

</head>

<body>

    <div class="container-fluid bg-warning">
   
        <div class="row">

        <?php 
            session_start();
            include "header.php"; 
            ?>

            <?php
            include "connection.php";
            if (isset($_SESSION["u"])) {
                $umail = $_SESSION["u"]["email"];

                $invoice_rs = Database::search("SELECT * FROM `invoice` WHERE `user_email`='" . $umail . "'");
                $invoice_num = $invoice_rs->num_rows;

                if ($invoice_num == 0) {
                ?>

                    <div class=" offset-lg-2 col-lg-8 col-11 mt-4">
                        <h1 class="form-label fw-bolder offset-5">Purchasing History</h1>
                    </div>

                    <div class="col-12 col-lg-12">
                        <hr />
                    </div>

                    <div class="col-8 offset-2 bg-body text-center border-2 rounded-5">
                    <i class="bi bi-bag-check-fill" style="font-size: 200px;"></i>
                        
                    </div>

                    <div class="col-12 bg-warning text-center">
                        <span class="fs-1 fw-bolder text-black d-block">
                            You have not purchased any product yet....
                        </span>
                    </div>

                    <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3 mt-5">
                        <a href="index.php" class="btn btn-outline-warning fs-3 fw-bold">Start Shopping</a>
                    </div>
                <?php
                } else {
                ?>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 border border-1 border-warning rounded mb-2">
                                <div class="row">

                                


                                    <div class="col-12 col-lg-12">
                                        <hr />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <div class="offset-lg-2 col-12 col-lg-6 mb-3">
                                                <input type="text" class="form-control" placeholder="Search Perchased Items..." />
                                            </div>
                                            <div class="col-12 col-lg-2 mb-3 d-grid">
                                                <button class="btn btn-dark fw-bold">Search</button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <hr />
                                    </div>
                                <div id="page">

                                    <div class=" offset-lg-2 col-lg-8 col-11 mt-4">
                                        <img src="resource/logo-modified.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <label class="form-label fs-1 fw-bolder offset-4 ">Purchasing History</label>
                                    </div>

                                    <div class="col-12 col-lg-12">
                                        <hr />
                                    </div>
                                    <div class="col-lg-3 ">
                                    <h3 class="mb-0">Purchasing History : </h3>
                                    <?php
                                    $address_rs = Database::search("SELECT * FROM user_has_address WHERE user_email='" . $umail . "'");
                                    $address_data = $address_rs->fetch_assoc();
                                    ?>
                                    <b>
                                        <h4 class="mb-0"><?php echo $_SESSION["u"]["fname"] . " " . $_SESSION["u"]["lname"]; ?></h4>
                                    </b>
                                    <p class="mb-0"><?php echo $_SESSION["u"]["mobile"]; ?></p>
                                    <p class="mb-0"><?php echo $_SESSION["u"]["email"]; ?></p>
                                    <p class="mb-0"><?php echo $address_data["line1"] . ", " . $address_data["line2"]; ?></p>
                                </div>
                                <?php
                                                    for ($x = 0; $x < $invoice_num; $x++) {
                                                        $invoice_data = $invoice_rs->fetch_assoc();
                                                        
                                                        
                                                    ?>
                                
                                    <div class="col-12">
                                        <div class="row">
                                            <table>
                                                <thead class="text-center">
                                                    <tr class="col-12">
                                                        
                                                        <th class="col-3">Order Details</th>
                                                        <th class="col-1">Quantity</th>
                                                        <th class="col-1">Price</th>
                                                    </tr>
                                                </thead>
                                                <div class="col-12">
                                        <hr />
                                    </div>
                                   
                                                <tbody class="text-center">
                                                    
                                                    
                                                        <?php
            
                                                            $iid = $invoice_data["order_id"];
                                                            $item_rs = Database::search("SELECT * FROM `invoice_item` WHERE `invoice_order_id`='" . $iid . "'");
                                                            $item_num = $item_rs->num_rows;
                                                            ?>
                                                            <?php
                                                                for ($x = 0; $x < $item_num; $x++) {
                                                                $item_data = $item_rs->fetch_assoc();
    
                                                        ?>
                                                    
                                                        <tr>
                                                            

                                                            <?php
                                                            $pid = $item_data["product_id"];
                                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $pid . "' ");
                                                            $product_data = $product_rs->fetch_assoc();
                                                            ?>

                                                            <td class="col-3"><?php echo($product_data["title"]); ?></td>
                                                            <td class="col-1"><?php echo ($item_data["qty"]); ?></td>
                                                            <td class="col-1"><?php echo ($product_data["price"]); ?></td>

                                                            
                                                        </tr>
                                                    <?php
                                                    }
                                                    ?>

                                                </tbody>

                                            </table>
                                            <div class="border py-2 col-12 bg-dark">
                                                            <div class="row ">
                                                                <div class="text-start col-3">
                                                                    <span class="text-warning"><span class="fw-bolder text-white">Order ID :</span> <span><?php echo $invoice_data["order_id"]; ?></span></span>
                                                                </div>
                                                                <div class="text-end col-3">
                                                                    <span class="text-warning text-end"><span class="fw-bolder text-white">Date :</span> <span><?php echo $invoice_data["date_selled"]; ?></span></span>
                                                                </div>
                                                                <div class="text-end col-6">
                                                                    <span class="text-warning text-end"><span class="fw-bolder text-white">Grand Total :</span> <span>Rs.<?php echo $invoice_data["total"]; ?>.00</span></span>
                                                                </div>
                                                                
                                                            </div>
                                                        </div>
                                            <div class="col-12">
                                        <hr />
                                    </div>
                                        </div>
                                    </div>
                                    <div class=" offset-lg-2 col-lg-8 col-11 mt-4">
                                        <img src="resource/logo-modified.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <label class="form-label fs-1 fw-bolder offset-5 opacity-50 ">Thankyou..!</label>
                                    </div>
                                    
                                </div>
                                <div class="col-12">
                                        <div class="row">
                                            <div class="col-12 col-lg-2 offset-5 mb-3 d-grid">
                                                <button class="btn btn-primary" onclick="printReport();">Generate Report</button>
                                            </div>
                                        </div>
                                    </div>
                         </div>
                            </div>
                        </div>
                    </div>

            <?php
                }
            
            ?>
<?php
                }
            
            ?>
<?php
                }
            
            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>