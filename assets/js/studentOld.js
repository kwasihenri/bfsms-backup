// Form Navigation Functions
function backToStudentDetail() {
    $('#personalInformationModal').modal('hide');
    setTimeout(() => {
        $('#addTeacherModal').modal('show');
    }, 500);
}

function backToAddressDetail() {
    $('#guardian_information').modal('hide');
    setTimeout(() => {
        $('#personalInformationModal').modal('show');
    }, 500);
}

function showParentPortal() {
    const guardianForm = document.getElementById('guradian-form');
    if (!guardianForm.checkValidity()) {
        guardianForm.classList.add('was-validated');
        return;
    }

    $('#guardian_information').modal('hide');
    setTimeout(() => {
        $('#parentPortalModal').modal('show');
    }, 500);
}

function backToGuardianInfo() {
    $('#parentPortalModal').modal('hide');
    setTimeout(() => {
        $('#guardian_information').modal('show');
    }, 500);
}

// Form Validation and Progression
document.addEventListener('DOMContentLoaded', function() {
    // General Info Form
    const generalInfoBtn = document.getElementById('general-info-btn');
    if (generalInfoBtn) {
        generalInfoBtn.addEventListener('click', function() {
            const generalForm = document.getElementById('general-form');
            if (generalForm.checkValidity()) {
                $('#addTeacherModal').modal('hide');
                setTimeout(() => {
                    $('#personalInformationModal').modal('show');
                }, 500);
            } else {
                generalForm.classList.add('was-validated');
            }
        });
    }

    // Personal Info Form
    const personalInfoBtn = document.getElementById('personal-info-btn');
    if (personalInfoBtn) {
        personalInfoBtn.addEventListener('click', function() {
            const personalForm = document.getElementById('personal-form');
            if (personalForm.checkValidity()) {
                $('#personalInformationModal').modal('hide');
                setTimeout(() => {
                    $('#guardian_information').modal('show');
                }, 500);
            } else {
                personalForm.classList.add('was-validated');
            }
        });
    }

    // Parent Account Type Toggle
    $('input[name="parentAccountType"]').change(function() {
        if ($(this).val() === 'new') {
            $('#newParentSection').show();
            $('#existingParentSection').hide();
            $('#existingParentEmail').prop('required', false);
        } else {
            $('#newParentSection').hide();
            $('#existingParentSection').show();
            $('#existingParentEmail').prop('required', true);
        }
    });

    // Complete Registration Button
    $('#complete-registration-btn').click(function(e) {
        e.preventDefault();
        const parentForm = document.getElementById('parent-portal-form');
        
        if (!parentForm.checkValidity()) {
            parentForm.classList.add('was-validated');
            return;
        }

        // Collect all form data
        const formData = {
            student: {
                fname: $('#fname').val(),
                lname: $('#lname').val(),
                father: $('#father').val(),
                dob: $('#dob').val(),
                gender: $('#gender').val(),
                class: $('#class').val(),
                section: $('#section').val(),
                phone: $('#phone').val(),
                email: $('#email').val(),
                address: $('#address').val(),
                city: $('#city').val(),
                zip: $('#zip').val(),
                state: $('#state').val()
            },
            guardian: {
                name: $('#guardian').val(),
                phone: $('#gphone').val(),
                address: $('#gaddress').val(),
                city: $('#gcity').val(),
                zip: $('#gzip').val(),
                relation: $('#relation').val()
            },
            parent: {
                accountType: $('input[name="parentAccountType"]:checked').val(),
                email: $('#existingParentEmail').val() || $('#email').val(),
                name: $('#parentName').val(),
                phone: $('#parentPhone').val(),
                relation: $('#parentRelation').val()
            }
        };

        // Show loading state
        const button = $(this);
        const originalText = button.html();
        button.html('<i class="bx bx-loader-alt bx-spin"></i> Processing...').prop('disabled', true);

        // Submit data
        $.ajax({
            url: 'student_registration_handler.php',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(formData),
            success: function(response) {
                if (response.success) {
                    // Hide parent portal modal
                    $('#parentPortalModal').modal('hide');

                    // Fill success modal with details
                    $('#successStudentName').text(formData.student.fname + ' ' + formData.student.lname);
                    $('#successStudentId').text(response.data.student.id);
                    $('#successStudentClass').text(formData.student.class + '-' + formData.student.section);
                    $('#successParentEmail').text(response.data.parent.email);
                    $('#successParentPassword').text(response.data.parent.initialPassword);

                    // Show success modal
                    $('#registrationSuccessModal').modal('show');

                    // Reset all forms
                    $('#general-form')[0].reset();
                    $('#personal-form')[0].reset();
                    $('#guradian-form')[0].reset();
                    $('#parent-portal-form')[0].reset();
                } else {
                    alert('Registration failed: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
                alert('An error occurred during registration. Please try again.');
            },
            complete: function() {
                // Reset button state
                button.html(originalText).prop('disabled', false);
            }
        });
    });
});

// Print Registration Details
function printRegistrationDetails() {
    const printWindow = window.open('', '_blank');
    const content = $('#registrationSuccessModal .modal-body').html();
    
    printWindow.document.write(`
        <html>
            <head>
                <title>Registration Details</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; }
                    .alert { padding: 15px; margin-bottom: 20px; border: 1px solid #ccc; border-radius: 4px; }
                    .text-muted { color: #666; }
                    .small { font-size: 85%; }
                </style>
            </head>
            <body>
                <h2>Student Registration Details</h2>
                ${content}
            </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.print();
}