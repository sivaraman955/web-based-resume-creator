-- Web-Based Resume Creator database
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin)

CREATE DATABASE IF NOT EXISTS resume_creator
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE resume_creator;

CREATE TABLE IF NOT EXISTS resumes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(150) NOT NULL,
  title VARCHAR(150) DEFAULT '',
  email VARCHAR(150) DEFAULT '',
  phone VARCHAR(40) DEFAULT '',
  location VARCHAR(150) DEFAULT '',
  linkedin VARCHAR(255) DEFAULT '',
  github VARCHAR(255) DEFAULT '',
  summary TEXT,
  skills TEXT,
  photo VARCHAR(255) DEFAULT '',
  template VARCHAR(50) DEFAULT 'royal',
  data_json LONGTEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
