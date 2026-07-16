<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hot Chop| Selling History</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="icon" href="resource/bglogo.png" />
</head>

<body>
<?php  include "adminHeader.php";?>
    <div class="container-fluid bg-warning">
        <div class="row">

            
            <?php
            include "connection.php";
            if (isset($_SESSION["au"])) {
                $umail = $_SESSION["au"]["email"];

                $invoice_rs = Database::search("SELECT * FROM invoice");
                $invoice_num = $invoice_rs->num_rows;

                if ($invoice_num == 0) {
                    ?>

                    <div class="offset-lg-2 col-lg-8 col-11 mt-4">
                        <img src="resource/logo-modified.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <label class="form-label fs-1 fw-bolder offset-3">Selling History</label>
                    </div>

                    <div class="col-12 col-lg-12">
                        <hr />
                    </div>

                    <div class="col-12 bg-body text-center">
                        <i class="bi bi-bag-heart-fill" style="font-size: 200px;"></i>
                    </div>

                    <div class="col-12 bg-warning text-center">
                        <span class="fs-1 fw-bolder text-black-50 d-block">
                            No items have purchased yet...
                        </span>
                    </div>
                    <?php
                } else {
                    ?>
                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 border border-1 border-warning rounded mb-2" id="page">
                                <div class="row">
                                    <div class="offset-lg-2 col-lg-8 col-11 mt-4">
                                        <img src="resource/bglogo.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                        <label class="form-label fs-1 fw-bolder offset-4">Selling History</label>
                                    </div>
                                    <div class="col-12 col-lg-12">
                                        <hr />
                                    </div>
                                    <div class="col-12">
                                        <hr />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <table class="table ">
                                                <thead class="text-center">
                                                    <tr>
                                                        <th class="col-3">Order Details</th>
                                                        <th class="col-1">Quantity</th>
                                                        <th class="col-4">Purchased Date Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                    <?php
                                                    while ($invoice_data = $invoice_rs->fetch_assoc()) {
                                                        $oi = $invoice_data["order_id"];
                                                        $item_rs = Database::search("SELECT * FROM invoice_item WHERE invoice_order_id='".$oi."'");
                                                        $item_num = $item_rs->num_rows;
                                                        ?>

                                                        <div class="border py-2 col-12 bg-dark">
                                                            <div class="row">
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

                                                        <?php
                                                        for ($i = 0; $i < $item_num; $i++) {
                                                            $item_data = $item_rs->fetch_assoc();
                                                            $pid = $item_data["product_id"];
                                                            $product_rs = Database::search("SELECT * FROM product WHERE id='" . $pid . "'");
                                                            $product_data = $product_rs->fetch_assoc();
                                                            ?>
                                                            <tr class="py-2 border-bottom border-dark">
                                                                <td class="col-3 py-2"><?php echo $product_data["title"]; ?></td>
                                                                <td class="col-1"><?php echo $item_data["qty"]; ?></td>
                                                                <td class="col-4"><?php echo $invoice_data["date_selled"]; ?></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                        ?>
                                                        
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="row">
                                <div class="col-12 col-lg-2 offset-5 mb-3 d-grid">
                                    <button class="btn btn-dark  fw-bolder" onclick="printReport();">Generate Report</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php
                }
            }
            ?>

            <?php include "footer.php"; ?>

        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>
