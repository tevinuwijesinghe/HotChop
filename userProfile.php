<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="bootstrap.css">
    
</head>

<body>
<div class="hero_area">
    <div class="row bg-warning">
        <?php
        session_start();

        include "header.php";

        require "connection.php";

        if (isset($_SESSION["u"])) {

            $email = $_SESSION["u"]["email"];

            $details_rs = Database::search("SELECT * FROM `user` INNER JOIN `gender` ON
                                            user.gender_id=gender.id    WHERE `email`='" . $email . "'");

            $address_rs = Database::search("SELECT * FROM `user_has_Address` INNER JOIN `city` ON
                                            user_has_address.city_id=city.id INNER JOIN `district` ON
                                            city.district_id=district.id INNER JOIN `province` ON
                                            district.province_id=province.id
                                            WHERE `user_email`='" . $email . "'");

            $details_data = $details_rs->fetch_assoc();
            $address_data = $address_rs->fetch_assoc();

        ?>

            <div class="col-12 ">
                <div class="col-12 mt-4 bm-4">
                    <div class="row g-2 align-item-center justify-content-center">
                        <div class="col-md-3 text-center">
                            <div class="row">
                                <span class="mt-5 fw-bold text-black-50 h3">Display ads</span>
                            </div>
                        </div>
                        <div class="col-md-6 bg-dark mt-5 rounded-3 text-center"> <!-- Updated: Added text-center class -->
                            <div class="p-3 py-5">
                                <div class="align-item-center justify-content-center ">
                                    <h1 class="fw-bold text-white">My Profile</h1>
                                    <?php
                                    if (empty($details_data["profile_img"])) {
                                    ?>
                                        <img src="images/man.png" class="rounded-circle mt-5" style="width: 150px;" id="viewImg" />
                                    <?php
                                    } else {
                                    ?>
                                        <img src="<?php echo $details_data["profile_img"]; ?>" class="rounded mt-5" style="width: 150px;" id="viewImg" />
                                    <?php
                                    }
                                    ?>
                                    <div class="mt-3">
                                        <span class="fw-bold text-white"><?php echo $details_data["fname"] . " " . $details_data["lname"]; ?></span><br>
                                        <span class="fw-bold  text-white-50"><?php echo $email; ?></span>
                                    </div>
                                    <input type="file" class="d-none" id="profileimg" />
                                    <label for="profileimg" class="btn btn-warning fw-bold mt-3" >Update Profile Image</label>
                                </div>
                                <div class="row mt-4 text-left"> 
                                    <div class="col-12">
                                        <label class="form-label text-warning  fw-bold">Title</label>
                                        <input type="text" id="title" class="form-control" readonly value="<?php echo $details_data["gender_name"]; ?>">
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label text-warning fw-bold">First Name</label>
                                        <input type="text" id="fname" class="form-control" value="<?php echo $details_data["fname"]; ?>">
                                    </div>
                                    <div class="col-6 ">
                                        <label class="form-label text-warning fw-bold">Last Name</label>
                                        <input type="text" id="lname" class="form-control" value="<?php echo $details_data["lname"]; ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-warning fw-bold">Email</label>
                                        <input type="email" id="email" class="form-control" value="<?php echo $details_data["email"]; ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-warning fw-bold">Mobile</label>
                                        <input type="text" id="mobile" class="form-control" value="<?php echo $details_data["mobile"]; ?>">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-warning fw-bold">Password</label>
                                        <div class="input-group mb-3">
                                            <input type="password" class="form-control" id="password" value="<?php echo $details_data["password"]; ?>" />
                                            <button class="btn btn-outline-light bg-warning" type="button" id="npb" onclick="showPassword3();"><i id="ey" class="bi bi-eye-slash-fill"></i></button>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label text-warning fw-bold">Registerd Date</label>
                                        <input type="email" class="form-control" readonly value="<?php echo $details_data["joined_date"]; ?>">
                                    </div>

                                    <?php

                                    if (empty($address_data["line1"])) {
                                    ?>
                                        <div class="col-12">
                                            <label class="form-label text-warning fw-bold">Address Line 01</label>
                                            <input type="text" id="line1" class="form-control" placeholder="Enter Address Line 01">
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-12">
                                            <label class="form-label text-warning fw-bold">Address Line 01</label>
                                            <input type="text" id="line1" class="form-control" value="<?php echo $address_data["line1"] ?>">
                                        </div>
                                    <?php


                                    }
                                    if (empty($address_data["line2"])) {
                                    ?>
                                        <div class="col-12">
                                            <label class="form-label text-warning fw-bold">Address Line 02</label>
                                            <input type="text" id="line2" class="form-control" placeholder="Enter Address Line 02">
                                        </div>
                                    <?php

                                    } else {
                                    ?>
                                        <div class="col-12">
                                            <label class="form-label text-warning fw-bold">Address Line 02</label>
                                            <input type="text" id="line2" class="form-control" value="<?php echo $address_data["line2"] ?>">
                                        </div>
                                    <?php
                                    }

                                    $province_rs = Database::search("SELECT * FROM `province`");
                                    $district_rs = Database::search("SELECT * FROM `district`");
                                    $city_rs = Database::search("SELECT * FROM `city`");


                                    $province_num = $province_rs->num_rows;
                                    $district_num = $district_rs->num_rows;
                                    $city_num = $city_rs->num_rows;

                                    ?>

                                    <div class="col-6">
                                        <label class="form-label text-warning fw-bold">Province</label>
                                        <select class="form-select" id="province">
                                            <option value="0">Select your province</option>
                                            <?php

                                            for ($x = 0; $x < $province_num; $x++) {
                                                $province_data = $province_rs->fetch_assoc();
                                            ?>
                                                <option value="<?php echo $province_data["id"]; ?>" <?php

                                                                                                    if (!empty($address_data["province_id"])) {
                                                                                                        if ($province_data["id"] == $address_data["province_id"]) {
                                                                                                    ?> selected <?php
                                                                                                        }
                                                                                                    }
                                                                    ?>>

                                                    <?php echo $province_data["province_name"] ?>
                                                </option>
                                            <?php
                                            }

                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-6">
                                        <label class="form-label text-warning fw-bold">District</label>
                                        <select class="form-select" id="district">
                                            <option value="0">Select your District</option>
                                            <?php

                                            for ($x = 0; $x < $district_num; $x++) {
                                                $district_data = $district_rs->fetch_assoc();
                                            ?>
                                                <option value="<?php echo $district_data["id"]; ?>" <?php

                                                                                                    if (!empty($address_data["district_id"])) {
                                                                                                        if ($district_data["id"] == $address_data["district_id"]) {
                                                                                                    ?> selected <?php
                                                                                                        }
                                                                                                    }
                                                                    ?>>

                                                    <?php echo $district_data["district_name"] ?>
                                                </option>
                                            <?php
                                            }

                                            ?>
                                        </select>
                                    </div>
                                     <div class="col-6">
                                        <label class="form-label text-warning fw-bold">City</label>
                                        <select class="form-select" id="city">
                                            <option value="0">Select your City</option>
                                            <?php

                                            for ($x = 0; $x < $city_num; $x++) {
                                                $city_data = $city_rs->fetch_assoc();
                                            ?>
                                                <option value="<?php echo $city_data["id"]; ?>" <?php

                                                                                                if (!empty($address_data["city_id"])) {
                                                                                                    if ($city_data["id"] == $address_data["city_id"]) {
                                                                                                ?> selected <?php
                                                                                                    }
                                                                                                }
                                                                    ?>>

                                                    <?php echo $city_data["city_name"] ?>
                                                </option>
                                            <?php
                                            }

                                            ?>
                                        </select>
                                    </div>

                                    <?php

                                    if (empty($address_data["postal_code"])) {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-label text-warning fw-bold">Postal Code</label>
                                            <input type="text" id="pc" class="form-control" placeholder="Enter Your Postal Code">
                                        </div>
                                    <?php
                                    } else {
                                    ?>
                                        <div class="col-6">
                                            <label class="form-label text-warning fw-bold">Postal Code</label>
                                            <input type="text" id="pc" class="form-control" value="<?php echo $address_data["postal_code"]; ?>">
                                        </div>
                                    <?php
                                    }
                                    ?>


                                    <div class="col-12 d-grid mt-3">
                                        <button class="btn btn-warning fw-bold" onclick="updateProfile();">Update My Profile</button>
                                    </div>
                                    <!-- Add more fields as needed -->
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 text-center">
                            <div class="row">
                                <span class="mt-5 fw-bold text-black-50 h4">Display ads</span>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        <?php


        } else {
            echo "Please Sign up or sign in";
        }
        require "footer.php";
        ?>



    </div>
    <script src="bootstrap.js"></script>
    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    </div>
</body>

</html>