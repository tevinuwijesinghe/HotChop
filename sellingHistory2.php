<?php

include "connection.php";

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Selling History | Admins | Dison Technologies</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/hlogo.png" />
</head>
<?php include "adminHeader.php";

    ?>
<body class="bg-warning">
    

    <div class="container-fluid">
        <div class="row">

        <div class="col-12 btn-toolbar justify-content-end ">
                    <button class="btn btn-dark me-2"><i class="bi bi-printer-fill" onclick="printReport();"></i> Print</button>
                    <button class="btn btn-danger me-2"><i class="bi bi-filetype-pdf"></i> Export as PDF</button>
                </div>



            

            





            <div class="col-12 mt-2" id="page">

                <?php
                $query = "SELECT * FROM `invoice`";
                $pageno;

                if (isset($_GET["page"])) {
                    $pageno = $_GET["page"];
                } else {
                    $pageno = 1;
                }

                $invoice_rs = Database::search($query);
                $invoice_num = $invoice_rs->num_rows;

                $results_per_page = 5;
                $number_of_pages = ceil($invoice_num / $results_per_page);

                $page_results = ($pageno - 1) * $results_per_page; // 0 , 20 , 40
                $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                $selected_num = $selected_rs->num_rows;

                for ($x = 0; $x < $selected_num; $x++) {
                    $selected_data = $selected_rs->fetch_assoc();
                ?>



                <?php
                }
                ?>
                <div id="page">
                    <div class="col-12 container-fluid table-responsive" >

                        <table class="table table-hover col-12 table-dark mt-3">
                            <h2 class="text-center text-white">Selling History</h2>
                            <thead>
                                <tr>
                                    <th scope="col">Invoice No.</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Buyer</th>
                                    <th scope="col">Total</th>
                                    <th scope="col"> Quantity</th>
                                    

                                </tr>
                            </thead>

                            <div class="col-12">
                                <?php
                                $query = "SELECT * FROM `invoice` INNER JOIN `invoice_item`";
                                $pageno;

                                if (isset($_GET["page"])) {
                                    $pageno = $_GET["page"];
                                } else {
                                    $pageno = 1;
                                }

                                $invoice_rs = Database::search($query);
                                $invoice_num = $invoice_rs->num_rows;

                                $results_per_page = 20;
                                $number_of_pages = ceil($invoice_num / $results_per_page);

                                $page_results = ($pageno - 1) * $results_per_page; // 0 , 20 , 40
                                $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

                                $selected_num = $selected_rs->num_rows;


                                for ($x = 0; $x < $selected_num; $x++) {
                                    $selected_data = $selected_rs->fetch_assoc();
                                ?>





                                    <?php

                                    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $selected_data["product_id"] . "'");
                                    $product_data = $product_rs->fetch_assoc();



                                    ?>
                                    <tbody>

                                        <tr>
                                            <th scope="row"> <?php echo $selected_data["order_id"]; ?>
                                            </th>
                                            <?php

                                            $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $selected_data["product_id"] . "'");
                                            $product_data = $product_rs->fetch_assoc();

                                            ?>
                                            <td><?php echo $product_data["title"]; ?></td>

                                            <?php

                                            $user_rs = Database::search("SELECT * FROM `user` WHERE `email`='" . $selected_data["user_email"] . "'");
                                            $user_data = $user_rs->fetch_assoc();

                                            ?>
                                            <td>
                                                <?php echo $user_data["fname"] . " " . $user_data["lname"]; ?></td>
                                            <td>Rs. <?php echo $selected_data["total"]; ?> .00
                                            <td>
                                                <?php echo $selected_data["qty"]; ?></td>
                                            
                                        </tr>

                                    <?php


                                }



                                    ?>
                                    </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!--  -->
        <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3 mt-3">
            <nav aria-label="Page navigation example">
                <ul class="pagination pagination-lg justify-content-center">
                    <li class="page-item">
                        <a class="page-link" href="
                            <?php if ($pageno <= 1) {
                                echo ("#");
                            } else {
                                echo "?page=" . ($pageno - 1);
                            } ?>
                            " aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                    <?php
                    for ($x = 1; $x <= $number_of_pages; $x++) {
                        if ($x == $pageno) {
                    ?>
                            <li class="page-item active">
                                <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                            </li>
                        <?php
                        } else {
                        ?>
                            <li class="page-item">
                                <a class="page-link" href="<?php echo "?page=" . ($x); ?>"><?php echo $x; ?></a>
                            </li>
                    <?php
                        }
                    }
                    ?>

                    <li class="page-item">
                        <a class="page-link" href="
                            <?php if ($pageno >= $number_of_pages) {
                                echo ("#");
                            } else {
                                echo "?page=" . ($pageno + 1);
                            } ?>
                            " aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
        <!--  -->
    </div>

    </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>