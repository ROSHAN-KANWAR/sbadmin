<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/guest.php");
include_once(DIR_URL . "includes/header.php");
include_once(DIR_URL . "models/authsys.php");

if($_SERVER['REQUEST_METHOD'] == "POST"){
    $user = new Auth();
    $user->name = $_POST['fname'] ?? '';
    $user->lastname = $_POST['lname'] ?? '';
    $user->email = $_POST['email'] ?? '';
    $user->password = $_POST['password'] ?? '';
    $user->password1 = $_POST['password1'] ?? '';
    
    $res = $user->saveRegister();
    
    if(is_array($res) && isset($res['success']) && $res['success'] === true){
        $_SESSION['success'] = $res['message'] ?? "Account created successfully!";
        header("LOCATION: ". BASE_URL .'auth/login.php');
        exit;
    }
    
    elseif(is_array($res) && isset($res['error'])){
        $_SESSION['error'] = $res['error'];
    }
    
    else {
        $_SESSION['error'] = "An unexpected error occurred during registration.";
    }
}
?>

<!-- Your HTML form here -->
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-7">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Create Account</h3></div>
                                    <div class="card-body">

                                    <?php include_once(DIR_URL . "includes/alert.php") ?>
                                   
                                        <form method="POST" action="<?php BASE_URL ?>register.php">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputFirstame"  name="fname" type="text" placeholder="Enter your first name" required/>
                                                        <label for="inputFirstName">First name</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="inputLastName"  name="lname" type="text" placeholder="Enter your last name" required/>
                                                        <label for="inputLastName">Last name</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" name="email" id="inputEmail" type="email" placeholder="name@example.com" required/>
                                                <label for="inputEmail">Email address</label>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" name="password" id="inputPassword" type="password" placeholder="Create a password" required/>
                                                        <label for="inputPassword">Password</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputPasswordConfirm" name="password1" type="password" placeholder="Confirm password" required />
                                                        <label for="inputPasswordConfirm">Confirm Password</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <div class="d-grid"><input type="submit" name="submit"  value="submit" class="btn btn-primary btn-block"></input></div>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="<?php  BASE_URL ?>login.php">Have an account? Go to login</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
          
    </body>
</html>
