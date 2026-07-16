<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="bootstrap.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <title>

    </title>
</head>

<body>
<?php
    session_start();
    
    require "connection.php";

    ?>
    <div class="row  bg-black">
        <?php include "header.php"; ?>
        <div class="container">
            <div class="col-12 col-lg-6 " style="margin: auto;">
                <div class="row g-2">
                    <h1 class="offset-lg-3 offset-6">Add Review</h1>
                    
                    <div class="col-12 text-white">
                        <label class="form-label">Email</label>
                         <input type="text" class="form-control">
                    </div>
                    <div class="col-12 text-white">
                        <label class="form-label">Review</label>
                        <textarea cols="60" rows="10" id="review" class="form-control" ></textarea>
                    </div>
                    
                    <div class="col-12 d-grid">
                        <button class="btn btn-warning" onclick="addReview();">Sign In</button>
                    </div>
                    
                </div>

            </div>

        </div>
        <?php include "footer.php"; ?>
    </div>
    <script src="script.js"></script>
    <script src="bootstrap.js"></script>
</body>

</html>