-- Habesha House Rental Database
-- Student Project by [Your Name]
-- Software Engineering 3rd Year

CREATE DATABASE IF NOT EXISTS habesha_house_rental;
USE habesha_house_rental;

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    role ENUM('tenant', 'landlord', 'admin') DEFAULT 'tenant',
    status ENUM('active', 'pending', 'blocked') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Houses table  
CREATE TABLE houses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    landlord_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    location VARCHAR(200) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    bedrooms INT DEFAULT 1,
    bathrooms INT DEFAULT 1,
    area_sqft INT,
    property_type ENUM('apartment', 'house', 'villa', 'studio') DEFAULT 'apartment',
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Contacts table
CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    house_id INT NOT NULL,
    tenant_id INT NOT NULL,
    landlord_id INT NOT NULL,
    message TEXT NOT NULL,
    contact_phone VARCHAR(20),
    status ENUM('pending', 'responded', 'closed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (house_id) REFERENCES houses(id) ON DELETE CASCADE,
    FOREIGN KEY (tenant_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert admin user
INSERT INTO users (username, email, password, full_name, role, status) 
VALUES ('admin', 'admin@habeshahouse.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Dawit Kebede', 'admin', 'active');

-- Insert landlords
INSERT INTO users (username, email, password, full_name, phone, role, status) 
VALUES 
('abebe_t', 'abebe.tadesse@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Abebe Tadesse', '0911234567', 'landlord', 'active'),
('selam_h', 'selam.haile@yahoo.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Selam Haile', '0922345678', 'landlord', 'active'),
('kebede_m', 'kebede.mulatu@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Kebede Mulatu', '0933456789', 'landlord', 'active');

-- Insert tenants
INSERT INTO users (username, email, password, full_name, phone, role, status) 
VALUES 
('hana_g', 'hana.girma@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Hana Girma', '0944567890', 'tenant', 'active'),
('meron_a', 'meron.alemu@outlook.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Meron Alemu', '0955678901', 'tenant', 'active'),
('daniel_w', 'daniel.worku@gmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Daniel Worku', '0966789012', 'tenant', 'active');

-- Insert houses with realistic descriptions
INSERT INTO houses (landlord_id, title, description, location, price, bedrooms, bathrooms, area_sqft, property_type, image_path) 
VALUES 
(2, '2 Bedroom Apartment Near Bole Airport', 'Clean 2 bedroom apartment with kitchen and living room. Water and electricity included most of the time. Close to Bole Airport and shopping areas. Parking space available. Good for small family or working people.', 'Bole, Addis Ababa', 18000.00, 2, 1, 900, 'apartment', 'house1.jpg'),

(2, 'Family House in CMC Area', 'Nice house with small compound for family. 3 bedrooms, kitchen, living room and dining area. Good for families with children. Quiet neighborhood but sometimes noisy from nearby construction. Has water tank.', 'CMC, Addis Ababa', 35000.00, 3, 2, 1500, 'house', 'house2.jpg'),

(3, 'Studio Room in Piazza', 'Small studio room good for students or single person working downtown. Shared bathroom with one other tenant. Near Piazza market and many bus stations. Can be noisy during market days.', 'Piazza, Addis Ababa', 8000.00, 1, 1, 300, 'studio', 'house3.jpg'),

(2, 'Villa in Old Airport Area', 'Big villa with garden and gate. 4 bedrooms, 2 bathrooms, kitchen, living room and servant quarter. Good for big families or office use. Has parking for 2 cars. Garden needs some work.', 'Old Airport, Addis Ababa', 50000.00, 4, 2, 2000, 'villa', 'house4.jpg'),

(3, 'Apartment in Kazanchis', '2 bedroom apartment in Kazanchis business area. Close to many offices and banks. Has small balcony with city view. Water shortage happens sometimes but building has generator for electricity.', 'Kazanchis, Addis Ababa', 22000.00, 2, 1, 800, 'apartment', 'house5.jpg'),

(4, 'House in Megenagna', '3 bedroom house near Megenagna bus station. Good for people who travel often. Has small yard and kitchen. Neighbors are friendly. Road can be muddy during rainy season.', 'Megenagna, Addis Ababa', 28000.00, 3, 1, 1200, 'house', 'house6.jpg'),

(3, 'Studio in Arat Kilo', 'Small studio near Addis Ababa University. Perfect for students. Shared kitchen with 2 other rooms. Very cheap rent. Internet connection available. Can be crowded during exam periods.', 'Arat Kilo, Addis Ababa', 6500.00, 1, 1, 250, 'studio', 'house7.jpg'),

(4, 'Apartment in Mexico', '2 bedroom apartment in Mexico area. Close to Bole Medhanialem church. Has parking and small balcony. Water comes every other day. Good for church goers and families.', 'Mexico, Addis Ababa', 16000.00, 2, 1, 700, 'apartment', 'house8.jpg');