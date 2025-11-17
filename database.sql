-- Users table (already exists, but here's the complete structure)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    user_type ENUM('admin', 'customer') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Vehicles table
CREATE TABLE IF NOT EXISTS vehicles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    seats INT NOT NULL,
    fuel_type VARCHAR(50) NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    image_url TEXT NOT NULL,
    vehicle_type VARCHAR(50) NOT NULL,
    availability ENUM('available', 'rented') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rental requests table
CREATE TABLE IF NOT EXISTS rental_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    vehicle_id INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    license_number VARCHAR(100) NOT NULL,
    terms_accepted TINYINT(1) DEFAULT 0,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    admin_message TEXT,
    request_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE
);

-- Insert sample vehicles
INSERT INTO vehicles (brand, model, seats, fuel_type, price_per_day, image_url, vehicle_type) VALUES
('Toyota', 'Land Cruiser', 7, 'Diesel', 10000.00, 'https://stimg.cardekho.com/images/carexteriorimages/930x620/Toyota/Land-Cruiser-300/8448/1741784671503/side-view-(right)-38.jpg', 'SUV'),
('Suzuki', 'Swift', 4, 'Petrol', 5000.00, 'https://v3cars.com/media/model-imgs/564348Swift%20Background.webp', 'Hatchback'),
('JY', 'Air', 4, 'Electric', 8000.00, 'https://www.nepaldrives.com/uploads/posts/Deepal-L07-NADA-Auto-Show-Launching-Soon-1724405486.jpg', 'Sedan'),
('Honda', 'Civic', 5, 'Petrol', 6500.00, 'https://imgd.aeplcdn.com/664x374/n/cw/ec/134287/civic-exterior-right-front-three-quarter.jpeg', 'Sedan'),
('Mahindra', 'Scorpio', 7, 'Diesel', 7500.00, 'https://imgd.aeplcdn.com/664x374/n/cw/ec/115025/scorpio-n-exterior-right-front-three-quarter-71.jpeg', 'SUV');

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, user_type) VALUES
('Admin', 'admin@nepalwheels.com', '0192023a7bbd73250516f069df18b500', 'admin');