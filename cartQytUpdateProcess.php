<?php

include "connection.php";

if (isset($_GET['qty']) && isset($_GET['id'])) {

    $cid = $_GET['id'];
    $qty = $_GET['qty'];

    Database::iud("UPDATE `cart` SET `qty`='" . $qty . "' WHERE `id`='" . $cid . "'");
    echo ("Updated");

} else {
    echo ('Something went wrong.');
}

?>