-- Create database and tables
CREATE DATABASE IF NOT EXISTS diu_routine CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE diu_routine;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(200) NOT NULL,
  email VARCHAR(200) DEFAULT NULL
);

CREATE TABLE IF NOT EXISTS courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL,
  title VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS rooms (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS schedule (
  id INT AUTO_INCREMENT PRIMARY KEY,
  day ENUM('Saturday','Sunday','Monday','Tuesday','Wednesday','Thursday','Friday') NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  course_id INT NOT NULL,
  teacher_id INT NOT NULL,
  room_id INT NOT NULL,
  section_id INT NOT NULL,
  notes VARCHAR(255) DEFAULT NULL,
  FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
  FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE CASCADE,
  FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
  FOREIGN KEY (section_id) REFERENCES sections(id) ON DELETE CASCADE
);

-- sample seed data to help testing (optional)
INSERT INTO sections (name) VALUES ('A'),('B');
INSERT INTO rooms (name) VALUES ('Room 701'),('Room 702');
INSERT INTO teachers (name,email) VALUES ('Moniruzzaman Hemal','hemal@example.com'),('T. Supta','supta@example.com');
INSERT INTO courses (code,title) VALUES ('CIS101','Introduction to Programming'),('CIS102','Data Structures');
