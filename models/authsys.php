<?php
include_once(DIR_URL . "config/config.php");
include_once(DIR_URL . "config/database.php");

class Auth extends Database{
    public $id;
    public $name;
    public $lastname;
    public $password;
    public $password1;
    public $email;

    // Save to register record 
    public function saveRegister(){
        // Check name
        if(empty(trim($this->name))){
            return array("error" => "Name field is required!");
        }

        // Check if email already exists
        if($this->checkEmail()){
            return array("error" => "Email already exists!");
        }

        // Check if passwords match
        if($this->password !== $this->password1){
            return array("error" => "Passwords do not match!");
        }

        // Check password strength
        if(strlen($this->password) < 6){
            return array("error" => "Password must be at least 6 characters long!");
        }

        $dt = new DateTime();
        $create = $dt->format("Y-m-d H-i-s");
        $password = password_hash($this->password, PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO registers (name, last_name, email, password, created_at)
                VALUES (:name, :lastname, :email, :password, :created_at)";

        $stmt = $this->conn->prepare($sql);
        
        try {
            $result = $stmt->execute([
                'name' => $this->name,
                'lastname' => $this->lastname,
                'email' => $this->email,
                'password' => $password,
                'created_at' => $create,
            ]);

            if($result){
                return array("success" => true, "message" => "Registration successful!");
            } else {
                return array("error" => "Failed to create account!");
            }
        } catch(PDOException $e) {
            return array("error" => "Database error: " . $e->getMessage());
        }
    }

    // Save to the login
    public function saveLogin(){
        $sql = "SELECT id, name, email, password FROM registers WHERE email = :email";
        $result = $this->conn->prepare($sql);
        $result->execute(['email' => $this->email]);

        $fetch = $result->fetch(PDO::FETCH_ASSOC);

        if($fetch && password_verify($this->password, $fetch['password'])){
            $this->id = $fetch['id'];
            $this->name = $fetch['name'];
            return true;
        } else {
            return false;
        }
    }

    // Check if email exists
    public function checkEmail(){
        $sql = "SELECT id, name, email FROM registers WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['email' => $this->email]);
        
        return $stmt->rowCount() > 0;
    }
}
?>