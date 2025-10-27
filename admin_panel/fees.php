<?php include('partials/_header.php') ?>
<?php include('partials/_sidebar.php') ?>
<input type="hidden" value="1" id="checkFileName">

<!-- Custom Fees Styling -->
<link rel="stylesheet" href="fees-style.css">

<!-- Main Content -->
<div class="content">
    <!-- Navbar -->
    <?php include("partials/_navbar.php"); ?>
    <!-- End of Navbar -->
    <main>
        <div class="header">
            <div class="left">
                <h1>Fees Management</h1>
                <ul class="breadcrumb">
                    <li><a>Financial Management</a></li>
                </ul>
            </div>
        </div>

        <!-- Fees Management Tabs -->
        <div class="bottom-data">
            <div class="orders">
                <div class="header">
                    <i class='bx bx-money-withdraw'></i>
                    <h3>Fees Management System</h3>
                </div>
                <div class="tabheads">
                    <button class="tabhead active" id="setTabHead">
                        <i class='bx bx-cog'></i> Set Fees
                    </button>
                    <button class="tabhead" id="viewTabHead">
                        <i class='bx bx-show'></i> View Fee Payments
                    </button>
                    <button class="tabhead" id="recordTabHead">
                        <i class='bx bx-plus-circle'></i> Record Payment
                    </button>
                    <button class="tabhead" id="insightsTabHead">
                        <i class='bx bx-bar-chart'></i> Fee Summary/Insights
                    </button>
                    <!--  -->
                </div>
                <div class="tabcontents">
                    <div class="tabcontent setFees active" id="setFeesContent" style="display: block;">
                        <div class="set-fees-actions">
                            <button class="btn btn-primary" onclick="openAddFeeModal()">
                                <i class='bx bx-plus'></i> Add New Fee
                            </button>
                            <button class="btn btn-secondary" onclick="loadExistingFees()">
                                <i class='bx bx-refresh'></i> Refresh List
                            </button>
                        </div>

                        <div class="existingFees">
                            <h4><i class='bx bx-list-ul'></i> Existing Fee Structure</h4>
                            <div class="loading" style="display: none;">
                                <span>Loading existing fees...</span>
                            </div>
                            <div class="empty-state" style="display: none;">
                                <i class='bx bx-info-circle'></i>
                                <h3>No Fees Set</h3>
                                <p>Set fees for classes and sections to get started</p>
                            </div>
                            <table style="display: none;" id="existingFeesTable">
                                <thead>
                                    <tr>
                                        <th>Term</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Fee Amount</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="existingFeesTableBody">
                                    <!-- Data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tabcontent viewFees" id="viewFeesContent" style="display: none;">
                            <div class="viewFilterBox">
                                <form action="#" id="viewPaymentsFilterForm">
                                    <label for="termSelectForViewPayments">
                                        <span>Term</span>
                                        <select id="termSelectForView" name="term">
                                            <option value="all">All Terms</option>
                                            <option value="1">Term 1</option>
                                            <option value="2">Term 2</option>
                                            <option value="3">Term 3</option>
                                        </select>
                                    </label>
                                    <label for="classSelectForViewPayments">
                                        <span>Class</span>
                                        <select id="classSelectForView" name="class">
                                            <option value="all">All Classes</option>
                                            <?php include('partials/select_classes.php'); ?>
                                        </select>
                                    </label>
                                    <label for="sectionSelectForViewPayments">
                                        <span>Section</span>
                                        <select id="sectionSelectForView" name="section">
                                            <option value="all">All Sections</option>
                                            <option value="A">Section A</option>
                                            <option value="B">Section B</option>
                                            <option value="C">Section C</option>
                                        </select>
                                    </label>
                                    <button type="button" class="btn btn-primary" onclick="loadFeePayments()">
                                        <i class='bx bx-search'></i> Filter
                                    </button>
                                </form>
                            </div>
                        <div class="loading" style="display: none;">
                            <span>Loading fee records...</span>
                        </div>
                        <div class="empty-state" style="display: none;">
                            <i class='bx bx-search'></i>
                            <h3>No Records Found</h3>
                            <p>Try adjusting your filters or set some fees first</p>
                        </div>
                            <table id="feePaymentsTable" style="display: none;">
                                <thead>
                                    <tr>
                                        <th>Student ID</th>
                                        <th>Student Name</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Term</th>
                                        <th>Total Fee</th>
                                        <th>Paid Amount</th>
                                        <th>Balance</th>
                                        <th>Status</th>
                                        <th>Last Payment</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="feePaymentsBody">
                                    <!-- Data will be loaded here -->
                                </tbody>
                            </table>
                    </div>
                    <div class="tabcontent recordPayment" id="recordPaymentContent" style="display: none;">
                        <div class="studentPickerBox">
                            <form action="#" id="studentSelectorForm">
                                <select id="classSelectForStudent" name="class" required>
                                    <option value="all">All Classes</option>
                                    <?php include('partials/select_classes.php'); ?>
                                </select>
                                <select id="sectionSelectForStudent" name="section" required>
                                    <option value="all">All Sections</option>
                                    <option value="A">Section A</option>
                                    <option value="B">Section B</option>
                                    <option value="C">Section C</option>
                                </select>
                                <input type="text" placeholder="Search student by name or ID" id="searchTermForStudent" name="search">
                                <button type="button" class="btn btn-primary" onclick="searchStudents()">
                                    <i class='bx bx-search'></i> Find Student
                                </button>
                            </form>
                            <div class="studentListFromSearch" id="studentListFromSearchBox" style="display: none;">
                                <div class="loading" style="display: none;">
                                    <span>Searching students...</span>
                                </div>
                                <div class="empty-state" style="display: none;">
                                    <i class='bx bx-user-x'></i>
                                    <h3>No Students Found</h3>
                                    <p>Try adjusting your search criteria</p>
                                </div>
                                <!-- load students here -->
                            </div>
                        </div>

                            <form action="#" id="recordPaymentForm" style="display: none;">
                                <div class="studentInfoBox">
                                    <h4><i class='bx bx-user'></i> Student Information</h4>
                                    <div class="student-details">
                                        <p class="student-name"><strong>Name:</strong> <span id="selectedStudentName">-</span></p>
                                        <p class="student-id"><strong>ID:</strong> <span id="selectedStudentId">-</span></p>
                                        <p class="student-class"><strong>Class:</strong> <span id="selectedStudentClass">-</span></p>
                                        <p class="student-section"><strong>Section:</strong> <span id="selectedStudentSection">-</span></p>
                                        <p class="amount-left"><strong>Balance:</strong> <span id="selectedStudentBalance">GHS 0</span></p>
                                    </div>
                                </div>
                                
                                <div class="payment-form">
                                    <h4><i class='bx bx-credit-card'></i> Payment Details</h4>
                                    
                                    <div class="form-row">
                                        <label for="termForPayment">
                                            <span>Term</span>
                                            <select id="termForPayment" name="term" required>
                                                <option value="">Select Term</option>
                                                <option value="1">Term 1</option>
                                                <option value="2">Term 2</option>
                                                <option value="3">Term 3</option>
                                            </select>
                                        </label>
                                        
                                        <label for="amountForPayment">
                                            <span>Payment Amount (GHS)</span>
                                            <input type="number" id="amountForPayment" name="amount" placeholder="Enter payment amount" required>
                                        </label>
                                    </div>
                                    
                                    <div class="form-row">
                                        <label for="dateForPayment">
                                            <span>Payment Date</span>
                                            <input type="date" id="dateForPayment" name="date" required>
                                        </label>
                                        
                                        <label for="paymentMethod">
                                            <span>Payment Method</span>
                                            <select id="paymentMethod" name="method">
                                                <option value="cash">Cash</option>
                                                <option value="cheque">Cheque</option>
                                                <option value="bank_transfer">Bank Transfer</option>
                                                <option value="online">Online Payment</option>
                                            </select>
                                        </label>
                                    </div>
                                    
                                    <label for="paymentNotes">
                                        <span>Notes (Optional)</span>
                                        <textarea id="paymentNotes" name="notes" placeholder="Enter any additional notes..." rows="3"></textarea>
                                    </label>
                                    
                                    <input type="hidden" id="studentIdForPayment" name="student_id">
                                    
                                    <button type="button" class="btn btn-primary" onclick="submitPayment()">
                                        <i class='bx bx-save'></i> Record Payment
                                    </button>
                                </div>
                            </form>
                    </div>
                    <div class="tabcontent insightsBox" id="insightsContent" style="display: none;">
                        <div class="insights-header">
                            <h3><i class='bx bx-bar-chart'></i> Fee Insights & Analytics</h3>
                            <button class="btn btn-primary" onclick="loadInsights()">
                                <i class='bx bx-refresh'></i> Refresh Insights
                            </button>
                        </div>
                        
                        <div class="loading" style="display: none;">
                            <span>Loading insights...</span>
                        </div>

                        <!-- Summary Cards -->
                        <div class="insights-summary" style="display: none;">
                            <!-- Basic Statistics -->
                            <div class="summary-section">
                                <h4><i class='bx bx-bar-chart'></i> Basic Statistics</h4>
                                <div class="insight-cards">
                                    <div class="insight-card students">
                                        <i class='bx bx-user icon'></i>
                                        <h3 id="totalStudents">0</h3>
                                        <p>Total Students</p>
                                    </div>
                                    <div class="insight-card revenue">
                                        <i class='bx bx-money icon'></i>
                                        <h3 id="totalRevenue">GHS 0</h3>
                                        <p>Total Revenue</p>
                                    </div>
                                    <div class="insight-card collected">
                                        <i class='bx bx-check-circle icon'></i>
                                        <h3 id="totalCollected">GHS 0</h3>
                                        <p>Total Collected</p>
                                    </div>
                                    <div class="insight-card outstanding">
                                        <i class='bx bx-time icon'></i>
                                        <h3 id="totalOutstanding">GHS 0</h3>
                                        <p>Outstanding</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Payment Status -->
                            <div class="summary-section">
                                <h4><i class='bx bx-credit-card'></i> Payment Status</h4>
                                <div class="insight-cards">
                                    <div class="insight-card paid">
                                        <i class='bx bx-check-circle icon'></i>
                                        <h3 id="fullyPaid">0</h3>
                                        <p>Fully Paid</p>
                                    </div>
                                    <div class="insight-card partial">
                                        <i class='bx bx-time icon'></i>
                                        <h3 id="partiallyPaid">0</h3>
                                        <p>Partially Paid</p>
                                    </div>
                                    <div class="insight-card unpaid">
                                        <i class='bx bx-x-circle icon'></i>
                                        <h3 id="unpaid">0</h3>
                                        <p>Unpaid</p>
                                    </div>
                                    <div class="insight-card overpaid">
                                        <i class='bx bx-plus-circle icon'></i>
                                        <h3 id="overpaid">0</h3>
                                        <p>Over-Paid</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Charts Section -->
                        <div class="charts-section" style="display: none;">
                            <div class="chart-container">
                                <h4><i class='bx bx-trending-up'></i> Monthly Revenue Trend</h4>
                                <canvas id="monthlyChart" width="400" height="200"></canvas>
                            </div>
                            <div class="chart-container">
                                <h4><i class='bx bx-pie-chart'></i> Payment Status Distribution</h4>
                                <canvas id="statusChart" width="400" height="200"></canvas>
                            </div>
                        </div>

                        <!-- Detailed Reports -->
                        <div class="reports-section" style="display: none;">
                            <!-- Class Performance Table -->
                            <div class="report-section">
                                <h4><i class='bx bx-table'></i> Class Performance</h4>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Class & Section</th>
                                                <th>Students</th>
                                                <th>Total Fees</th>
                                                <th>Total Paid</th>
                                                <th>Outstanding</th>
                                                <th>Collection Rate</th>
                                            </tr>
                                        </thead>
                                        <tbody id="classPerformanceTableBody">
                                            <tr>
                                                <td colspan="6" class="text-center">Loading...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            
                            <!-- Recent Payments Table -->
                            <div class="report-section">
                                <h4><i class='bx bx-history'></i> Recent Payments</h4>
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                            <tr>
                                                <th>Student Name</th>
                                                <th>Class & Section</th>
                                                <th>Term</th>
                                                <th>Amount Paid</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody id="recentPaymentsTableBody">
                                            <tr>
                                                <td colspan="5" class="text-center">Loading...</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <table id="detailedReportTable" style="display: none;">
                                <thead>
                                    <tr>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Total Students</th>
                                        <th>Fully Paid</th>
                                        <th>Partially Paid</th>
                                        <th>Unpaid</th>
                                        <th>Collection Rate</th>
                                    </tr>
                                </thead>
                                <tbody id="detailedReportBody">
                                    <!-- Report data will be loaded here -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>  
    </main>
