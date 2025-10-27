

<section class="page-header py-4 py-md-5 mb-3 mb-md-4" style="background:linear-gradient(135deg,#0ea5e9,#2563eb,#7c3aed);">
    <div class="container">
        <h1 class="h3 h-md-2 fw-bold text-white mb-0"><i class="fa fa-key me-2"></i>Change Password</h1>
        <p class="mb-0 text-white-50">Update your account security.</p>
    </div>
</section>
<div class="container my-4">
    <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-9 col-lg-7 col-xl-6">
            <div class="card glass-card" style="border-radius: 15px;">
                <div class="card-body p-5">
                    <h2 class="text-uppercase text-center mb-5">Reset Password</h2>

                    <form action="#" method="post">

                        <div class="form-outline mb-4">
                            <label class="form-label" for="cpassword">Current Password</label>
                            <input autocomplete="password" type="text" id="cpassword" name="current" class="form-control form-control-lg" />
                        </div>

                        <div class="form-outline mb-4">
                            <label class="form-label" for="newpassword">Password</label>
                            <input type="password" id="newpassword" name="new" class="form-control form-control-lg" />
                        </div>
                        <div class="form-outline mb-4">
                            <label class="form-label" for="retypepassword">Repeat your password</label>
                            <input type="password" id="retypepassword" name="repeat" class="form-control form-control-lg" />
                        </div>
                        <div class="d-flex justify-content-center">
                            <button type="submit" class="btn btn-success btn-lg" name="submit"><i class="fa fa-check me-1"></i>Reset</button>
                        </div>

                        <!-- <p class="text-center text-muted mt-5 mb-0">Have already an account? <a href="#!"
                    class="fw-bold text-body"><u>Login here</u></a></p> -->

                    </form>
                    <?php
                    include('config.php');
                    $id = $_SESSION["uid"];

                    $password = $_POST['current'];
                    $newpassword = $_POST['new'];
                    $confirmnewpassword = $_POST['repeat'];
                    $result = mysqli_query($conn, "SELECT password_hash FROM users WHERE id='$id'");
                    if ($result->num_rows > 0) {
                        $row = $result->fetch_assoc();

                        $pass = $row['password_hash'];
                        if (isset($_POST['submit'])) {
                            if(!empty($newpassword)){
                                if (password_verify($password, $pass)) {
                                    if ($newpassword == $confirmnewpassword) {
                                        $newpasswordhash = password_hash($newpassword, PASSWORD_DEFAULT);
                                        if (mysqli_query($conn, "UPDATE users SET password_hash='$newpasswordhash' where id='$id'")) {
                                            echo "<script>alert('Password Updated')</script>";
                                            echo "<script>location.href = 'index.php';</script>";
                                            
                                        } else {
                                            echo "<script>alert('unable to update')</script>";
                                        }
                                    } else {
                                        echo "<script>alert('new password and confirm passsword are not same')</script>";
                                    }
                                } else {
                                    echo "<script>alert('wrong current password...');</script>";
                                }
                            }else{
                            echo "<script>alert('password cant be empty...');</script>";
                        }
                            
                        }
                    }
                    ?>

                </div>
            </div>
        </div>
    </div>
</div>
</div>