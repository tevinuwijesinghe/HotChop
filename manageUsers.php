<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Hot Chop | Manage User</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/bglogo.png" />



</head>

<body>
<?php include "adminHeader.php";?>
    <div class="container-fluid bg-warning">
        <div class="row">

            

            <?php
            include "connection.php";
            if (isset($_SESSION["au"])) {
                $umail = $_SESSION["au"]["email"];

                $user_rs = Database::search("SELECT * FROM user");
                $user_num = $user_rs->num_rows;

                // if ($invoice_num == 0) {
            ?>

                    <!-- <div class=" offset-lg-2 col-lg-8 col-11 mt-4">
                        <img src="resource/logo-modified.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                        <label class="form-label fs-1 fw-bolder offset-3 ">Manage Users</label>
                    </div>

                    <div class="col-12 col-lg-12">
                        <hr />
                    </div>

                    <div class="col-12 bg-body text-center">
                        <i class="bi bi-bag-heart-fill" style="font-size: 200px;"></i>
                    </div>

                    <div class="col-12 bg-warning text-center">
                        <span class="fs-1 fw-bolder text-black-50 d-block">
                            You have not purchased any product yet...
                        </span>
                    </div>

                    <div class="offset-lg-4 col-12 col-lg-4 d-grid mb-3 mt-5">
                        <a href="home.php" class="btn btn-outline-warning fs-3 fw-bold">Start Shopping</a>
                    </div> -->
                <?php
                // } else {
                ?>

                    <div class="col-12">
                        <div class="row">
                            <div class="col-12 border border-1 border-dark rounded mb-2" id="page">
                                <div class="row">
                                    <div>
                                        <div class=" offset-lg-2 col-lg-8 col-11 mt-4">
                                            <img src="resource/bglogo.png" style="height: 150px;" alt="">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                            <label class="form-label fs-1 fw-bolder offset-4 ">Manage Users</label>
                                        </div>

                                        <div class="col-12 col-lg-12">
                                            <hr />
                                        </div>


                                    </div>

                                    <div class="col-12">
                                        <hr />
                                    </div>

                                    <div class="col-12">
                                        <div class="row">
                                            <table>
                                                <thead class="text-center">
                                                    <tr class="col-12">
                                                        <th class="col-1">Image</th>
                                                        <th class="col-2">Users</th>
                                                        <th class="col-3">Email</th>
                                                        <th class="col-1">Gender</th>
                                                        <th class="col-2">Mobile</th>
                                                        <th class="col-2">Joined Date Time</th>
                                                    </tr>
                                                </thead>
                                                <tbody class="text-center">
                                                    <?php
                                                    $user_rs = Database::search("SELECT * FROM user");
                                                    $user_num = $user_rs->num_rows;

                                                    for ($x = 0; $x < $user_num; $x++) {
                                                        $user_data = $user_rs->fetch_assoc();
                                                    ?>
                                                        <tr>

                                                            <?php
                                                            // $pid = $invoice_data["books_id"];
                                                            // $books_rs = Database::search("SELECT * FROM books WHERE id='" . $pid . "' ");
                                                            // $books_data = $books_rs->fetch_assoc();
                                                            ?>

                                                            <td class="col-1"><img src="<?php echo ($user_data["profile_img"]); ?>" style="height: 40px;margin-left: 70px;" /></td>
                                                            <td class="col-2"><?php echo $user_data["fname"]; ?> <?php echo $user_data["lname"]; ?></td>
                                                            <td class="col-3"><?php echo $user_data["email"]; ?></td>
                                                            <td class="col-1"><?php echo $user_data["gender_id"]; ?></td>
                                                            <td class="col-2"><?php echo $user_data["mobile"]; ?></td>
                                                            <td class="col-2"><?php echo $user_data["joined_date"]; ?></td>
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
                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12 col-lg-2 offset-5 mb-3 d-grid">
                                        <button class="btn btn-dark  fw-bolder" onclick="printReport();">Generate Report</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        </div>

<?php
                }
            // }
?>



<?php include "footer.php"; ?>

    </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>