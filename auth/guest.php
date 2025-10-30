<?php
if(isset($_SESSION['user_id'])){
    header("LOCATION: ../index.php");
    exit;
}
