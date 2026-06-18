-- Magerwa Vehicle Tracking Management System Database Schema
-- Created for Rwanda's Public Bonded Warehouse

-- Create Database
CREATE DATABASE IF NOT EXISTS magerwa_vehicle_tracking;
USE magerwa_vehicle_tracking;

-- Table: admins
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  names VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  phone VARCHAR(20) NOT NULL,
  national_id VARCHAR(50) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: clients
CREATE TABLE IF NOT EXISTS clients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  names VARCHAR(255) NOT NULL,
  national_id VARCHAR(50) UNIQUE NOT NULL,
  telephone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: vehicles
CREATE TABLE IF NOT EXISTS vehicles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  chassis_number VARCHAR(100) UNIQUE NOT NULL,
  manufacturer_company VARCHAR(100) NOT NULL,
  manufacture_year INT NOT NULL,
  price DECIMAL(15, 2) NOT NULL,
  model_name VARCHAR(100) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: vehicle_assignments
CREATE TABLE IF NOT EXISTS vehicle_assignments (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_id INT NOT NULL,
  vehicle_id INT NOT NULL,
  plate_number VARCHAR(50) UNIQUE NOT NULL,
  assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
  FOREIGN KEY (vehicle_id) REFERENCES vehicles(id) ON DELETE CASCADE,
  UNIQUE KEY unique_vehicle_assignment (vehicle_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Indexes for better performance
CREATE INDEX idx_client_national_id ON clients(national_id);
CREATE INDEX idx_vehicle_chassis ON vehicles(chassis_number);
CREATE INDEX idx_assignment_client ON vehicle_assignments(client_id);
CREATE INDEX idx_assignment_vehicle ON vehicle_assignments(vehicle_id);
CREATE INDEX idx_assignment_plate ON vehicle_assignments(plate_number);
