// School Settings Management
document.addEventListener('DOMContentLoaded', function() {
    // Load school settings on page load
    loadSchoolSettings();

    // Handle school settings form submission
    const schoolSettingsForm = document.getElementById('schoolSettingsForm');
    if (schoolSettingsForm) {
        schoolSettingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            if (this.checkValidity()) {
                saveSchoolSettings();
            } else {
                this.classList.add('was-validated');
            }
        });
    }

    // Handle school logo upload
    const uploadSchoolLogo = document.getElementById('upload-school-logo');
    if (uploadSchoolLogo) {
        uploadSchoolLogo.addEventListener('change', handleSchoolLogoUpload);
    }

    // Handle remove school logo
    const removeSchoolLogoBtn = document.getElementById('removeSchoolLogoBtn');
    if (removeSchoolLogoBtn) {
        removeSchoolLogoBtn.addEventListener('click', removeSchoolLogo);
    }
});

// Load school settings
function loadSchoolSettings() {
    fetch('../assets/getSchoolSettings.php')
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                const schoolData = data.data;
                
                // Populate form fields
                document.getElementById('schoolName').value = schoolData.name || '';
                document.getElementById('schoolAddress').value = schoolData.address || '';
                document.getElementById('schoolPhone').value = schoolData.phone || '';
                document.getElementById('schoolEmail').value = schoolData.email || '';
                
                // Load school logo if exists
                if (schoolData.logo) {
                    document.getElementById('school-logo-image').src = schoolData.logo;
                    document.getElementById('removeSchoolLogoBtn').style.display = 'block';
                }
            } else {
                console.error('Failed to load school settings:', data.message);
            }
        })
        .catch(error => {
            console.error('Error loading school settings:', error);
        });
}

// Save school settings
function saveSchoolSettings() {
    const form = document.getElementById('schoolSettingsForm');
    const formData = new FormData(form);
    
    const saveBtn = document.getElementById('saveSchoolSettingsBtn');
    const originalText = saveBtn.innerHTML;
    saveBtn.innerHTML = '<i class="bx bx-loader-alt bx-spin"></i> Saving...';
    saveBtn.disabled = true;

    fetch('../assets/updateSchoolSettings.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            showToast('School settings updated successfully!', 'success');
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while saving settings', 'error');
    })
    .finally(() => {
        saveBtn.innerHTML = originalText;
        saveBtn.disabled = false;
    });
}

// Handle school logo upload
function handleSchoolLogoUpload(event) {
    const file = event.target.files[0];
    
    if (!file) return;
    
    // Validate file type
    const allowedTypes = ['image/png', 'image/jpeg', 'image/jpg'];
    if (!allowedTypes.includes(file.type)) {
        showToast('Please upload a PNG or JPG image', 'error');
        return;
    }
    
    // Validate file size (max 5MB)
    if (file.size > 5 * 1024 * 1024) {
        showToast('File size must be less than 5MB', 'error');
        return;
    }
    
    const formData = new FormData();
    formData.append('image', file);
    
    // Show loading state
    const logoImg = document.getElementById('school-logo-image');
    const originalSrc = logoImg.src;
    
    fetch('../assets/updateSchoolLogo.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            logoImg.src = data.path + '?t=' + new Date().getTime(); // Add timestamp to prevent caching
            document.getElementById('removeSchoolLogoBtn').style.display = 'block';
            showToast('School logo updated successfully!', 'success');
        } else {
            logoImg.src = originalSrc;
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        logoImg.src = originalSrc;
        showToast('An error occurred while uploading logo', 'error');
    });
}

// Remove school logo
function removeSchoolLogo() {
    if (!confirm('Are you sure you want to remove the school logo?')) {
        return;
    }
    
    fetch('../assets/removeSchoolLogo.php', {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === 'success') {
            document.getElementById('school-logo-image').src = '../images/bright-future-logo.png';
            document.getElementById('removeSchoolLogoBtn').style.display = 'none';
            showToast('School logo removed successfully!', 'success');
        } else {
            showToast('Error: ' + data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showToast('An error occurred while removing logo', 'error');
    });
}

// Show toast notification
function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container');
    const liveToast = document.getElementById('liveToast');
    const toastMessage = document.getElementById('toast-alert-message');
    
    if (liveToast && toastMessage) {
        // Set message
        toastMessage.textContent = message;
        
        // Set color based on type
        if (type === 'success') {
            liveToast.style.backgroundColor = '#BBF7D0';
            liveToast.style.color = 'green';
        } else {
            liveToast.style.backgroundColor = '#FECDD3';
            liveToast.style.color = 'red';
        }
        
        // Show toast
        const toast = new bootstrap.Toast(liveToast);
        toast.show();
    }
}

