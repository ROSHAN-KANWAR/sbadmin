<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/guest.php");
include_once(DIR_URL . "includes/header.php");
include_once(DIR_URL . "models/authsys.php");
if($_SERVER['REQUEST_METHOD'] == "POST"){

    $user = new Auth();
 $user->email = $_POST['email'];
 $user->password = $_POST['password'];

 if($user->saveLogin()){
    $_SESSION['success'] = "Logged successfully!";
    $_SESSION['user_id'] = $user->id;
    $_SESSION['user_email'] = $user->email;
    header("LOCATION: ../index.php");
 }
 else{ 
    $_SESSION['error'] = "Check username and password!";
    header("LOCATION: login.php");
 }
}

?>  
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Login</h3></div>
                                    <div class="card-body">
                                       
                <?php include_once(DIR_URL . "includes/alert.php") ?> 
                                        <form method="POST" action="<?php BASE_URL ?>login.php">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputEmail" name="email" type="email" placeholder="name@example.com" />
                                                <label for="inputEmail">Email address</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" name="password" type="password" placeholder="Password" />
                                                <label for="inputPassword">Password</label>
                                            </div>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                                <label class="form-check-label" for="inputRememberPassword">Remember Password</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="password.html">Forgot Password?</a>
                                                <input type="submit" name="submit" value="submit" class="btn btn-primary" />
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="<?php BASE_URL ?>register.php">Need an account? Sign up!</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
           
        
