CREATE DATABASE IF NOT EXISTS todo_db;
USE todo_db;

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    completed BOOLEAN DEFAULT FALSE,
    points INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO tasks (title, completed, points) VALUES 
('Welcome to your cute to-do list! 🎀', FALSE, 10),
('Complete your first task! ⭐', FALSE, 15),
('Earn 50 points! 🏆', FALSE, 20);
