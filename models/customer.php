<?php
include_once("../config/config.php");
include_once(DIR_URL . "config/database.php");

class Customer extends Database{
    public $id;
    public $name;
    public $email;
    public $mobile;
    public $company_name;
    public $gst_no;
    public $address;
    public $id_front;

//get single record

public function getRecord($id){
  $sql = "select * from customers where id =:id";
  $result = $this->conn->prepare($sql);
$result->execute(['id'=>$id]);
$res = $result->fetch(PDO::FETCH_ASSOC);
return $res;
}

//delete the record

public function DelRecord($id){
  $sql = "delete from customers where id =:id";
  $result = $this->conn->prepare($sql);
$result->execute(['id'=>$id]);
return $result;
}


//fetch record
public function fetchRecord(){
  $sql = "select * from customers order by id ASC";
  $result = $this->conn->prepare($sql);
$result->execute();
$res = $result->fetchAll(PDO::FETCH_ASSOC);
return $res;
}





//save record

    public function saveCustomer(){
  $datetimes = new DateTime();
  $fordate = $datetimes->format("Y-m-d H-i-s");
        $up_dir = "../assets/upload/";
        if(!is_dir($up_dir)){
            mkdir($up_dir ,0755,true);
        }
        //end folder making

        $filename = $this->id_front['name'];
        $filesize = $this->id_front['size'];
        $filetype = $this->id_front['type'];
        $filetmp = $this->id_front['tmp_name'];
        $filerror = $this->id_front['error'];

        //file extension
        $getExtention = strtolower(pathinfo($filename ,PATHINFO_EXTENSION));

        //allowed extensiion 
        $fileExten = ['png' ,'jpeg' ,'jpg' ,'webp'];

        if(in_array($getExtention ,$fileExten)){
            if($filerror === 0){
                if($filesize <= 3000000){
                    $newfilename = $fordate.".".$getExtention;
                    $destination = $up_dir . $newfilename;
                    //move the the folder
                        if(move_uploaded_file($filetmp ,$destination)){
                            //insert record into db
                            $sql = "insert into customers 
                            (name ,email ,mobile ,company_name ,gst_no ,address ,id_front)
                            values
                            (:name ,:email ,:mobile ,:company_name ,:gst_no ,:address ,:id_front)";

                            $result = $this->conn->prepare($sql);
                            try{
                              $result->execute(
                                [
                                    'name'=>$this->name,
                                    'email'=>$this->email,
                                    'mobile'=>$this->mobile,
                                    'company_name'=>$this->company_name,
                                    'gst_no'=>$this->gst_no,
                                    'address'=>$this->address,
                                    'id_front'=>$destination 
                                ]
                                );
                                if($result){
                                  return array("success" => true, "message" => "Saved successful!");
                                  } else {
                                        return array("error" => "Failed to ...!");
                                    } 
                                    } catch(PDOException $e) {
                                        return array("error" => "Database error: " . $e->getMessage());
                                    }
                            }
                  

                     }
                  else{
                    return array("error" => "size above in 3mb");
                  }
          }
        }
                else{
                  return array("error" => "file type not ");
                }
      
    }
    
}
?>