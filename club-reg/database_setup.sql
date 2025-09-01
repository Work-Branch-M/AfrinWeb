-- Online Club Registration System Database Setup
-- Database: ulab_club

-- Create database
CREATE DATABASE IF NOT EXISTS ulab_club;
USE ulab_club;

-- Create students table
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create clubs table
CREATE TABLE clubs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    club_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create membership table
CREATE TABLE membership (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    club_id INT NOT NULL,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (club_id) REFERENCES clubs(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_membership (student_id)
);

-- Insert sample clubs
INSERT INTO clubs (club_name, description) VALUES
('Photography Club', 'Capture moments and learn photography techniques. Join us for photo walks, workshops, and exhibitions.'),
('Debate Club', 'Develop your public speaking and critical thinking skills. Participate in debates, discussions, and competitions.'),
('Sports Club', 'Stay active and healthy! Join various sports activities including football, basketball, and fitness sessions.');

-- Optional: Insert a test user (password: Test123!)
-- INSERT INTO students (name, email, password_hash) VALUES
-- ('Test User', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
