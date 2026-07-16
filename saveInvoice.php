<?php

session_start();
require "connection.php";

if (isset($_SESSION["u"])) {

    $order_id = $_POST["o"];
    $pid = $_POST["i"];
    $mail = $_POST["m"];
    $amount = $_POST["a"];
    $qty = $_POST["q"];

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $pid . "'");
    $product_data = $product_rs->fetch_assoc();

    $current_qty = $product_data["qty"];
    $new_qty = $current_qty - $qty;

    Database::iud("UPDATE `product` SET `qty`='" . $new_qty . "' WHERE `id`='" . $pid . "'");

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    // Database::iud("INSERT INTO `invoice`(`order_id`,`date_selled`,`total`,`qty`,`books_id`,`users_email`) VALUES 
    // ('" . $order_id . "','" . $date . "','" . $amount . "','" . $qty . "','" . $pid . "','" . $mail . "')");

    Database::iud("INSERT INTO `invoice` (`order_id`, `date_selled`, `total`, `user_email`) VALUES 
    ('" . $order_id . "', '" . $date . "', '" . $amount . "', '" . $mail . "');
    ");

    Database::iud("INSERT INTO `invoice_item` ( `qty`, `invoice_order_id`, `product_id`) VALUES 
    ('" . $qty . "', '" . $order_id . "','" . $pid . "');
    ");

    echo ("1");
}
