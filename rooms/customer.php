<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth.php");
include_once(DIR_URL . "models/customer.php");
//save record in db
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $cus = new Customer();
     $cus->name = $_POST['name'];
     $cus->email = $_POST['email'];
     $cus->mobile = $_POST['mobile'];
     $cus->company_name = $_POST['company_name'];
     $cus->gst_no = $_POST['gst_no'];
     $cus->address = $_POST['address'];
     $cus->id_front = $_FILES['id_front'];
     $res = $cus->saveCustomer();
     if(is_array($res) && isset($res['success']) && $res['success'] === true){
         $_SESSION['success'] = $res['message'] ?? "Saved successfully!";
         header("LOCATION:" . BASE_URL . "rooms/index.php");
     }
     
     elseif(is_array($res) && isset($res['error'])){
         $_SESSION['error'] = $res['error'];
     }
     
     else {
         $_SESSION['error'] = "An unexpected error occurred during registration.";
     }

}

?>
<?php
include_once(DIR_URL . "includes/header.php");
include_once(DIR_URL . "includes/sidebar.php");
?>
            <div id="layoutSidenav_content">
                <main>
                <div class="container-fluid">
                    <div class="row">
                        <!-- customer form -->
                        <div class="col-md-10">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-md-12 col-sm-12">
                <div class="card shadow-lg">
                                   
                    <div class="card-body">
                        <h3 class="card-title text-center mb-4">Add New Customer</h3>
                        
                <?php include_once(DIR_URL . "includes/alert.php") ?>
                        <form id="registrationForm" method="POST" action ="<?php echo BASE_URL ?>rooms/customer.php" enctype = "multipart/form-data">
                            <!-- Personal Information -->
                            <div class="mb-3">
                                <label for="name" class="form-label">Full Name</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="name" 
                                    name="name"
                                    placeholder="Enter your full name" 
                                    required 
                                />
                                 </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input 
                                    type="email" 
                                    class="form-control" 
                                    id="email" 
                                    name="email"
                                    placeholder="Enter your email" 
                                    required 
                                />
                             </div>
                             <div class="mb-3">
                                <label for="name" class="form-label">Mobile</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="name" 
                                    name="mobile"
                                    required 
                                />
                                 </div>
                            
                            <!-- Company Information -->
                            <div class="mb-3">
                                <label for="companyName" class="form-label">Company Name</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="companyName" 
                                    name="company_name"
                                    placeholder="Enter your company name" 
                                    required 
                                />
                            </div>
                            
                            <div class="mb-3">
                                <label for="location" class="form-label">GST No.</label>
                                <input 
                                    type="text" 
                                    class="form-control" 
                                    id="location" 
                                    required 
                                    name="gst_no"
                                />
                            </div>
                          
                                 <div class="mb-3" >
                                <label for="name" class="form-label">Address</label>
                                <input 
                                style="height:100px"
                                    type="text" 
                                    class="form-control" 
                                    id="name" 
                                    name="address"
                                    required 
                                />
                                 </div>
                                 
                            <div class="mb-3">
                                <label for="profileImage" class="form-label">Id(Front-Side)</label>
                                <input 
                                    type="file" 
                                    class="form-control" 
                                    id="profileImage" 
                                    accept="image/*" 
                                    required
                                    name="id_front"
                                />
                            </div>
                        
                            <!-- Submit Button -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-primary btn-lg">Save Customer</button>
                                <div id="formFeedback" class="mt-3"></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
     
    </div>
                        </div>
                      
                    </div>
                </div>
               
                </main>

                <?php

include_once(DIR_URL . "includes/footer.php");
?>           
</div>