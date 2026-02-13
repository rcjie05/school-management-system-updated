-- School Management System Database Schema
-- Create database
CREATE DATABASE IF NOT EXISTS school_management;
USE school_management;

-- Users table (handles all user types)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'registrar', 'admin') NOT NULL,
    status ENUM('pending', 'approved', 'rejected', 'active', 'inactive') DEFAULT 'pending',
    deactivated_until DATETIME NULL,
    deactivation_reason TEXT NULL,
    student_id VARCHAR(50) UNIQUE,
    course VARCHAR(100),
    year_level VARCHAR(20),
    department VARCHAR(100),
    office_location VARCHAR(255),
    office_hours VARCHAR(255),
    profile_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Documents table (for student uploads)
CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    document_type VARCHAR(100) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Subjects table
CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_code VARCHAR(50) UNIQUE NOT NULL,
    subject_name VARCHAR(255) NOT NULL,
    units INT NOT NULL,
    course VARCHAR(100),
    year_level VARCHAR(20),
    prerequisites VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Study loads table
CREATE TABLE study_loads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    teacher_id INT,
    section VARCHAR(50),
    semester VARCHAR(20),
    school_year VARCHAR(20),
    status ENUM('draft', 'finalized') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Schedules table
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    study_load_id INT NOT NULL,
    day_of_week ENUM('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday') NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    room VARCHAR(100),
    building VARCHAR(100),
    floor VARCHAR(50),
    FOREIGN KEY (study_load_id) REFERENCES study_loads(id) ON DELETE CASCADE
);

-- Grades table
CREATE TABLE grades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    midterm_grade DECIMAL(5,2),
    final_grade DECIMAL(5,2),
    semester VARCHAR(20),
    school_year VARCHAR(20),
    remarks VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Buildings table
CREATE TABLE buildings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    building_name VARCHAR(255) NOT NULL,
    building_code VARCHAR(50) UNIQUE NOT NULL,
    description TEXT,
    location VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Rooms table
CREATE TABLE rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(50) NOT NULL,
    building_id INT NOT NULL,
    floor VARCHAR(50),
    capacity INT,
    room_type VARCHAR(100),
    accessibility_features TEXT,
    coordinates_x DECIMAL(10,6),
    coordinates_y DECIMAL(10,6),
    FOREIGN KEY (building_id) REFERENCES buildings(id) ON DELETE CASCADE
);

-- Departments table
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(255) NOT NULL,
    department_code VARCHAR(50) UNIQUE NOT NULL,
    head_of_department VARCHAR(255),
    office_location VARCHAR(255),
    contact_email VARCHAR(255),
    contact_phone VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Announcements table
CREATE TABLE announcements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    target_audience ENUM('all', 'students', 'teachers', 'registrar', 'admin') DEFAULT 'all',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    posted_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE CASCADE
);

-- Notifications table
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Feedback table
CREATE TABLE feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'in_progress', 'resolved') DEFAULT 'pending',
    response TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Audit logs table
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action VARCHAR(255) NOT NULL,
    table_name VARCHAR(100),
    record_id INT,
    old_value TEXT,
    new_value TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- System settings table
CREATE TABLE system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role, status) VALUES 
('System Administrator', 'admin@school.edu', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'active');

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('registration_open', '1', 'Whether student registration is currently open'),
('current_semester', 'First Semester', 'Current active semester'),
('current_school_year', '2024-2025', 'Current school year'),
('school_name', 'Other Level\'s Smart Schools', 'Official school name');

-- Insert sample subjects
INSERT INTO subjects (subject_code, subject_name, units, course, year_level) VALUES
('CS101', 'Introduction to Computer Science', 3, 'Computer Science', '1st Year'),
('MATH101', 'College Algebra', 3, 'Computer Science', '1st Year'),
('ENG101', 'English Communication', 3, 'Computer Science', '1st Year'),
('CS201', 'Data Structures and Algorithms', 3, 'Computer Science', '2nd Year'),
('CS202', 'Object-Oriented Programming', 3, 'Computer Science', '2nd Year');

-- Insert sample buildings
INSERT INTO buildings (building_name, building_code, description, location) VALUES
('Main Building', 'MB', 'Primary academic building', 'Campus Center'),
('Science Building', 'SB', 'Laboratories and science classrooms', 'East Wing'),
('Administration Building', 'AB', 'Administrative offices', 'West Wing');

-- Insert sample rooms
INSERT INTO rooms (room_number, building_id, floor, capacity, room_type, accessibility_features) VALUES
('101', 1, 'Ground Floor', 40, 'Lecture Room', 'Wheelchair accessible'),
('201', 1, '2nd Floor', 35, 'Computer Lab', 'Elevator access'),
('301', 2, '3rd Floor', 30, 'Science Lab', 'Wheelchair accessible, Elevator access');

-- Insert sample departments
INSERT INTO departments (department_name, department_code, head_of_department, office_location, contact_email) VALUES
('Computer Science', 'CS', 'Dr. John Smith', 'Main Building, Room 205', 'cs@school.edu'),
('Mathematics', 'MATH', 'Dr. Jane Doe', 'Main Building, Room 210', 'math@school.edu'),
('English', 'ENG', 'Prof. Robert Johnson', 'Main Building, Room 215', 'english@school.edu');
