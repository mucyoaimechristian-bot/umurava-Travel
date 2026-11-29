CREATE DATABASE IF NOT EXISTS umurava_travel_db CHARACTER SET utf8mb4;
USE umurava_travel_db;
CREATE TABLE admins(id INT AUTO_INCREMENT PRIMARY KEY,username VARCHAR(60) UNIQUE,email VARCHAR(120),password_hash VARCHAR(255),created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE destinations(id INT AUTO_INCREMENT PRIMARY KEY,name VARCHAR(120),country VARCHAR(60),description VARCHAR(255),image VARCHAR(255),status ENUM('active','inactive') DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE packages(id INT AUTO_INCREMENT PRIMARY KEY,destination_id INT,title VARCHAR(120),category VARCHAR(60),description TEXT,duration VARCHAR(60),price VARCHAR(60),image VARCHAR(255),status ENUM('active','inactive') DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE SET NULL);
CREATE TABLE bookings(id INT AUTO_INCREMENT PRIMARY KEY,booking_reference VARCHAR(20) UNIQUE,full_name VARCHAR(120),email VARCHAR(120),phone VARCHAR(40),destination_id INT NULL,package_id INT NULL,travel_date DATE,travelers INT,experience_type VARCHAR(60),message TEXT,booking_status ENUM('Pending','Contacted','Confirmed','Cancelled') DEFAULT 'Pending',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(destination_id) REFERENCES destinations(id) ON DELETE SET NULL,FOREIGN KEY(package_id) REFERENCES packages(id) ON DELETE SET NULL);
CREATE TABLE testimonials(id INT AUTO_INCREMENT PRIMARY KEY,customer_name VARCHAR(120),destination VARCHAR(120),review TEXT,status ENUM('active','inactive') DEFAULT 'active',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP);
CREATE TABLE website_settings(id INT AUTO_INCREMENT PRIMARY KEY,setting_key VARCHAR(60) UNIQUE,setting_value VARCHAR(255));
INSERT INTO destinations(name,country,description,image) VALUES
('Volcanoes National Park','Rwanda','Misty peaks and remarkable mountain wildlife.','https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=800'),
('Akagera National Park','Rwanda','Wild landscapes and memorable safari moments.','https://images.unsplash.com/photo-1523805009345-7448845a9e53?w=800'),
('Lake Kivu','Rwanda','Peaceful shores, islands, and open horizons.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800'),
('Nyungwe National Park','Rwanda','A lush forest world waiting to be explored.','https://images.unsplash.com/photo-1448375240586-882707db888b?w=800'),
('Zanzibar','Tanzania','Turquoise water and slow island days.','https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=800'),
('Maasai Mara','Kenya','Iconic savannah and extraordinary wildlife.','https://images.unsplash.com/photo-1516426122078-c23e76319801?w=800'),
('Dubai','UAE','Bold architecture and a city of contrasts.','https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800'),
('Cape Town','South Africa','Mountain views meet a beautiful coastline.','https://images.unsplash.com/photo-1580060839134-75a5edca2e99?w=800');
INSERT INTO packages(destination_id,title,category,description,duration,price,image) VALUES
(1,'The Adventure Edit','Adventure Tours','An active escape inspired by Rwanda''s dramatic landscapes.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?w=800'),
(2,'Into the Wild','Wildlife Safaris','A wildlife-focused journey through open landscapes.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1523805009345-7448845a9e53?w=800'),
(4,'Culture & Connection','Cultural Experiences','Explore places and experiences with culture at the center.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1448375240586-882707db888b?w=800'),
(3,'Together, Somewhere New','Family Holidays','A relaxed getaway for making memories together.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?w=800'),
(5,'An Island Escape','Honeymoon Packages','An unhurried coastal setting for a special trip.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1586861635167-e5223aadc9fe?w=800'),
(7,'Beyond the Horizon','International Travel','Discover a vibrant international destination your way.','To be arranged','To be confirmed','https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=800');
INSERT INTO testimonials(customer_name,destination,review) VALUES
('Sample scenario','Nature Escape','Imagine a journey where every new view feels like the beginning of a story.'),
('Sample scenario','Family Holiday','Picture sharing remarkable places and meaningful moments with the people you love.'),
('Sample scenario','Cultural Journey','Think of traveling with curiosity, confidence, and time to enjoy every detail.');
INSERT INTO website_settings(setting_key,setting_value) VALUES('whatsapp','250732145994'),('instagram',''),('facebook',''),('email','info@example.com'),('location','Kigali, Rwanda');
