<?php
				session_start();
				
				?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Single product View | Hot Chop</title>

	<link rel="stylesheet" href="bootstrap.css" />
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
	<link rel="stylesheet" href="style.css" />

    <link rel="shortcut icon" href="images/logononebg.png">

</head>

<body>
<div class="row bg-warning">
        <?php include "header.php";?>
        <section class="h-100">
	<div class="container-fluid">
   
		<div class="col-12">
			<div class="row">

				

				<?php

				require "connection.php";

				if (isset($_GET["id"])) {

					$pid = $_GET["id"];

					$product_rs = Database::search("SELECT * FROM `product` WHERE product.id='" . $pid . "'");

					$product_num = $product_rs->num_rows;

					if ($product_num == 1) {

						$pdata = $product_rs->fetch_assoc();

				?>

						<div class="col-12 mt-0 bg-black singleProduct">
							<div class="row">

								<div class="col-12" style="padding: 10px;">
									<div class="row">

										<div class="col-lg-4 offset-lg-1 order-2 order-lg-1" style="margin-top: 75px;">
											<div class="row">
												<div class="align-items-center ">

													<img src="<?php echo $pdata["image_path"]; ?>" class="main-img mt-1 mb-1" />

												</div>
											</div>
										</div>

										<div class="col-6 col-lg-6 order-3 text-center border border-4 border-secondary rounded-4 mt-4 bg-dark">
											<div class="row">
												<div class="col-12">

													<div class="row ">
														<div class="col-12 my-3 mt-3">
															<span class="fs-4 text-success fw-bold"><?php echo $pdata["title"]; ?></span>
														</div>
													</div>

													<div class="row ">
														<div class="col-12 my-1">
															<span class="badge">
																<i class="bi bi-star-fill text-warning fs-5"></i>
																<i class="bi bi-star-fill text-warning fs-5"></i>
																<i class="bi bi-star-fill text-warning fs-5"></i>
																<i class="bi bi-star-fill text-warning fs-5"></i>
																<i class="bi bi-star-fill text-warning fs-5"></i>

																&nbsp;&nbsp;

																<label class="fs-5 text-light fw-bold d-none d-lg-block">3 Stars | 100 Reviews & Ratings</label>
															</span>
														</div>
													</div>


													<div class="row border-bottom border-secondary">
														<div class="col-12 my-2">

															<?php

															$price = $pdata["price"];
															$adding_price = ($price / 100) * 5;
															$new_price = $price + $adding_price;



															?>

															<span class="fs-4 fw-bold text-success">Rs. <?php echo $price; ?> .00</span>
															&nbsp;&nbsp; | &nbsp;&nbsp;
															<span class="fs-4 fw-bold text-danger text-decoration-line-through">Rs. <?php echo $new_price; ?> .00</span>
															&nbsp;&nbsp; | &nbsp;&nbsp;

														</div>
													</div>

													




													<div class="row">
														<div class="col-12">
															<div class="row ">
																<div class="col-12 my-2">
																	<div class="row g-2 border-bottom border-seccondary">


																		<div class="col-12 mt-5">
																			<span class="text-white">Quantity : </span>
																			<input type="number" id="qty_input" class="border-0 fs-5 fw-bold text-start bg-light" style="outline: none;" pattern="[0-9]" value="1" id="qty_input" onkeyup='checkValue(<?php echo $pdata["qty"]; ?>);' />



																			<div class="row">
																				<div class="col-12 mt-5">
																					<div class="row">
																						<div class="col-6 d-grid">
																							<button class="btn btn-warning fw-bold" type="submit" id="payhere-payment" 
																							 onclick="paynow(<?php echo $pid; ?>);">PAY here</button>
																						</div>
																						<div class="col-6 d-grid">
																							<button class="btn btn-success fw-bold" onclick="addToCart(<?php echo $pdata['id']; ?>);">Add To Cart</button>
																						</div>
																						
																					</div>
																				</div>
																			</div>

																		</div>
																	</div>
																</div>
															</div>
														</div>

													</div>
												</div>
											</div>

										</div>
									</div>

									<div class="col-6 col-lg-8 offset-lg-2 mt-4 border border-1 rounded-4 border-dark mb-5 bg-warning">
										<div class="row">
											<div class="col-12 col-lg-8">
												<div class="row">
													<div class="col-12 mt-5 align-items-center">
														<span href="#" class="link-dark fs-3 fw-bold">Food Details</span>
													</div>
												</div>
											</div>

											<div class="col-12 col-lg-8">
												<hr />
											</div>

											<div class="col-12 bg-black border border-2 rounded-4">
												<div class="row">

													<div class="col-12 ">
														<div class="row">
															<div class="col-3">
																<label class="form-label text-white fs-4 fw-bold">Food Category</label>
															</div>
															<div class="col-8">

																<?php

																$category_rs = Database::search("SELECT * FROM `category` WHERE `id`='" . $pdata['category_id'] . "'");
																$category_data = $category_rs->fetch_assoc();


																?>

																<label class="form-label text-light fs-4">: <?php echo $category_data["name"]; ?></label>
															</div>
														</div>
													</div>
													<div class="col-12">
														<div class="row">
															
															<div>
																<textarea cols="60" rows="10" class="form-control" readonly><?php echo $pdata["description"]; ?></textarea>
															</div>
														</div>
													</div>

												</div>
											</div>

										</div>
									</div>

								</div>
							</div>

					<?php

					} else {
						echo ("Sorry for the Inconvenience");
					}
				} else {
					echo ("Something went wrong");
				}

					?>

					
						</div>
						
			</div>
			
		</div>
		
</div>
<?php include "footer.php";?>
</div>
		<script src="script.js"></script>
		<script src="bootstrap.bundle.js"></script>
		<script src="https://www.payhere.lk/lib/payhere.js"></script>
		
</body>

</html>