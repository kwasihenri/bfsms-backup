<!-- Parent Information Modal -->
<div class="modal" style="z-index: 2000;" id="parentInformationModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Parent Portal Access</h1>
                <button type="button" class="close mr-2" data-bs-dismiss="modal" aria-label="Close">
                    <i class='bx bx-x'></i>
                </button>
            </div>
            <form class="needs-validation" id="parent-form" novalidate>
                <div class="modal-body">
                    <div class="container my-3">
                        <!-- Parent Account Type -->
                        <div class="mb-4">
                            <label class="form-label d-block">Parent Account Setup</label>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="parentAccountType" id="newParentAccount" value="new" checked>
                                <label class="form-check-label" for="newParentAccount">Create New Account</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="parentAccountType" id="existingParentAccount" value="existing">
                                <label class="form-check-label" for="existingParentAccount">Link to Existing Account</label>
                            </div>
                        </div>

                        <!-- New Parent Account Section -->
                        <div id="newParentSection">
                            <div class="alert alert-info">
                                <i class='bx bx-info-circle'></i>
                                A parent account will be created with:
                                <ul class="mb-0 mt-2">
                                    <li>Email: Same as student's email</li>
                                    <li>Password: Student's ID (can be changed later)</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Existing Parent Account Section -->
                        <div id="existingParentSection" style="display: none;">
                            <div class="mb-3">
                                <label for="existingParentEmail" class="form-label">Parent's Email</label>
                                <input type="email" class="form-control" id="existingParentEmail" name="existingParentEmail" placeholder="Enter parent's registered email">
                                <div class="form-text">Enter the email address used for parent's existing account</div>
                            </div>
                        </div>

                        <!-- Parent Details -->
                        <div class="mb-3">
                            <label for="parentName" class="form-label">Parent's Full Name</label>
                            <input type="text" class="form-control" id="parentName" name="parentName" required>
                        </div>

                        <div class="mb-3">
                            <label for="parentPhone" class="form-label">Parent's Phone</label>
                            <input type="tel" class="form-control" id="parentPhone" name="parentPhone" required>
                        </div>

                        <div class="mb-3">
                            <label for="parentRelation" class="form-label">Relationship to Student</label>
                            <select class="form-select" id="parentRelation" name="parentRelation" required>
                                <option value="">Select Relationship</option>
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Other">Other</option>
                            </select>
                        </div>

                        <div class="alert alert-warning">
                            <i class='bx bx-lock-alt'></i>
                            Parent portal access will be automatically set up. Login credentials will be shown after registration.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" onclick="backToGuardianInfo()">
                        <div><i class='bx bxs-chevrons-left'></i><span>Back</span></div>
                    </button>
                    <button type="button" class="btn btn-primary" id="parent-info-btn">
                        <div><span>Complete Registration</span></div>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal" id="registrationSuccessModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class='bx bx-check-circle'></i>
                    Registration Successful
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <i class='bx bx-check-circle text-success' style="font-size: 64px;"></i>
                    <h4 class="mt-3">Student Registration Complete!</h4>
                </div>

                <div class="student-info mb-4">
                    <h5>Student Details</h5>
                    <p class="mb-1">Name: <span id="successStudentName"></span></p>
                    <p class="mb-1">ID: <span id="successStudentId"></span></p>
                    <p class="mb-0">Class: <span id="successStudentClass"></span></p>
                </div>

                <div class="parent-portal-info">
                    <h5>Parent Portal Access</h5>
                    <div class="alert alert-info">
                        <p class="mb-1"><strong>Login Credentials:</strong></p>
                        <p class="mb-1">Email: <span id="successParentEmail"></span></p>
                        <p class="mb-0">Password: <span id="successParentPassword"></span></p>
                    </div>
                    <p class="text-muted small">
                        <i class='bx bx-info-circle'></i>
                        Please provide these credentials to the parent. They should change their password after first login.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="printRegistrationDetails()">
                    <i class='bx bx-printer'></i>
                    Print Details
                </button>
            </div>
        </div>
    </div>
</div>
