CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(500)UNIQUE NOT NULL,
    course VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
INSERT INTO students (full_name, email, course) VALUES
('Juan Dela Cruz', 'juan.delacruz@example.com', 'BS Computer Science'),
('Maria Santos', 'maria.santos@example.com', 'BS Information Technology'),
('Pedro Ramirez', 'pedro.ramirez@example.com', 'BS Information Systems'),
('Ana Villanueva', 'ana.villanueva@example.com', 'BS Computer Engineering'),
('Mark Gonzales', 'mark.gonzales@example.com', 'BS Software Engineering'),
('Carla Reyes', 'carla.reyes@example.com', 'BS Computer Science'),
('Joseph Tan', 'joseph.tan@example.com', 'BS Information Technology'),
('Angela Bautista', 'angela.bautista@example.com', 'BS Information Systems'),
('Michael Cruz', 'michael.cruz@example.com', 'BS Computer Engineering'),
('Samantha Flores', 'samantha.flores@example.com', 'BS Software Engineering'),


CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    status ('present', 'absent', 'late') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

);