// Simple JavaScript for the website

// Toggle mobile menu
document.addEventListener('DOMContentLoaded', function() {
    // Add mobile menu toggle functionality if needed
});

// Form validation
function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required], select[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.classList.add('error');
            isValid = false;
        } else {
            input.classList.remove('error');
        }
    });
    
    return isValid;
}

// Image preview for file inputs
const fileInputs = document.querySelectorAll('input[type="file"]');
fileInputs.forEach(input => {
    input.addEventListener('change', function() {
        const preview = document.createElement('div');
        preview.className = 'image-preview';
        
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = `<img src="${e.target.result}" alt="Preview" style="max-width: 200px; margin-top: 10px;">`;
            }
            reader.readAsDataURL(this.files[0]);
            
            // Remove old preview if exists
            const oldPreview = this.parentElement.querySelector('.image-preview');
            if (oldPreview) {
                oldPreview.remove();
            }
            
            this.parentElement.appendChild(preview);
        }
    });
});