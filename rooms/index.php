<?php
include_once("../config/config.php");
include_once(DIR_URL . "auth/auth.php");
include_once(DIR_URL . "models/customer.php");
include_once(DIR_URL . "includes/header.php");
include_once(DIR_URL . "includes/sidebar.php");

$cus = new Customer();
$record = $cus->fetchRecord();

?>
            <div id="layoutSidenav_content">
                <main>
                    <div class="container-fluid px-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h1 class="mt-4">Customer Management</h1>
                            
                <?php include_once(DIR_URL . "includes/alert.php") ?> 
                            <a href="<?php echo BASE_URL ?>rooms/customer.php" class="btn btn-primary" >
                                <i class="fas fa-plus me-1"></i> Add New Customer
                            </a>
                        </div>
                        
                        <div class="card mb-4">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-table me-1"></i>
                                Customer Records
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover" id="customerTable">
                                        <thead class="table-dark">
                                            <tr>
                                                <th scope="col">#</th>
                                                <th scope="col">Name</th>
                                                <th scope="col">Address</th>
                                                <th scope="col">Email</th>
                                                <th scope="col">Mobile</th>
                                                <th scope="col">ID Proof</th>
                                                <th scope="col">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $counter = 1;
                                        foreach($record as $rows) {
                                        ?>
                                            <tr>
                                                <th scope="row"><?php echo $counter++; ?></th>
                                                <td><?php echo htmlspecialchars($rows["name"] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($rows["address"] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($rows["email"] ?? ''); ?></td>
                                                <td><?php echo htmlspecialchars($rows["mobile"] ?? ''); ?></td>
                                                <td>
                                                <img src="<?php  echo $rows["id_front"]   ?>" alt="check" style="width:100px;height:100px">
                                                </td>
                                                <td>
                                                    <div class="btn-group" role="group">
                                                        <a href="<?php echo BASE_URL  ?>rooms/customer_edit.php/?customer_id=<?php echo $rows['id']; ?>" class="btn btn-sm btn-outline-primary editbtn" data-id="<?php echo $rows['id']; ?>">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </a>
                                                        <a href="<?php echo BASE_URL  ?>models/customerdel.php/?customer_id=<?php echo $rows['id']; ?>"  class="btn btn-sm btn-outline-danger delbtn" data-id="<?php echo $rows['id']; ?>">
                                                            <i class="fas fa-trash"></i> Delete
                                                        </a>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>

                <!-- Image Modal -->
                <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="imageModalLabel">Customer ID Proof</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body text-center">
                                <img id="modalImage" src="" alt="ID Proof" class="img-fluid">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Delete Confirmation Modal -->
                <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                Are you sure you want to delete this customer record? This action cannot be undone.
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-danger" id="confirmDelete">Delete</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Add some custom CSS for better appearance -->
                <style>
                    .table th {
                        font-weight: 600;
                    }
                    .btn-group .btn {
                        margin-right: 5px;
                    }
                    .btn-group .btn:last-child {
                        margin-right: 0;
                    }
                    #customerTable tbody tr:hover {
                        background-color: rgba(0, 0, 0, 0.03);
                    }
                </style>

           

<?php
include_once(DIR_URL . "includes/footer.php");
?>           
</div>