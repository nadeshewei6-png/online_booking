-- mock_data.sql
-- Run this in your MySQL client (or phpMyAdmin) while the `onlinebooking` database is selected.

CREATE TABLE IF NOT EXISTS `vehicles` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `vehicle_name` VARCHAR(150) NOT NULL,
  `status` VARCHAR(50) DEFAULT 'available',
  `plate_number` VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `drivers` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `driver_name` VARCHAR(150) NOT NULL,
  `phone` VARCHAR(50) DEFAULT NULL,
  `license` VARCHAR(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `booking` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_name` VARCHAR(200) NOT NULL,
  `vehicles_id` INT DEFAULT NULL,
  `destination` VARCHAR(255) NOT NULL,
  `booking_date` DATE DEFAULT NULL,
  FOREIGN KEY (`vehicles_id`) REFERENCES `vehicles`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample vehicles
INSERT INTO `vehicles` (`vehicle_name`, `status`, `plate_number`) VALUES
('Toyota Corolla', 'available', 'ABC-123'),
('Honda Civic', 'available', 'CIV-456'),
('Toyota Prado', 'unavailable', 'PRD-789'),
('Nissan Patrol', 'available', 'NST-101'),
('Suzuki Carry', 'available', 'SCR-202');

-- Sample drivers
INSERT INTO `drivers` (`driver_name`, `phone`, `license`) VALUES
('Juicy J', '+237650600001', '778899'),
('Akume', '+237650600002', '778855'),
('Jayden', '+237650600003', '888899'),
('Benze', '+237650600004', '445SGDHW6527'),
('Lambokini', '+237650600005', '44556727');

-- Sample bookings
INSERT INTO `booking` (`user_name`, `vehicles_id`, `destination`, `booking_date`) VALUES
('Alice Smith', 1, 'Downtown', '2025-12-01'),
('Bob Johnson', 2, 'Airport', '2025-12-02');
