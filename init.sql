CREATE DATABASE IF NOT EXISTS todolist CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE todolist;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    day VARCHAR(20) NOT NULL,
    hour VARCHAR(10) NOT NULL,
    task_name VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_task (day, hour),
    INDEX idx_day (day),
    INDEX idx_hour (hour)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO tasks (day, hour, task_name) VALUES
('MONDAY', '9:00', 'Team Meeting'),
('MONDAY', '10:00', 'Team Meeting'),
('TUESDAY', '14:00', 'Code Review'),
('WEDNESDAY', '11:00', 'Project Planning')
ON DUPLICATE KEY UPDATE task_name = VALUES(task_name);