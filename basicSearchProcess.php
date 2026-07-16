<?php
require "connection.php";

$text = $_POST["t"];
$select = $_POST["s"];

$query = "SELECT * FROM `product`";

if (!empty($text) && $select == 0) {

    $query .= "WHERE `name` LIKE '%" . $text . "%'";
} else if (empty($text) && $select != 0) {

    $query .= "WHERE `category_id`='" . $select . "'";
} else if (!empty($text) && $select != 0) {

    $query .= "WHERE `name` LIKE '%" . $text . "%' AND `category_id`='" . $select . "'";
}

?>

<div class="row">
    <div class="offset-lg-1 col-12 col-lg-10 text-center">
        <div class="row">
        <section class="food_section layout_padding-bottom">
                                <div class="container">
                                    <div class="col-12">
                                        <div class="row justify-content-center gap-2">


                                            <div class="food_items row">
            <?php

            if ("0" != ($_POST["page"])) {
                $pageno = $_POST["page"];
            } else {
                $pageno = 1;
            }

            $product_rs = Database::search($query);
            $product_num = $product_rs->num_rows;

            $results_per_page = 6;
            $number_of_pages = ceil($product_num / $results_per_page);

            $page_results = ($pageno - 1) * $results_per_page;
            $selected_rs = Database::search($query . " LIMIT " . $results_per_page . " OFFSET " . $page_results . "");

            $selected_num = $selected_rs->num_rows;

            for ($x = 0; $x < $selected_num; $x++) {
                $selected_data = $selected_rs->fetch_assoc();
            ?>

                <!-- card -->
                <div class="col-sm-6 col-lg-4 food_item  ">
                <div class="box">
              <div>
                <div class="img-box">
                  <img src="<?php echo $selected_data["image_path"]; ?>" alt="">
                </div>
                <div class="detail-box">
                  <h5 class="text-warning">
                    <?php echo $selected_data["title"]; ?>
                  </h5>
                  <p>
                    <?php echo $selected_data["description"]; ?>
                  </p>
                  <div class="options">
                    <h6 class="fw-bold">Rs.
                      <?php echo $selected_data["price"]; ?>.00
                    </h6>
                    <a href="singleProductView.php" onclick="addItemToCart();" class="text-dark text-decoration-none fw-bolder" aria-hidden="true">View</a>         
              <a href="" onclick="addItemToCart();" class="text-dark bi bi-cart-fill text-decoration-none" aria-hidden="true"></a>
           
                  </div>
                </div>
              </div>
            </div>
            </div>
                <!-- card -->
            <?php

            }
            ?>


        </div>

    </div>
    </div>

    </div>
    </div>

    </div>
        </section>

    <div class="offset-2 offset-lg-3 col-8 col-lg-6 text-center mb-3">
    <nav aria-label="Page navigation example">
        <ul class="pagination pagination-lg justify-content-center">
            <li class="page-item">
                <a class="page-link" <?php if ($pageno <= 1) {
                                            echo "#";
                                        } else {
                                        ?> onclick="basicSearch('<?php echo ($pageno - 1); ?>');" <?php
                                                                                                } ?> aria-label="Previous">
                    <span aria-hidden="true">&laquo;</span>
                </a>
            </li>
            <?php

            for ($x = 1; $x <= $number_of_pages; $x++) {
                if ($x == $pageno) {

            ?>
                    <li class="page-item active">
                        <a class="page-link" onclick="basicSearch('<?php echo $x; ?>');"><?php echo $x; ?></a>
                    </li>
                <?php

                } else {
                ?>
                    <li class="page-item">
                        <a class="page-link" onclick="basicSearch('<?php echo $x; ?>');"><?php echo $x; ?></a>
                    </li>
            <?php
                }
            }

            ?>

            <li class="page-item">
                <a class="page-link" <?php if ($pageno >= $number_of_pages) {
                                            echo "#";
                                        } else {
                                        ?> onclick="basicSearch('<?php echo ($pageno + 1); ?>');" <?php
                                                                                                } ?> aria-label="Next">
                    <span aria-hidden="true">&raquo;</span>
                </a>
            </li>
        </ul>
    </nav>
</div

