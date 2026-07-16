<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Product | eShop</title>
    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/logo.svg" />

</head>

<body>

    <div class="container-fluid">
        <div class="row gx-5 align-content-center justify-content-center bg-warning">
            <?php 
            require "header.php";

            require "connection.php";

            

            ?>

                <div class="col-12 col-md-10 border-2 rounded-5 bg-dark  ">
                    <div class="row">

                        <div class="col-12 mt-5 text-center">
                            <h2 class="h2 text-white fw-bold">Add New Product</h2>
                        </div>
                        <div class="col-12">
                                    <div class="row">
                                        
                                        <div class="offset-0 offset-lg-3 col-12 col-lg-6">
                                        <label class="form-label fw-bold mt-3 offset-4 text-warning" style="font-size: 20px;">
                                                Add a Title to your Product
                                            </label>
                                            <input type="text" class=" bg-dark form-control" id="title" />
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <hr class="border-success" />
                                </div>
                        <div class="col-12">
                            <div class="row">

                                <div class="col-12  border-end border-success">
                                    <div class="row">

                                        <div class="col-6">
                                            <label class="form-label fw-bold text-warning" style="font-size: 20px;">Select Product Category</label>
                                            <select class="bg-dark form-select text-center" id="category">
                                                <option value="0">Select Category</option>

                                                <?php

                                                $category_rs = Database::search("SELECT * FROM category");
                                                $category_num = $category_rs->num_rows;

                                                for ($x = 0; $x < $category_num; $x++) {
                                                    $category_data = $category_rs->fetch_assoc();
                                                ?>
                                                    <option value="<?php echo $category_data["id"]; ?>"><?php echo $category_data["name"]; ?></option>
                                                <?php
                                                }

                                                ?>
                                            </select>
                                            </div>

                                            <div class="col-6">
                                                    <label class="form-label fw-bold text-warning" style="font-size: 20px;">Add Product Quantity</label>
                                                    <input type="number" class="form-control" value="0" min="0" id="qty" />
                                                </div>
                                            
                                        

                                        

                                    </div>
                                </div>
                               
                              

                                

                                <div class="col-12">
                                    <hr class="border-success" />
                                </div>

                                <div class="col-12">
                                    <div class="row">

                                        <div class="col-6 border-end border-success">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold text-warning" style="font-size: 20px;">Cost Per Item</label>
                                                </div>
                                                <div class="offset-0 offset-lg-2 col-12 col-lg-8 text-warning">
                                                    <div class="input-group mb-2 mt-2">
                                                        <span class="input-group-text">Rs.</span>
                                                        <input type="text" class="form-control" id="cost" />
                                                        <span class="input-group-text">.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-6 border-end border-success">
                                            <div class="row">
                                                <div class="col-12">
                                                    <label class="form-label fw-bold text-warning" style="font-size: 20px;">Delivery fee per item</label>
                                                </div>
                                                <div class="offset-0 offset-lg-2 col-12 col-lg-8 text-warning">
                                                    <div class="input-group mb-2 mt-2">
                                                        <span class="input-group-text">Rs.</span>
                                                        <input type="text" class="form-control" id="cost" />
                                                        <span class="input-group-text">.00</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                       
                                       

                                    </div>
                                </div>

                                

                                

                                <div class="col-12">
                                    <div class="row">
                                        <div class="col-12">
                                            <label class="form-label fw-bold text-warning" style="font-size: 20px;">Product Description</label>
                                     </div>
                                        <div class="col-12">
                                            <textarea cols="30" rows="15" class="form-control" id="desc"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <hr class="border-success" />
                                </div>

                                <div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <label class="form-label fw-bold text-warning" style="font-size: 20px;">Add Food Images</label>
                                </div>
                                <div class="offset-lg-3 col-12 col-lg-12">
                                    <div class="row">
                                        <div class="col-6 d-flex align-items-center justify-content-center border border-primary rounded">
                                            <img src="images/addproductimg.svg" class="img-fluid" style="height: 300px;" id="i0" />
                                        </div>
                                    </div>
                                </div>
                                <div class="offset-lg-3 col-12 col-lg-6 d-grid mt-3">
                                    <input type="file" class="d-none" id="imageuploader" multiple />
                                    <label for="imageuploader" class="col-12 btn btn-warning fw-bolder" onclick="changeProductImage();">Upload Images</label>
                                </div>
                            </div>
                        </div>

                                <div class="col-12">
                                    <hr class="border-success" />
                                </div>

                                

                                <div class="offset-lg-4 col-12 col-lg-4 d-grid mt-3 mb-3">
                                    <button class="btn btn-warning fw-bolder rounded-5" onclick="addProduct();">Save Product</button>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            

            <?php include "footer.php"; ?>
        </div>
    </div>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
    <script src="js/bootstrap.js"></script>
</body>

</html>