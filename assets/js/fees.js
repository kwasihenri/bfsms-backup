// Fees Management JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Initialize the fees system
    initializeFeesSystem();
    
    // Set current date for payment date
    document.getElementById('paymentDate').value = new Date().toISOString().split('T')[0];
});

// Initialize the fees system
function initializeFeesSystem() {
    loadClasses();
    loadStudents();
    loadInsights();
    
    // Add event listeners
    document.getElementById('classSelect').addEventListener('change', loadSections);
    document.getElementById('viewClassSelect').addEventListener('change', loadViewSections);
    document.getElementById('paymentStudentSelect').addEventListener('change', loadStudentFeeSummary);
    
    // Form submissions
    document.getElementById('setFeesForm').addEventListener('submit', handleSetFees);
    document.getElementById('recordPaymentForm').addEventListener('submit', handleRecordPayment);
}

// Load classes for dropdowns
function loadClasses() {
    fetch('../assets/getClasses.php')
        .then(response => response.json())
        .then(data => {
            const classSelects = ['classSelect', 'viewClassSelect', 'reportClassSelect'];
            classSelects.forEach(selectId => {
                const select = document.getElementById(selectId);
                if (select) {
                    select.innerHTML = '<option value="">Select Class</option>';
                    data.forEach(classItem => {
                        const option = document.createElement('option');
                        option.value = classItem.class;
                        option.textContent = classItem.class;
                        select.appendChild(option);
                    });
                }
            });
        })
        .catch(error => console.error('Error loading classes:', error));
}

