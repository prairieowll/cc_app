CREATE DATABASE cc_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE cc_app;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  full_name VARCHAR(150),
  role ENUM('operator','admin') NOT NULL DEFAULT 'operator',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE calls (
  id INT AUTO_INCREMENT PRIMARY KEY,
  client_name VARCHAR(150),
  city VARCHAR(100),
  phone VARCHAR(50),
  direction VARCHAR(100),
  topic VARCHAR(150),
  subtopic VARCHAR(150),
  send_letter TINYINT(1) DEFAULT 0,
  result VARCHAR(100),
  comment TEXT,
  user_id INT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE hints (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(200),
  content TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Логин: admin
-- Пароль: password
INSERT INTO users (username, password_hash, full_name, role)
VALUES ('admin', '$2y$10$dsa2hy/Ba1tt2eGxhAoMfOPE1Rrnu3qMEBkoxEZllg4GZqcfe5MHa', 'Администратор', 'admin');

-- Логин: operator
-- Пароль: password_op
INSERT INTO users (username, password_hash, full_name)
VALUES ('admin', '$2y$10$ZADHttg6mAzM8iybe3IOtePFLbr.u0jialxVeE/PlFKLWPC1H/eLS', 'Никита оператор');

INSERT INTO hints (title, content) 
VALUES
  ('Как поздороваться', 'Здравствуйте, я (Имя), чем могу помочь?'),
  ('Как завершить звонок', 'Спасибо за звонок, хорошего дня!');