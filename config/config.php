<?php
session_start();
if($_SERVER['HTTP_HOST'] == 'localhost'){
    define("BASE_URL" ,"http://localhost/sbadmin/");
    define("DIR_URL" ,$_SERVER['DOCUMENT_ROOT']."/sbadmin/");

    //define the database credencial 
   define("server" ,"localhost");
   define("username" ,"root");
   define("password" ,"");
   define("databasename" ,"hotellms");

}
else {
    define("BASE_URL", "https://sbadmin.com");
    define("DIR_URL", $_SERVER['DOCUMENT_ROOT']);
}

?>