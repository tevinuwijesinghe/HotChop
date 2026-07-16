<?php

session_start();

require "connection.php";

$email = $_SESSION["u"]["email"];

$category = $_POST["ca"];

$title = $_POST["t"];
// $condition = $_POST["con"];
// $clr = $_POST["col"];
// $clr_input = $_POST["col_in"];
$qty = $_POST["qty"];
$cost = $_POST["cost"];
$dwc = $_POST["dwc"];

$desc = $_POST["desc"];

if(empty($title)){
    echo ("Please Enter a Title");
}else if(strlen($title <= 100)){
    echo ("Title Should Have Lower Than 100 Charactors");
}else if($category == "0"){
    echo ("Please Select Your Category");

}else if(empty($qty)){
    echo ("Please Enter The Quantity");
}else if($qty == "0" | $qty == "e" | $qty < 0 ){
    echo ("Invalid Input For Quantity");
}else if(empty($cost)){
    echo ("Please Enter the Price.");
}else if(!is_numeric($cost)){
    echo ("Invalid Input for Cost");
}else if(empty($dwc)){
    echo ("Please Enter the Delivary Cost ");
}else if(!is_numeric($dwc)){
    echo ("Invalid Input for Delivary Cost ");

}else if(empty($desc)){
    echo("Please Enter a Descripion");
}else{

   

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    $status = 1;

    Database::iud("INSERT INTO `product`
    (`price`,`qty`,`description`,`title`,`added_date`,`delivery_fee`,
    `category_id`,
    `status_id`)
    VALUES ('".$cost."','".$qty."','".$desc."','".$title."','".$date."','".$dwc."','".$category."',
'1')");

    echo ("Product Added Successfully!");

    $product_id = Database::$connection->insert_id;

    $length = sizeof($_FILES);

    if($length <= 3 && $length > 0 ){

        $allowed_img_extensions = array ("image/jpg","image/jpeg","image/png","image/svg+xml");

        for($x = 0; $x < $length; $x++ ){
            if(isset($_FILES["image".$x])){

                $img_file = $_FILES["image".$x];
                $fille_extension = $img_file["type"];

                if(in_array($fille_extension,$allowed_img_extensions)){

                    $new_img_extension;

                    if($fille_extension == "image/jpg"){
                        $new_img_extension = ".jpg";
                    }else if($fille_extension == "image/jpeg"){
                        $new_img_extension = ".jpeg";
                    }else if($fille_extension == "image/png"){
                        $new_img_extension = ".png";
                    }else if($fille_extension == "image/svg+xml"){
                        $new_img_extension = ".svg";
                    }

                    $file_name = "images//product_images//".$title."_".$x."_".uniqid().$new_img_extension;
                    move_uploaded_file($img_file["tmp_name"],$file_name);

                    Database::iud("UPDATE `product` SET `image_path`='".$file_name."' WHERE `id`='".$product_id."'");

                    // echo("Product Image Saved Successfully");

                }else{
                    echo("Invalid Image Type");
                }

               

            }
        }

    }else{
        echo ("Invalid Image Count");
    }
    

}
