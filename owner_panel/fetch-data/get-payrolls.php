
<?php 
    $schoolId = $_SESSION["school_id"];
    include("config.php");
            $sqll = "SELECT * FROM payrolls WHERE school_id = '$schoolId'";
            $queryy = mysqli_query($conn, $sqll);
            if($queryy){
                // var_dump($queryy);
                if(mysqli_num_rows($queryy)>0){
                    while($row = mysqli_fetch_assoc($queryy)):
                        // var_dump($row);
                        $amount = intval($row["amount"]);
                        $date = $row["date"];
                        $name = $row["name"];
                        $accountNum = $row["account_no"];
                        $code = $row["ifsc_code"];
                        ?>
                        <div class="card payment-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title mb-0">Payroll</h5>
                                    <span class="badge bg-success-subtle text-success"><i class="fa fa-check me-1"></i>Paid</span>
                                </div>
                                <div class="row g-3">
                                    <div class="col-6 col-md-3">
                                        <div class="small text-muted">(made to)</div>
                                        <div class="fw-semibold"><?php echo $name; ?></div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="small text-muted">Amount</div>
                                        <div class="fw-semibold">GHS<?php echo number_format($amount, 2); ?></div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="small text-muted">Account No</div>
                                        <div class="fw-semibold"><?php echo $accountNum; ?></div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="small text-muted">Date</div>
                                        <div class="fw-semibold"><?php echo $date; ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; 
                
                }else{
                    echo "
                    <div class='text-center notice-empty my-5'>
                    <img src='img/thumb.gif' style='height:200px;width:auto' class='mb-3'>
                    <div class='text-muted'>No payrolls found</div>
                    </div>";
                }
            }else{
                echo "<p>Something went wrong</p>";
            }
        ?>
