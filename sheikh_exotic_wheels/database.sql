CREATE DATABASE IF NOT EXISTS sheikh_rentals;
USE sheikh_rentals;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Luxury Cars Inventory Table
CREATE TABLE IF NOT EXISTS cars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    model_name VARCHAR(100) NOT NULL,
    brand VARCHAR(50) NOT NULL,
    daily_rate DECIMAL(10,2) NOT NULL,
    category VARCHAR(50), 
    description TEXT,
    status VARCHAR(20) DEFAULT 'Available'
);

-- VIP Booking Enquiries Table
CREATE TABLE IF NOT EXISTS VIP_bookings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    client_name VARCHAR(100) NOT NULL,
    passport_or_id VARCHAR(50) NOT NULL,
    contact_number VARCHAR(50) NOT NULL,
    rental_days INT NOT NULL,
    car_id INT,
    booking_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (car_id) REFERENCES cars(id) ON DELETE CASCADE
);

-- Insert Default Admin Profiles & Premium Fleet
INSERT INTO users (username, password) VALUES ('sheikh_admin', 'royal786');

INSERT INTO cars (model_name, brand, daily_rate, category, description) VALUES 
('Phantom VIII', 'Rolls-Royce', 150000.00, 'Chauffeur Luxury', 'The ultimate signature of royalty. Diamond black finish with custom leather workspace.'),
('Aventador SVJ Roadster', 'Lamborghini', 180000.00, 'Hypercar', 'V12 track monster tuned for absolute presence on the metropolitan highways.'),
('G63 AMG Brabus 800', 'Mercedes-Benz', 120000.00, 'Custom SUV', 'Widestar aerodynamic carbon styling with bespoke starlight roof engine matrix.');