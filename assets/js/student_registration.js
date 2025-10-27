// Parent Portal Integration
document.addEventListener('DOMContentLoaded', function() {
    // Handle Guardian Form Next Button
    document.getElementById('guardian-form-btn').addEventListener('click', function(e) {
        e.preventDefault();
        const guardianForm = document.getElementById('guradian-form');
        
        if (guardianForm.checkValidity()) {
            // Hide guardian modal and show parent portal modal
            $('#guardian_information').modal('hide');
            $('#parentPortalModal').modal('show');
        } else {
            guardianForm.classList.add('was-validated');
        }
    });

    // Handle Parent Account Type Toggle
    document.querySelectorAll('input[name="parentAccountType"]').forEach(radio => {
        radio.addEventListener('change', function() {
            const newParentSection = document.getElementById('newParentSection');
            const existingParentSection = document.getElementById('existingParentSection');
            
            if (this.value === 'new') {
                newParentSection.style.display = 'block';
                existingParentSection.style.display = 'none';
                document.getElementById('existingParentEmail').required = false;
            } else {
                newParentSection.style.display = 'none';
                existingParentSection.style.display = 'block';
                document.getElementById('existingParentEmail').required = true;
            }
        });
    });

    // Handle Back Button
    window.backToGuardianInfo = function() {
        $('#parentPortalModal').modal('hide');
        $('#guardian_information').modal('show');
    };

    // Handle Complete Registration Button
    document.getElementById('complete-registration-btn').addEventListener('click', async function(e) {
        e.preventDefault();
        const parentForm = document.getElementById('parent-portal-form');
        
        if (!parentForm.checkValidity()) {
            parentForm.classList.add('was-validated');
            return;
        }

        // Collect all form data
        const formData = {
            student: {
                fname: document.getElementById('fname').value,
                lname: document.getElementById('lname').value,
                father: document.getElementById('father').value,
                dob: document.getElementById('dob').value,
                gender: document.getElementById('gender').value,
                class: document.getElementById('class').value,
                section: document.getElementById('section').value,
                phone: document.getElementById('phone').value,
                email: document.getElementById('email').value,
                address: document.getElementById('address').value,
                city: document.getElementById('city').value,
                zip: document.getElementById('zip').value,
                state: document.getElementById('state').value
            },
            guardian: {
                name: document.getElementById('guardian').value,
                phone: document.getElementById('gphone').value,
                address: document.getElementById('gaddress').value,
                city: document.getElementById('gcity').value,
                zip: document.getElementById('gzip').value,
                relation: document.getElementById('relation').value
            },
            parent: {
                accountType: document.querySelector('input[name="parentAccountType"]:checked').value,
                email: document.getElementById('existingParentEmail')?.value || document.getElementById('email').value,
                name: document.getElementById('parentName').value,
                phone: document.getElementById('parentPhone').value,
                relation: document.getElementById('parentRelation').value
            }
        };

        try {
            // Show loading state
            const button = document.getElementById('complete-registration-btn');
            const originalText = button.innerHTML;
            button.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Processing...';
            button.disabled = true;

            // Submit data
            const response = await fetch('student_registration_handler.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(formData)
            });

            const result = await response.json();

            if (result.success) {
                // Hide parent portal modal
                $('#parentPortalModal').modal('hide');

                // Fill success modal with details
                document.getElementById('successStudentName').textContent = 
                    `${formData.student.fname} ${formData.student.lname}`;
                document.getElementById('successStudentId').textContent = result.data.student.id;
                document.getElementById('successStudentClass').textContent = 
                    `${formData.student.class}-${formData.student.section}`;
                document.getElementById('successParentEmail').textContent = result.data.parent.email;
                document.getElementById('successParentPassword').textContent = result.data.parent.initialPassword;

                // Show success modal
                $('#registrationSuccessModal').modal('show');

                // Reset all forms
                document.getElementById('general-form').reset();
                document.getElementById('personal-form').reset();
                document.getElementById('guradian-form').reset();
                document.getElementById('parent-portal-form').reset();
            } else {
                alert('Registration failed: ' + result.message);
            }
        } catch (error) {
            console.error('Error:', error);
            alert('An error occurred during registration. Please try again.');
        } finally {
            // Reset button state
            button.innerHTML = originalText;
            button.disabled = false;
        }
    });

    // Handle Print Registration Details
    window.printRegistrationDetails = function() {
        const printWindow = window.open('', '_blank');
        const content = document.getElementById('registrationSuccessModal')
            .querySelector('.modal-body').innerHTML;
        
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
    };
});