</div>

<!-- Add Fee Modal -->
<div class="modal-overlay" id="addFeeModal" style="display: none;">
    <div class="modal-container">
        <div class="modal-header">
            <h3><i class='bx bx-plus-circle'></i> Add New Fee</h3>
            <button class="modal-close" onclick="closeAddFeeModal()">
                <i class='bx bx-x'></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="addFeeForm">
                <div class="form-row">
                    <label for="modalTermSelect">
                        <span>Term</span>
                        <select id="modalTermSelect" name="term" required>
                            <option value="">Select Term</option>
                            <option value="1">Term 1</option>
                            <option value="2">Term 2</option>
                            <option value="3">Term 3</option>
                        </select>
                    </label>
                    <label for="modalClassSelect">
                        <span>Class</span>
                        <select id="modalClassSelect" name="class" required>
                            <option value="">Select Class</option>
                            <?php include('partials/select_classes.php'); ?>
                        </select>
                    </label>
                </div>
                <div class="form-row">
                    <label for="modalSectionSelect">
                        <span>Section</span>
                        <select id="modalSectionSelect" name="section" required>
                            <option value="">Select Section</option>
                            <option value="A">A</option>
                            <option value="B">B</option>
                            <option value="C">C</option>
                        </select>
                    </label>
                    <label for="modalFeeAmount">
                        <span>Fee Amount (GHS)</span>
                        <input type="number" id="modalFeeAmount" name="fee_amount" placeholder="Enter fee amount" required>
                    </label>
                </div>
                <div class="form-row">
                    <label for="modalDescription">
                        <span>Description (Optional)</span>
                        <textarea id="modalDescription" name="description" placeholder="Enter any additional notes about this fee..." rows="3"></textarea>
                    </label>
                </div>
            </form>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" onclick="closeAddFeeModal()">
                <i class='bx bx-x'></i> Cancel
            </button>
            <button type="button" class="btn btn-primary" onclick="submitAddFee()">
                <i class='bx bx-save'></i> Add Fee
            </button>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Tab Switching JavaScrit
    document.addEventListener('DOMContentLoaded', function() {

        // viewTabHead, recordTabHead, insightsTabHead setTabHead
        const viewTabHead = document.getElementById('viewTabHead');
        const recordTabHead = document.getElementById('recordTabHead');
        const insightsTabHead = document.getElementById('insightsTabHead');
        const setTabHead = document.getElementById('setTabHead');

        const setFeesContent = document.getElementById('setFeesContent');
        const viewFeesContent = document.getElementById('viewFeesContent');
        const recordPaymentContent = document.getElementById('recordPaymentContent');
        const insightsContent = document.getElementById('insightsContent');

        setTabHead.addEventListener('click', function() {
            setTabHead.classList.add('active');
            viewTabHead.classList.remove('active');
            recordTabHead.classList.remove('active');
            insightsTabHead.classList.remove('active');

            // load the setFeesContent
            setFeesContent.style.display = 'block';
            viewFeesContent.style.display = 'none';
            recordPaymentContent.style.display = 'none';
            insightsContent.style.display = 'none';
        });
        viewTabHead.addEventListener('click', function() {
            viewTabHead.classList.add('active');
            recordTabHead.classList.remove('active');
            insightsTabHead.classList.remove('active');
            setTabHead.classList.remove('active');

            // load the viewFeesContent
            viewFeesContent.style.display = 'block';
            setFeesContent.style.display = 'none';
            recordPaymentContent.style.display = 'none';
            insightsContent.style.display = 'none';
        })
        recordTabHead.addEventListener('click', function() {
            recordTabHead.classList.add('active');
            viewTabHead.classList.remove('active');
            insightsTabHead.classList.remove('active');
            setTabHead.classList.remove('active');

            // load the recordPaymentContent
            recordPaymentContent.style.display = 'block';
            viewFeesContent.style.display = 'none';
            setFeesContent.style.display = 'none';
            insightsContent.style.display = 'none';
        });
        insightsTabHead.addEventListener('click', function() {
            insightsTabHead.classList.add('active');
            viewTabHead.classList.remove('active');
            recordTabHead.classList.remove('active');
            setTabHead.classList.remove('active');

            // load the insightsContent
            insightsContent.style.display = 'block';
            viewFeesContent.style.display = 'none';
            recordPaymentContent.style.display = 'none';
            setFeesContent.style.display = 'none';
            
            // Load insights data
            loadInsights();
        });
    });
    document.addEventListener('DOMContentLoaded', function() {
        //intercept set form
        //validate and update













    });

    // Modal Functions
    function openAddFeeModal() {
        const modal = document.getElementById('addFeeModal');
        modal.style.display = 'flex';
        document.body.style.overflow = 'hidden';
        
        // Add animation
        setTimeout(() => {
            modal.classList.add('show');
        }, 10);
        
        // Focus first input
        setTimeout(() => {
            document.getElementById('modalTermSelect').focus();
        }, 100);
    }

    function closeAddFeeModal() {
        const modal = document.getElementById('addFeeModal');
        modal.classList.remove('show');
        
        setTimeout(() => {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
        }, 300);
        
        // Reset form
        document.getElementById('addFeeForm').reset();
    }

    function submitAddFee() {
        const form = document.getElementById('addFeeForm');
        const formData = new FormData(form);
        
        // Validate form
        // if (!form.checkValidity()) {
        //     form.reportValidity();
        //     return;
        // }
        
        // Show loading state
        const submitBtn = document.querySelector('[onclick="submitAddFee()"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Adding Fee...';
        submitBtn.disabled = true;
        // AJAX call to backend handler using jQuery
        $.ajax({
            url: 'all_fees_backend_handler.php?action=setFees',
            type: 'POST',
            data: $("#addFeeForm").serialize(),
            success: function(response) {
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                data=JSON.parse(response);
                if (data.success) {
                    // Show success message
                    showToast(data.message, 'success');
                    
                    // Close modal
                    // closeAddFeeModal();
                    
                    // Refresh existing fees list
                    loadExistingFees();
                } else {
                    // Show error message
                    
                    showToast(data.message || 'Error adding fee', 'error');
                }
            },
            error: function(xhr, status, error) {
                // Reset button
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
                
                // Show error message
                showToast('Error connecting to server', 'error');
                console.error('AJAX Error:', xhr.responseText);
            }
        });
    }


    function viewStudentDetails(studentId) {
        // Show student details modal or redirect to student page
        showToast(`Viewing details for student: ${studentId}`, 'info');
        console.log('Viewing student details for:', studentId);
        
        // You can implement a modal here or redirect to student details page
        // For now, just showing a toast notification
    }

    function loadExistingFees() {
        // showToast('Loading existing fees...', 'info');
        $.ajax({
            url: 'all_fees_backend_handler.php?action=getExistingFees',
            type: 'GET',
            dataType: 'json', // This tells jQuery to parse JSON automatically
            success: function(data) {
                console.log('Response data:', data);
                if(data.success){
                    console.log(data.data);
                    $('#existingFeesTableBody').html(data.data);
                    $('#existingFeesTable').show();
                    showToast('Fees loaded successfully!', 'success');
                }else{
                    showToast(data.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                showToast('Error loading existing fees...', 'error');
            }
        });
    }

    // View Fee Payments Functions
    function loadFeePayments() {
        const term = $('#termSelectForView').val();
        const classVal = $('#classSelectForView').val();
        const section = $('#sectionSelectForView').val();
        
        // Show loading state
        $('.loading').show();
        $('#feePaymentsTable').hide();
        $('.empty-state').hide();
        
        $.ajax({
            url: 'all_fees_backend_handler.php?action=getFeePayments',
            type: 'GET',
            dataType: 'json',
            data: {
                term: term,
                class: classVal,
                section: section
            },
            success: function(data) {
                $('.loading').hide();
                
                if (data.success) {
                    if (data.data && data.data.length > 0) {
                        $('#feePaymentsBody').html(data.data);
                        $('#feePaymentsTable').show();
                        showToast('Fee payments loaded successfully!', 'success');
                    } else {
                        $('.empty-state').show();
                    }
                } else {
                    showToast(data.message, 'error');
                    $('.empty-state').show();
                }
            },
            error: function(xhr, status, error) {
                $('.loading').hide();
                showToast('Error loading fee payments', 'error');
                $('.empty-state').show();
            }
        });
    }

    // Record Payment Functions
    function searchStudents() {
        const classVal = $('#classSelectForStudent').val();
        const section = $('#sectionSelectForStudent').val();
        const search = $('#searchTermForStudent').val();
        
        // Show loading state
        $('.loading').show();
        $('#studentListFromSearchBox').show();
        $('.empty-state').hide();
        
        $.ajax({
            url: 'all_fees_backend_handler.php?action=searchStudents',
            type: 'GET',
            dataType: 'json',
            data: {
                class: classVal,
                section: section,
                search: search
            },
            success: function(data) {
                $('.loading').hide();
                
                if (data.success) {
                    if (data.data && data.data.length > 0) {
                        $('#studentListFromSearchBox').html(data.data);
                        showToast('Students found!', 'success');
                    } else {
                        $('.empty-state').show();
                    }
                } else {
                    showToast(data.message, 'error');
                    $('.empty-state').show();
                }
            },
            error: function(xhr, status, error) {
                $('.loading').hide();
                showToast('Error searching students', 'error');
                $('.empty-state').show();
            }
        });
    }

    function selectStudent(studentId, studentName, studentClass, studentSection) {
        // Update student info display
        $('#selectedStudentId').text(studentId);
        $('#selectedStudentName').text(studentName);
        $('#selectedStudentClass').text(studentClass);
        $('#selectedStudentSection').text(studentSection);
        $('#studentIdForPayment').val(studentId);
        
        // Show payment form
        $('#recordPaymentForm').show();
        
        // Load student fee summary
        loadStudentFeeSummary(studentId);
        
        showToast('Student selected: ' + studentName, 'success');
    }

    function loadStudentFeeSummary(studentId) {
        $.ajax({
            url: 'all_fees_backend_handler.php?action=getStudentFeeSummary',
            type: 'GET',
            dataType: 'json',
            data: { student_id: studentId },
            success: function(data) {
                if (data.success) {
                    $('#selectedStudentBalance').text('GHS ' + data.balance);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error loading student fee summary:', error);
            }
        });
    }

    function submitPayment() {
        const form = $('#recordPaymentForm');
        
        // Validate form
        if (!form[0].checkValidity()) {
            form[0].reportValidity();
            return;
        }
        
        // Show loading state
        const submitBtn = $('[onclick="submitPayment()"]');
        const originalText = submitBtn.html();
        submitBtn.html('<i class="bx bx-loader-alt bx-spin"></i> Recording Payment...');
        submitBtn.prop('disabled', true);
        
        $.ajax({
            url: 'all_fees_backend_handler.php?action=recordPayment',
            type: 'POST',
            dataType: 'json',
            data: form.serialize(),
            success: function(data) {
                // Reset button
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
                
                if (data.success) {
                    showToast(data.message, 'success');
                    form[0].reset();
                    $('#recordPaymentForm').hide();
                    loadStudentFeeSummary($('#studentIdForPayment').val());
                } else {
                    showToast(data.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                // Reset button
                submitBtn.html(originalText);
                submitBtn.prop('disabled', false);
                
                showToast('Error recording payment', 'error');
                console.error('AJAX Error:', xhr.responseText);
            }
        });
    }

    // Insights Functions
    function loadInsights() {
        console.log('Loading insights...');
        $('.loading').show();
        $('.insights-summary').hide();
        $('.charts-section').hide();
        $('.reports-section').hide();
        
        $.ajax({
            url: 'all_fees_backend_handler.php?action=getInsights',
            type: 'GET',
            dataType: 'json',
            success: function(data) {
                console.log('Insights response:', data);
                $('.loading').hide();
                
                if (data.success) {
                    const insights = data.data;
                    console.log('Insights data:', insights);
                    
                    // Ensure all data structures exist
                    const basic = insights.basic || {};
                    const status = insights.status || {};
                    const monthly = insights.monthly || { labels: [], values: [] };
                    const classPerformance = insights.class_performance || [];
                    const recentPayments = insights.recent_payments || [];
                    
                    // Update basic summary cards
                    $('#totalStudents').text(basic.total_students || 0);
                    $('#totalRevenue').text('GHS ' + (basic.total_revenue || 0));
                    $('#totalCollected').text('GHS ' + (basic.total_collected || 0));
                    $('#totalOutstanding').text('GHS ' + (basic.total_outstanding || 0));
                    
                    // Update payment status cards
                    $('#fullyPaid').text(status.fully_paid || 0);
                    $('#partiallyPaid').text(status.partially_paid || 0);
                    $('#unpaid').text(status.unpaid || 0);
                    $('#overpaid').text(status.overpaid || 0);
                    
                    // Update monthly revenue chart
                    updateMonthlyChart(monthly);
                    
                    // Update status chart
                    updateStatusChart(status);
                    
                    // Update class performance table
                    updateClassPerformance(classPerformance);
                    
                    // Update recent payments
                    updateRecentPayments(recentPayments);
                    
                    // Show sections
                    console.log('Showing insights sections...');
                    $('.insights-summary').show();
                    $('.charts-section').show();
                    $('.reports-section').show();
                    
                    showToast('Insights loaded successfully!', 'success');
                } else {
                    console.error('Insights error:', data.message);
                    showToast(data.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                $('.loading').hide();
                showToast('Error loading insights', 'error');
            }
        });
    }
    
    function updateMonthlyChart(monthlyData) {
        const ctx = document.getElementById('monthlyChart').getContext('2d');
        
        // Destroy existing chart if it exists
        if (window.monthlyChartInstance) {
            window.monthlyChartInstance.destroy();
        }
        
        window.monthlyChartInstance = new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyData.labels || [],
                datasets: [{
                    label: 'Revenue (GHS)',
                    data: monthlyData.values || [],
                    borderColor: '#1976d2',
                    backgroundColor: 'rgba(25, 118, 210, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'GHS ' + value;
                            }
                        }
                    }
                }
            }
        });
    }
    
    function updateStatusChart(statusData) {
        const ctx = document.getElementById('statusChart').getContext('2d');
        
        // Destroy existing chart if it exists
        if (window.statusChartInstance) {
            window.statusChartInstance.destroy();
        }
        
        const labels = ['Fully Paid', 'Partially Paid', 'Unpaid', 'Over-Paid'];
        const values = [
            parseInt(statusData.fully_paid) || 0,
            parseInt(statusData.partially_paid) || 0,
            parseInt(statusData.unpaid) || 0,
            parseInt(statusData.overpaid) || 0
        ];
        const colors = ['#4CAF50', '#FF9800', '#F44336', '#2196F3'];
        
        window.statusChartInstance = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'bottom'
                    }
                }
            }
        });
    }
    
    function updateClassPerformance(classData) {
        const tableBody = $('#classPerformanceTableBody');
        let tableHtml = '';
        
        if (classData.length > 0) {
            classData.forEach(classItem => {
                tableHtml += `
                <tr>
                    <td>${classItem.class} ${classItem.section}</td>
                    <td>${classItem.total_students}</td>
                    <td>GHS ${classItem.total_fees}</td>
                    <td>GHS ${classItem.total_paid}</td>
                    <td>GHS ${classItem.total_balance}</td>
                    <td>
                        <span class="collection-rate ${classItem.collection_rate >= 80 ? 'good' : classItem.collection_rate >= 50 ? 'average' : 'poor'}">
                            ${classItem.collection_rate}%
                        </span>
                    </td>
                </tr>`;
            });
        } else {
            tableHtml = '<tr><td colspan="6" class="text-center">No class data available</td></tr>';
        }
        
        tableBody.html(tableHtml);
    }
    
    function updateRecentPayments(recentData) {
        const tableBody = $('#recentPaymentsTableBody');
        let tableHtml = '';
        
        if (recentData.length > 0) {
            recentData.forEach(payment => {
                const date = new Date(payment.timestamp).toLocaleDateString();
                tableHtml += `
                <tr>
                    <td>${payment.student_name}</td>
                    <td>${payment.class} ${payment.section}</td>
                    <td>Term ${payment.term}</td>
                    <td>GHS ${payment.paid}</td>
                    <td>${date}</td>
                </tr>`;
            });
        } else {
            tableHtml = '<tr><td colspan="5" class="text-center">No recent payments</td></tr>';
        }
        
        tableBody.html(tableHtml);
    }

    function generateReport() {
        const term = $('#reportTerm').val();
        const classVal = $('#reportClass').val();
        
        $.ajax({
            url: 'all_fees_backend_handler.php?action=generateReport',
            type: 'GET',
            dataType: 'json',
            data: {
                term: term,
                class: classVal
            },
            success: function(data) {
                if (data.success) {
                    $('#detailedReportBody').html(data.data);
                    $('#detailedReportTable').show();
                    showToast('Report generated successfully!', 'success');
                } else {
                    showToast(data.message, 'error');
                }
            },
            error: function(xhr, status, error) {
                showToast('Error generating report', 'error');
            }
        });
    }


    function showToast(message, type) {
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        let iconClass = 'bx-info-circle';
        if (type === 'success') {
            iconClass = 'bx-check-circle';
        } else if (type === 'error') {
            iconClass = 'bx-error-circle';
        } else if (type === 'info') {
            iconClass = 'bx-info-circle';
        }
        
        toast.innerHTML = `
            <div class="toast-content">
                <i class='bx ${iconClass}'></i>
                <span>${message}</span>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        // Show toast
        setTimeout(() => toast.classList.add('show'), 10);
        
        // Remove toast
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => document.body.removeChild(toast), 300);
        }, 3000);
    }

    // Close modal when clicking outside
    document.addEventListener('click', function(e) {
        const modal = document.getElementById('addFeeModal');
        if (e.target === modal) {
            closeAddFeeModal();
        }
    });
    loadExistingFees();

</script>
<?php include("partials/_footer.php"); ?>