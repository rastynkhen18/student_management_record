-- SQL Script to create my_school_records database and tables
-- Execute this in phpMyAdmin or MySQL command line

-- Create database
CREATE DATABASE IF NOT EXISTS `my_school_records` DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci;
USE `my_school_records`;

-- Create students table
CREATE TABLE IF NOT EXISTS `students` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` varchar(20) NOT NULL UNIQUE,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `middle_name` varchar(50) DEFAULT NULL,
  `birthdate` date NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `grade_level` enum('Grade 11','Grade 12') NOT NULL,
  `strand` enum('STEM','HUMSS','ABM','GAS','ICT','HRCTO','AAD') NOT NULL,
  `section` enum('1','2','3','4','5') NOT NULL,
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `grade_strand_section` (`grade_level`, `strand`, `section`),
  KEY `is_deleted` (`is_deleted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create admins table for login system (matching Login_model expectations)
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

-- Create users table for future expansion
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','teacher','staff') NOT NULL DEFAULT 'staff',
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `username` (`username`),
  KEY `is_deleted` (`is_deleted`),
  KEY `role_status` (`role`, `status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Create sessions table for login sessions
CREATE TABLE IF NOT EXISTS `ci_sessions` (
  `id` varchar(128) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `timestamp` int(10) unsigned DEFAULT 0 NOT NULL,
  `data` blob NOT NULL,
  KEY `ci_sessions_timestamp` (`timestamp`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Sample student data (optional)
INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `middle_name`, `birthdate`, `gender`, `grade_level`, `strand`, `section`, `is_deleted`) VALUES
('Icp-0000-001', 'Juan', 'Dela Cruz', 'Santos', '2006-05-15', 'Male', 'Grade 11', 'STEM', '1', 0),
('Icp-0000-002', 'Maria', 'Garcia', 'Lopez', '2006-08-22', 'Female', 'Grade 11', 'STEM', '1', 0),
('Icp-0000-003', 'Jose', 'Rizal', 'Mercado', '2005-12-30', 'Male', 'Grade 12', 'HUMSS', '2', 0),
('Icp-0000-004', 'Ana', 'Santos', 'Reyes', '2006-03-10', 'Female', 'Grade 11', 'ABM', '3', 0);