<?php

include_once("../models/customer.php");
$ID =  $_GET["customer_id"];

$res = new Customer();

if($res->DelRecord($ID)){
    $_SESSION['success'] = "Deleted";
    header("LOCATION:" . BASE_URL . "rooms/index.php");
}
else{
    $_SESSION['error'] = "Id not matchs";
    header("LOCATION: ../rooms/index.php");
}

?>