CREATE DATABASE IF NOT EXISTS travel_package_db;
USE travel_package_db;
CREATE TABLE IF NOT EXISTS packages (
 id INT AUTO_INCREMENT PRIMARY KEY,
 package_name VARCHAR(100) NOT NULL,
 category VARCHAR(50) NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 available_seats INT NOT NULL
);
INSERT INTO packages (package_name, category, price, available_seats) VALUES
('Weekend City Tour','Local Tour',750.50,20),
('Mountain Escape','Adventure',1250.00,12),
('Beach Getaway','Leisure',3200.75,8);
