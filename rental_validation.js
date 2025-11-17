document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('rentalForm');
    const startDate = document.getElementById('start_date');
    const endDate = document.getElementById('end_date');
    const licenseNumber = document.getElementById('license_number');
    const termsCheckbox = document.getElementById('terms');

    // Set minimum date to today
    const today = new Date().toISOString().split('T')[0];
    startDate.setAttribute('min', today);
    endDate.setAttribute('min', today);

    // Update end date minimum when start date changes
    startDate.addEventListener('change', function() {
        endDate.setAttribute('min', this.value);
        if (endDate.value && endDate.value < this.value) {
            endDate.value = '';
        }
    });

    form.addEventListener('submit', function(e) {
        let errors = [];

        // Validate start date
        if (!startDate.value) {
            errors.push('Please select a start date');
        } else {
            const selectedStart = new Date(startDate.value);
            const todayDate = new Date(today);
            if (selectedStart < todayDate) {
                errors.push('Start date cannot be in the past');
            }
        }

        // Validate end date
        if (!endDate.value) {
            errors.push('Please select an end date');
        } else if (startDate.value) {
            const start = new Date(startDate.value);
            const end = new Date(endDate.value);
            
            if (end < start) {
                errors.push('End date must be after start date');
            }
            
            if (end.getTime() === start.getTime()) {
                errors.push('Rental must be at least 1 day');
            }
        }

        // Validate license number
        if (!licenseNumber.value.trim()) {
            errors.push('Please enter your driving license number');
        } else if (licenseNumber.value.trim().length < 5) {
            errors.push('License number must be at least 5 characters');
        }

        // Validate terms checkbox
        if (!termsCheckbox.checked) {
            errors.push('You must accept the terms and conditions');
        }

        // Display errors or submit
        if (errors.length > 0) {
            e.preventDefault();
            alert('Please fix the following errors:\n\n' + errors.join('\n'));
            return false;
        }

        return true;
    });

    // Real-time license validation
    licenseNumber.addEventListener('input', function() {
        if (this.value.trim().length > 0 && this.value.trim().length < 5) {
            this.style.borderColor = '#ff4444';
        } else if (this.value.trim().length >= 5) {
            this.style.borderColor = '#44ff44';
        } else {
            this.style.borderColor = '';
        }
    });
});