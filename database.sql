-- Dynamic Portfolio Website - database dump
-- Import with phpMyAdmin (Import tab) or: mysql -u root < database.sql

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS experience;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS personal_info;

CREATE TABLE personal_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  title VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  phone VARCHAR(40) DEFAULT NULL,
  location VARCHAR(120) DEFAULT NULL,
  github VARCHAR(255) DEFAULT NULL,
  linkedin VARCHAR(255) DEFAULT NULL,
  summary TEXT,
  profile_image VARCHAR(255) DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE skills (
  id INT AUTO_INCREMENT PRIMARY KEY,
  skill_name VARCHAR(100) NOT NULL,
  category VARCHAR(50) NOT NULL DEFAULT 'General',
  proficiency TINYINT UNSIGNED NOT NULL
) ENGINE=InnoDB;

CREATE TABLE experience (
  id INT AUTO_INCREMENT PRIMARY KEY,
  entry_type ENUM('Work','Education') NOT NULL DEFAULT 'Work',
  title VARCHAR(120) NOT NULL,
  organization VARCHAR(120) NOT NULL,
  start_date DATE NOT NULL,
  end_date DATE DEFAULT NULL,
  description TEXT
) ENGINE=InnoDB;

CREATE TABLE projects (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(120) NOT NULL,
  description TEXT,
  tech_stack VARCHAR(255) DEFAULT NULL,
  project_url VARCHAR(255) DEFAULT NULL,
  project_date DATE DEFAULT NULL
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Sample content (edit everything from the admin dashboard)
INSERT INTO personal_info (full_name, title, email, phone, location, summary, profile_image) VALUES
('Juan Dela Cruz', 'BSIT Student & Web Developer', 'juan@example.com', '+63 900 000 0000', 'General Trias, Cavite',
 'I build small, reliable web applications with PHP and MySQL. This text is stored in the database and can be changed from the admin dashboard.',
 'uploads/profile-new-portrait.webp');

INSERT INTO skills (skill_name, category, proficiency) VALUES
('PHP', 'Backend', 80), ('MySQL', 'Backend', 75), ('HTML & CSS', 'Frontend', 90), ('JavaScript', 'Frontend', 70);

INSERT INTO experience (entry_type, title, organization, start_date, end_date, description) VALUES
('Education', 'BS Information Technology', 'Your University', '2022-08-01', NULL, 'Currently enrolled. Focus on web systems and databases.'),
('Work', 'Web Development Intern', 'Sample Company', '2025-06-01', '2025-08-31', 'Built internal tools and fixed front-end bugs.');

INSERT INTO projects (title, description, tech_stack, project_url, project_date) VALUES
('Dynamic Portfolio Website', 'A portfolio whose content is managed from a secure admin dashboard.', 'PHP, MySQL, CSS', NULL, '2026-12-01');

-- Admin login: username "2410848"; replace the password hash with your own secure bcrypt hash before importing.
INSERT INTO users (username, password) VALUES ('2410848', '$2y$10$Yx7wQe3kLmN9pRtUvWzA1ecOx/vAt6721tJ4DzmXU7oDcwHgcflkW');
