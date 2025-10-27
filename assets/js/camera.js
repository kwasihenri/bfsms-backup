// Camera functionality for student photo capture
let stream = null;
let capturedImageBlob = null;

// Open camera modal and start video stream
function openCamera() {
    const modal = new bootstrap.Modal(document.getElementById('cameraModal'));
    modal.show();
    
    // Request camera access
    navigator.mediaDevices.getUserMedia({ 
        video: { 
            width: { ideal: 640 },
            height: { ideal: 480 },
            facingMode: 'user' // Front camera
        } 
    })
    .then(function(mediaStream) {
        stream = mediaStream;
        const video = document.getElementById('cameraVideo');
        video.srcObject = stream;
        video.play();
    })
    .catch(function(error) {
        console.error('Error accessing camera:', error);
        alert('Unable to access camera. Please check your camera permissions and try again.');
        closeCamera();
    });
}

// Capture photo from video stream
function capturePhoto() {
    const video = document.getElementById('cameraVideo');
    const canvas = document.getElementById('cameraCanvas');
    const ctx = canvas.getContext('2d');
    
    // Set canvas dimensions to match video
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    
    // Draw current video frame to canvas
    ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    
    // Convert canvas to blob
    canvas.toBlob(function(blob) {
        if (blob) {
            capturedImageBlob = blob;
            
            // Create object URL for preview
            const imageUrl = URL.createObjectURL(blob);
            
            // Show preview
            showImagePreview(imageUrl);
            
            // Store image data for form submission
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('capturedImageData').value = e.target.result;
            };
            reader.readAsDataURL(blob);
            
            // Close camera modal
            closeCamera();
            
            // Show success message
            showNotification('Photo captured successfully!', 'success');
        }
    }, 'image/jpeg', 0.8);
}

// Close camera and stop stream
function closeCamera() {
    if (stream) {
        stream.getTracks().forEach(track => track.stop());
        stream = null;
    }
    
    const modal = bootstrap.Modal.getInstance(document.getElementById('cameraModal'));
    if (modal) {
        modal.hide();
    }
}

// Handle file selection from file input
function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png'];
        if (!allowedTypes.includes(file.type)) {
            alert('Please select a valid image file (JPEG, JPG, or PNG).');
            event.target.value = '';
            return;
        }
        
        // Validate file size (max 5MB)
        const maxSize = 5 * 1024 * 1024; // 5MB
        if (file.size > maxSize) {
            alert('File size must be less than 5MB.');
            event.target.value = '';
            return;
        }
        
        // Create object URL for preview
        const imageUrl = URL.createObjectURL(file);
        showImagePreview(imageUrl);
        
        // Clear any captured image data
        document.getElementById('capturedImageData').value = '';
        capturedImageBlob = null;
        
        showNotification('File selected successfully!', 'success');
    }
}

// Show image preview
function showImagePreview(imageUrl) {
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImage = document.getElementById('imagePreview');
    
    previewImage.src = imageUrl;
    previewContainer.style.display = 'block';
    
    // Hide upload options
    document.querySelector('.upload-options').style.display = 'none';
}

// Clear selected/captured image
function clearImage() {
    const previewContainer = document.getElementById('imagePreviewContainer');
    const previewImage = document.getElementById('imagePreview');
    const fileInput = document.getElementById('uploadImage');
    const capturedDataInput = document.getElementById('capturedImageData');
    
    // Clear preview
    if (previewImage.src) {
        URL.revokeObjectURL(previewImage.src);
    }
    previewImage.src = '';
    previewContainer.style.display = 'none';
    
    // Clear inputs
    fileInput.value = '';
    capturedDataInput.value = '';
    capturedImageBlob = null;
    
    // Show upload options
    document.querySelector('.upload-options').style.display = 'block';
    
    showNotification('Image removed successfully!', 'info');
}

// Show notification
function showNotification(message, type = 'info') {
    // Create notification element
    const notification = document.createElement('div');
    notification.className = `alert alert-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} alert-dismissible fade show position-fixed`;
    notification.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    `;
    
    // Add to page
    document.body.appendChild(notification);
    
    // Auto remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}

// Handle form submission with image data
function prepareImageForSubmission() {
    const fileInput = document.getElementById('uploadImage');
    const capturedDataInput = document.getElementById('capturedImageData');
    
    // If we have a captured image, create a file from it
    if (capturedImageBlob && capturedDataInput.value) {
        // Create a new File object from the blob
        const file = new File([capturedImageBlob], 'student_photo.jpg', {
            type: 'image/jpeg',
            lastModified: Date.now()
        });
        
        // Create a new DataTransfer object and add the file
        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        
        // Set the file input's files
        fileInput.files = dataTransfer.files;
        
        return true;
    } else if (fileInput.files.length > 0) {
        // Regular file upload
        return true;
    }
    
    return false;
}

// Initialize camera functionality when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Add event listener for modal close to stop camera
    const cameraModal = document.getElementById('cameraModal');
    if (cameraModal) {
        cameraModal.addEventListener('hidden.bs.modal', function() {
            closeCamera();
        });
    }
    
    // Add event listener for form submission
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!prepareImageForSubmission()) {
                // No image selected, but allow form submission with default image
                console.log('No image selected, using default image');
            }
        });
    });
});

// Utility function to check if camera is supported
function isCameraSupported() {
    return !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia);
}

// Show camera support warning if needed
if (!isCameraSupported()) {
    console.warn('Camera API not supported in this browser');
}
