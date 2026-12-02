CREATE DATABASE IF NOT EXISTS blood_donation CHARACTER SET utf8mb4;
USE blood_donation;

CREATE TABLE donors (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  blood_group ENUM('A+','A-','B+','B-','AB+','AB-','O+','O-') NOT NULL,
  city VARCHAR(80) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  email VARCHAR(120) DEFAULT NULL,
  last_donation DATE DEFAULT NULL,
  is_available TINYINT(1) NOT NULL DEFAULT 1,
  notes VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO donors (name, blood_group, city, phone, email, last_donation, is_available) VALUES
('Ali Raza','O+','Lahore','0300-1234567','ali@example.com','2025-01-10',1),
('Sara Khan','A-','Karachi','0321-9876543','sara@example.com','2024-11-02',1),
('Bilal Ahmed','B+','Islamabad','0333-5551234',NULL,NULL,0);