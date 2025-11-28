-- Quick fix: Add missing admins table to existing database
-- Run this in phpMyAdmin if you already have the my_school_records database

USE `my_school_records`;

-- Create admins table for login system
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','teacher','staff') NOT NULL DEFAULT 'admin',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `is_deleted` (`is_deleted`),
  KEY `role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Insert default admin user (matching the controller's expectations)
INSERT INTO `admins` (`username`, `password`, `email`, `full_name`, `role`, `status`, `is_deleted`) VALUES
('admin 123', 'admin', 'admin@school.com', 'System Administrator', 'admin', 'active', 0);

-- Show confirmation
SELECT 'Admins table created successfully!' as message;
SELECT * FROM `admins`;