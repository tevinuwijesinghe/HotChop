<?php

require "connection.php";

$email = $_POST["re"];
$review = $_POST["rr"];

Database :: iud("INSERT INTO `reviews` (`user_email`,`review`)  VALUES 
('".$email."','".$review."')");

echo ("success");

?>