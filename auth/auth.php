<?php
if(!isset($_SESSION['user_id'])){
    header("LOCATION: auth/login.php");
    exit;
}