// Load sections based on selected class
function loadSections() {
    const classValue = document.getElementById('classSelect').value;
    const sectionSelect = document.getElementById('sectionSelect');
    
    if (!classValue) {
        sectionSelect.innerHTML = '<option value="">Select Section</option>';
        return;
    }
    
    fetch(`../assets/getSections.php?class=${classValue}`)
        .then(response => response.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">Select Section</option>';
            data.forEach(section => {
                const option = document.createElement('option');
                option.value = section.section;
                option.textContent = section.section;
                sectionSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading sections:', error));
}

// Load sections for view tab
function loadViewSections() {
    const classValue = document.getElementById('viewClassSelect').value;
    const sectionSelect = document.getElementById('viewSectionSelect');
    
    if (!classValue) {
        sectionSelect.innerHTML = '<option value="">All Sections</option>';
        return;
    }
    
    fetch(`../assets/getSections.php?class=${classValue}`)
        .then(response => response.json())
        .then(data => {
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            data.forEach(section => {
                const option = document.createElement('option');
                option.value = section.section;
                option.textContent = section.section;
                sectionSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading sections:', error));
}

// Load students for payment recording
function loadStudents() {
    fetch('../assets/getStudents.php')
    .then(response => response.json())
    .then(data => {
            const studentSelect = document.getElementById('paymentStudentSelect');
            studentSelect.innerHTML = '<option value="">Select Student</option>';
            data.forEach(student => {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.fname} ${student.lname} (${student.id}) - ${student.class} ${student.section}`;
                studentSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading students:', error));
}

// Handle set fees form submission
function handleSetFees(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('../assets/setFees.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Fee set successfully!', 'success');
            event.target.reset();
            loadExistingFees();
        } else {
            showToast(data.message || 'Error setting fee', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error setting fee', 'error');
    });
}

// Load existing fees
function loadExistingFees() {
    fetch('../assets/getExistingFees.php')
    .then(response => response.json())
    .then(data => {
            const tbody = document.getElementById('existingFeesBody');
            tbody.innerHTML = '';
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center">No fees set yet</td></tr>';
        } else {
                data.forEach(fee => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>Term ${fee.term}</td>
                        <td>${fee.class}</td>
                        <td>${fee.section}</td>
                        <td>₹${fee.fee_amount}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" onclick="editFee(${fee.id})">
                                <i class='bx bx-edit'></i> Edit
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteFee(${fee.id})">
                                <i class='bx bx-trash'></i> Delete
                            </button>
                </td>
                    `;
                    tbody.appendChild(row);
                });
            }
            
            document.getElementById('existingFeesCard').style.display = 'block';
        })
        .catch(error => console.error('Error loading existing fees:', error));
}

// Load fee records
function loadFeeRecords() {
    const term = document.getElementById('viewTermSelect').value;
    const classValue = document.getElementById('viewClassSelect').value;
    const section = document.getElementById('viewSectionSelect').value;
    const status = document.getElementById('viewStatusSelect').value;
    
    const params = new URLSearchParams();
    if (term) params.append('term', term);
    if (classValue) params.append('class', classValue);
    if (section) params.append('section', section);
    if (status) params.append('status', status);
    
    fetch(`../assets/getFeeRecords.php?${params}`)
    .then(response => response.json())
    .then(data => {
            const tbody = document.getElementById('feeRecordsBody');
            tbody.innerHTML = '';
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="10" class="text-center">No records found</td></tr>';
            } else {
                data.forEach(record => {
                    const statusBadge = getStatusBadge(record.status);
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${record.student_id}</td>
                        <td>${record.student_name}</td>
                        <td>${record.class}</td>
                        <td>${record.section}</td>
                        <td>Term ${record.term}</td>
                        <td>₹${record.total_fee}</td>
                        <td>₹${record.paid_amount}</td>
                        <td>₹${record.balance}</td>
                        <td>${statusBadge}</td>
                        <td>${record.payment_date || '-'}</td>
                    `;
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error loading fee records:', error));
}

// Get status badge HTML
function getStatusBadge(status) {
    const badges = {
        'paid': '<span class="badge bg-success">Fully Paid</span>',
        'partial': '<span class="badge bg-warning">Partially Paid</span>',
        'unpaid': '<span class="badge bg-danger">Unpaid</span>'
    };
    return badges[status] || '<span class="badge bg-secondary">Unknown</span>';
}

// Handle record payment form submission
function handleRecordPayment(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    
    fetch('../assets/recordPayment.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showToast('Payment recorded successfully!', 'success');
            event.target.reset();
            document.getElementById('paymentDate').value = new Date().toISOString().split('T')[0];
            loadStudentFeeSummary();
        } else {
            showToast(data.message || 'Error recording payment', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('Error recording payment', 'error');
    });
}

// Load student fee summary
function loadStudentFeeSummary() {
    const studentId = document.getElementById('paymentStudentSelect').value;
    const term = document.getElementById('paymentTermSelect').value;
    
    if (!studentId || !term) {
        document.getElementById('studentFeeSummary').style.display = 'none';
        return;
    }
    
    fetch(`../assets/getStudentFeeSummary.php?student_id=${studentId}&term=${term}`)
        .then(response => response.json())
        .then(data => {
            const summaryContent = document.getElementById('feeSummaryContent');
            summaryContent.innerHTML = `
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <h5>Total Fee</h5>
                            <h3>₹${data.total_fee || 0}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <h5>Paid Amount</h5>
                            <h3>₹${data.paid_amount || 0}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <h5>Balance</h5>
                            <h3>₹${data.balance || 0}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <h5>Status</h5>
                            <h3>${data.status || 'Unknown'}</h3>
                        </div>
                    </div>
                </div>
            `;
            document.getElementById('studentFeeSummary').style.display = 'block';
        })
        .catch(error => console.error('Error loading student fee summary:', error));
}

// Load insights
function loadInsights() {
    fetch('../assets/getFeesInsights.php')
        .then(response => response.json())
        .then(data => {
            // Update summary cards
            document.getElementById('totalRevenue').textContent = `₹${data.total_revenue || 0}`;
            document.getElementById('paidStudents').textContent = data.fully_paid || 0;
            document.getElementById('partialStudents').textContent = data.partially_paid || 0;
            document.getElementById('unpaidStudents').textContent = data.unpaid || 0;
            
            // Create charts
            createPaymentStatusChart(data.payment_status);
            createRevenueChart(data.monthly_revenue);
        })
        .catch(error => console.error('Error loading insights:', error));
}

// Create payment status chart
function createPaymentStatusChart(data) {
    const ctx = document.getElementById('paymentStatusChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Fully Paid', 'Partially Paid', 'Unpaid'],
            datasets: [{
                data: [data.fully_paid || 0, data.partially_paid || 0, data.unpaid || 0],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
}

// Create revenue chart
function createRevenueChart(data) {
    const ctx = document.getElementById('revenueChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: data.labels || [],
            datasets: [{
                label: 'Monthly Revenue',
                data: data.values || [],
                borderColor: '#007bff',
                backgroundColor: 'rgba(0, 123, 255, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
}

// Generate detailed report
function generateReport() {
    const term = document.getElementById('reportTermSelect').value;
    const classValue = document.getElementById('reportClassSelect').value;
    
    const params = new URLSearchParams();
    if (term) params.append('term', term);
    if (classValue) params.append('class', classValue);
    
    fetch(`../assets/generateFeeReport.php?${params}`)
        .then(response => response.json())
        .then(data => {
            const tbody = document.getElementById('detailedReportBody');
            tbody.innerHTML = '';
            
            if (data.length === 0) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center">No data available</td></tr>';
            } else {
                data.forEach(report => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${report.class}</td>
                        <td>${report.section}</td>
                        <td>${report.total_students}</td>
                        <td>${report.fully_paid}</td>
                        <td>${report.partially_paid}</td>
                        <td>${report.unpaid}</td>
                        <td>${report.collection_rate}%</td>
                    `;
                    tbody.appendChild(row);
                });
            }
        })
        .catch(error => console.error('Error generating report:', error));
}

// Export fee records
function exportFeeRecords() {
    const term = document.getElementById('viewTermSelect').value;
    const classValue = document.getElementById('viewClassSelect').value;
    const section = document.getElementById('viewSectionSelect').value;
    const status = document.getElementById('viewStatusSelect').value;
    
    const params = new URLSearchParams();
    if (term) params.append('term', term);
    if (classValue) params.append('class', classValue);
    if (section) params.append('section', section);
    if (status) params.append('status', status);
    params.append('export', '1');
    
    window.open(`../assets/exportFeeRecords.php?${params}`, '_blank');
}

// Edit fee
function editFee(feeId) {
    // Implementation for editing fee
    showToast('Edit functionality coming soon!', 'info');
}

// Delete fee
function deleteFee(feeId) {
    if (confirm('Are you sure you want to delete this fee?')) {
        fetch('../assets/deleteFee.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ fee_id: feeId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showToast('Fee deleted successfully!', 'success');
                loadExistingFees();
            } else {
                showToast(data.message || 'Error deleting fee', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showToast('Error deleting fee', 'error');
        });
    }
}

// Show toast notification
function showToast(message, type) {
    // Create toast element
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    // Add to page
    document.body.appendChild(toast);
    
    // Show toast
    const bsToast = new bootstrap.Toast(toast);
    bsToast.show();
    
    // Remove from DOM after hiding
    toast.addEventListener('hidden.bs.toast', () => {
        document.body.removeChild(toast);
    });
}