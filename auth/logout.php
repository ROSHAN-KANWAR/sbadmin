<?php

include_once("../config/config.php");
session_start();
$_SESSION = [];
session_destroy();

header("LOCATION: login.php");



?>