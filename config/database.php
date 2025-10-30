<?php
include_once("config.php");
class Database {
   private $server = server;
   private $username = username;
   private $password = password;
   private $dbname = databasename;
public $conn;
   function __construct(){
    $this->conn = null;
    try{
        $this->conn = new PDO("mysql:host=$this->server;dbname=$this->dbname"
         ,$this->username ,
         $this->password);
     
    }
    catch( PDOException $e){
        die("connection failed" . $e->message());
    }
   }

}



?>