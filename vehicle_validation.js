document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('addVehicleForm');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const brand = document.getElementById('brand').value.trim();
            const model = document.getElementById('model').value.trim();
            const vehicleType = document.getElementById('vehicle_type').value;
            const seats = document.getElementById('seats').value;
            const fuelType = document.getElementById('fuel_type').value;
            const pricePerDay = document.getElementById('price_per_day').value;
            const imageUrl = document.getElementById('image_url').value.trim();

            let errors = [];

            // Brand validation
            if (brand === '') {
                errors.push('Brand is required');
            } else if (brand.length < 2) {
                errors.push('Brand must be at least 2 characters');
            }

            // Model validation
            if (model === '') {
                errors.push('Model is required');
            } else if (model.length < 2) {
                errors.push('Model must be at least 2 characters');
            }

            // Vehicle type validation
            if (vehicleType === '') {
                errors.push('Please select a vehicle type');
            }

            // Seats validation
            if (seats === '' || seats < 2 || seats > 15) {
                errors.push('Number of seats must be between 2 and 15');
            }

            // Fuel type validation
            if (fuelType === '') {
                errors.push('Please select a fuel type');
            }

            // Price validation
            if (pricePerDay === '' || pricePerDay < 1000) {
                errors.push('Price per day must be at least Rs 1000');
            }

            // Image URL validation
            if (imageUrl === '') {
                errors.push('Image URL is required');
            } else if (!isValidUrl(imageUrl)) {
                errors.push('Please enter a valid URL for the image');
            }

            // Display errors
            if (errors.length > 0) {
                e.preventDefault();
                alert('Please fix the following errors:\n\n' + errors.join('\n'));
                return false;
            }

            return true;
        });
    }

    // Real-time price validation
    const priceInput = document.getElementById('price_per_day');
    if (priceInput) {
        priceInput.addEventListener('input', function() {
            if (this.value !== '' && this.value < 1000) {
                this.style.borderColor = '#ff4444';
            } else if (this.value >= 1000) {
                this.style.borderColor = '#44ff44';
            } else {
                this.style.borderColor = '';
            }
        });
    }

    // Real-time URL validation
    const urlInput = document.getElementById('image_url');
    if (urlInput) {
        urlInput.addEventListener('input', function() {
            if (this.value !== '' && !isValidUrl(this.value)) {
                this.style.borderColor = '#ff4444';
            } else if (this.value !== '' && isValidUrl(this.value)) {
                this.style.borderColor = '#44ff44';
            } else {
                this.style.borderColor = '';
            }
        });
    }
});

function isValidUrl(string) {
    try {
        const url = new URL(string);
        return url.protocol === 'http:' || url.protocol === 'https:';
    } catch (_) {
        return false;
    }
}