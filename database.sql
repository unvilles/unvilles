-- База данных для системы управления фестивалями
CREATE DATABASE IF NOT EXISTS dance_festival CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dance_festival;

-- Таблица пользователей
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('participant', 'leader', 'admin') DEFAULT 'participant',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица фестивалей
CREATE TABLE IF NOT EXISTS festivals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    location VARCHAR(255) NOT NULL,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Таблица заявок
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    festival_id INT NOT NULL,
    type ENUM('individual', 'team') NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    
    -- Данные участника
    participant_name VARCHAR(200),
    age INT,
    dance_style VARCHAR(100),
    phone VARCHAR(20),
    email_contact VARCHAR(100),
    experience TEXT,
    
    -- Данные для коллектива
    team_name VARCHAR(200),
    team_size INT,
    leader_name VARCHAR(200),
    leader_phone VARCHAR(20),
    leader_email VARCHAR(100),
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE
);

-- Таблица участников коллектива
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    full_name VARCHAR(200) NOT NULL,
    
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- Таблица танцевальных номеров
CREATE TABLE IF NOT EXISTS dance_numbers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT NOT NULL,
    number_name VARCHAR(200) NOT NULL,
    league VARCHAR(50) NOT NULL,
    
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- Индексы для ускорения поиска
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_applications_user ON applications(user_id);
CREATE INDEX idx_users_role ON users(role);
CREATE INDEX idx_festivals_active ON festivals(is_active);
