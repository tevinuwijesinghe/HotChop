<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="icon" href="images/logo.jpeg">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .bg-admin {
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .card2 {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .card2 h2 {
            font-size: 24px;
        }

        .card2 h3 {
            font-size: 20px;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .nav-link {
            font-size: 18px;
        }

        .sidebar {
            min-height: 100vh;
        }

        .active-link {
            background-color: cadetblue;
            border-radius: 10px;
        }

        .fs-4 {
            font-size: 1.5rem !important;
        }

        .fs-5 {
            font-size: 1.25rem !important;
        }

        .fw-bold {
            font-weight: 700 !important;
        }

        .bb {
            background-color: darkgrey;
        }
    </style>
</head>

<body>
    <?php include "adminHeader.php"; ?>

    <div class="container-fluid bb">
        <div class="row">
            <div class="col-lg-2 mx-lg-3 my-5 bg-warning rounded p-4">
                <div class="d-flex flex-column align-items-start">
                    <h1 class="mb-4" style="font-family: 'Franklin Gothic Medium', 'Arial Narrow', Arial, sans-serif;">Hot Chop</h1>
                    <a class="nav-link text-dark active-link mb-2" onclick="window.location='adminPanel.php'">
                        <i class="bi bi-bar-chart-line"></i> Dashboard
                    </a>
                    <a class="nav-link text-dark mb-2" onclick="window.location='product.php'">
                        <i class="bi bi-box"></i> All Products
                    </a>
                    <a class="nav-link text-dark mb-2" onclick="window.location='sellingHistory.php'">
                        <i class="bi bi-file-text"></i> Selling History
                    </a>
                    <a class="nav-link text-dark mb-2" onclick="window.location='adminAddProduct.php'">
                        <i class="bi bi-plus-lg"></i> Add Products
                    </a>
                    <a class="nav-link text-dark mb-2" onclick="window.location='manageUsers.php'">
                        <i class="bi bi-people-fill"></i> Manage Users
                    </a>
                </div>
            </div>

            <div class="col-lg-9 mx-lg-3 my-5 bg-admin rounded-4 bg-warning p-4">
                <div class="row g-4">
                    <div class="col-lg-3">
                        <div class="card2 bg-dark text-warning p-4">
                            <h2 class="mb-4">Total Products</h2>
                            <h3><?php
                                include "connection.php";
                                $products_rs = Database::search("SELECT * FROM `product`");
                                $products_num = $products_rs->num_rows;
                                echo $products_num;
                                ?></h3>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card2 bg-dark text-warning p-4">
                            <h2 class="mb-4">Total Customers</h2>
                            <h3><?php
                                $user_rs = Database::search("SELECT * FROM `user`");
                                $user_num = $user_rs->num_rows;
                                echo $user_num;
                                ?></h3>
                        </div>
                    </div>
                    <?php

                    $today = date("Y-m-d");
                    $thismonth = date("m");
                    $thisyear = date("Y");

                    $a = "0";
                    $b = "0";
                    $c = "0";
                    $e = "0";
                    $f = "0";

                    $invoice_rs = Database::search("SELECT * FROM `invoice`");
                    $invoice_num = $invoice_rs->num_rows;

                    for ($x = 0; $x < $invoice_num; $x++) {
                        $invoice_data = $invoice_rs->fetch_assoc();

                        $item_rs = Database::search("SELECT * FROM `invoice_item`");
                        $item_num = $item_rs->num_rows;

                        for ($x = 0; $x < $item_num; $x++) {
                            $item_data = $item_rs->fetch_assoc();

                            $f = $f + $item_data["qty"]; //total qty

                            $d = $invoice_data["date_selled"];
                            $splitDate = explode(" ", $d); //separate date from time
                            $pdate = $splitDate[0]; //sold date

                            if ($pdate == $today) {

                                $a = $a + $invoice_data["total"];
                                $c = $c + $item_data["qty"];
                            }

                            $splitMonth = explode("-", $pdate); //separate date as year, month & date
                            $pyear = $splitMonth[0]; //year
                            $pmonth = $splitMonth[1]; //month

                            if ($pyear == $thisyear) {

                                if ($pmonth == $thismonth) {

                                    $b = $b + $invoice_data["total"];
                                    $e = $e + $item_data["qty"];
                                }
                            }
                        }
                    }
                    ?>

                    <div class="col-lg-4">
                        <div class="card2 bg-dark text-warning p-4">
                            <h2 class="mb-4">Most Sold Item</h2>
                            <h3><?php
                                $freq_rs = Database::search("SELECT `product_id`,COUNT(`product_id`) AS `value_occurence` FROM `invoice_item` INNER JOIN `invoice` WHERE `date_selled` LIKE '%" . $thisyear . "%' GROUP BY `product_id` ORDER BY `value_occurence` DESC LIMIT 1");
                                $freq_num = $freq_rs->num_rows;
                                if ($freq_num > 0) {
                                    $freq_data = $freq_rs->fetch_assoc();
                                    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $freq_data["product_id"] . "'");
                                    $product_data = $product_rs->fetch_assoc();
                                    echo $product_data["title"];
                                } else {
                                    echo "Name";
                                }
                                ?></h3>
                        </div>
                    </div>
                </div>

                <div class="row g-4 mt-4">
                    <div class="col-lg-3">
                        <div class="card2 bg-dark text-warning p-4">
                            <h2 class="mb-4">Daily Income</h2>
                            <h3>Rs.<?php echo $a ?>.00</h3>
                        </div>
                    </div>

                    <div class="col-lg-3">
                        <div class="card2 bg-dark text-warning p-4">
                            <h2 class="mb-4">Monthly Income</h2>
                            <h3>Rs.<?php echo $b ?>.00</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <?php include "footer.php"; ?>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.min.js"></script>
</body>

</html>
