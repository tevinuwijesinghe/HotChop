<?php

session_start();
require_once "connection.php";

if (isset($_SESSION['u'])) {

    $id = $_GET["id"];
    $qty = $_GET["qty"];
    $umail = $_SESSION['u']['email'];

    $array;
    $order_id = uniqid();

    $product_rs = Database::search("SELECT * FROM `product` WHERE `id`='" . $id . "'");
    $product_data = $product_rs->fetch_assoc();

    $city_rs = Database::search("SELECT * FROM `user_has_address` WHERE `user_email`='" . $umail . "'");


    if ($city_rs->num_rows == 1) {

        $city_data = $city_rs->fetch_assoc();

        $city_id = $city_data["city_id"];
        $address = $city_data['line1'] . ", " . $city_data['line2'];

        $district_rs = Database::search("SELECT * FROM `city` WHERE `id`='" . $city_id . "'");
        $district_data = $district_rs->fetch_assoc();

        $district_id = $district_data['district_id'];
        $delivery = 0;

        if ($district_id == '1') {
            $delivery = $product_data['delivery_fee_colombo'];
        } else {
            $delivery = $product_data['delivery_fee_other'];
        }

        $item = $product_data['title'];
        $amount = ((int) $product_data['price'] * (int) $qty) + (int) $delivery;

        $fname = $_SESSION['u']['fname'];
        $lname = $_SESSION['u']['lname'];
        $mobile = $_SESSION['u']['mobile'];
        $uaddress = $address;
        $city = $district_data['city_name'];

        $merchant_id = 1222752;
        $merchant_secret = 'MjgwMjk4MjY0MTE2NDI0MDU3ODkyMzAyODMwODc3MTkxNDE2NDg1Nw==';
        $currency = 'LKR';

        $hash = strtoupper(
            md5(
                $merchant_id .
                    $order_id .
                    number_format($amount, 2, '.', '') .
                    $currency .
                    strtoupper(md5($merchant_secret))
            )
        );

        $array['id'] = $order_id;
        $array['item'] = $item;
        $array['amount'] = $amount;
        $array['fname'] = $fname;
        $array['lname'] = $lname;
        $array['lname'] = $lname;
        $array['mobile'] = $mobile;
        $array['address'] = $address;
        $array['city'] = $city;
        $array['umail'] = $umail;
        $array['mid'] = $merchant_id;
        $array['msecret'] = $merchant_secret;
        $array['hash'] = $hash;
        $array['currency'] = $currency;

        echo json_encode($array);
    } else {
        echo ('2');
    }
} else {
    echo ('1');
}
