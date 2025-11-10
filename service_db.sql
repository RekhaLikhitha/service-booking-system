CREATE DATABASE IF NOT EXISTS service_db;

USE service_db;

CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer VARCHAR(100) NOT NULL,
    service VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    status VARCHAR(20) DEFAULT 'booked'
);
