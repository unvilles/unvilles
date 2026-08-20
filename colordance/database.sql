-- База данных для фестиваля танцев ColorDance

CREATE DATABASE IF NOT EXISTS colordance CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE colordance;

-- Таблица пользователей
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('organizer', 'judge', 'participant') NOT NULL,
    full_name VARCHAR(100),
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE
);

-- Таблица фестивалей/мероприятий
CREATE TABLE festivals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    location VARCHAR(200),
    status ENUM('draft', 'active', 'completed', 'archived') DEFAULT 'draft',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Таблица категорий танцев
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    festival_id INT,
    name VARCHAR(100) NOT NULL,
    age_group ENUM('children', 'juniors', 'youth', 'adults', 'mixed') DEFAULT 'mixed',
    style VARCHAR(100),
    duration_limit INT DEFAULT 5, -- в минутах
    FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE
);

-- Таблица участников/коллективов
CREATE TABLE teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    festival_id INT,
    name VARCHAR(200) NOT NULL,
    city VARCHAR(100),
    country VARCHAR(100),
    leader_name VARCHAR(100),
    leader_email VARCHAR(100),
    leader_phone VARCHAR(20),
    members_count INT DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE
);

-- Таблица заявок на участие
CREATE TABLE applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT,
    category_id INT,
    performance_name VARCHAR(200),
    music_file VARCHAR(255),
    duration INT, -- в секундах
    additional_info TEXT,
    status ENUM('draft', 'submitted', 'approved', 'rejected') DEFAULT 'draft',
    submitted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Таблица расписания выступлений
CREATE TABLE schedule (
    id INT AUTO_INCREMENT PRIMARY KEY,
    festival_id INT,
    application_id INT,
    stage VARCHAR(100) DEFAULT 'Main Stage',
    performance_date DATE,
    start_time TIME,
    end_time TIME,
    actual_start_time TIME,
    actual_end_time TIME,
    status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',
    order_number INT,
    notes TEXT,
    FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
);

-- Таблица оценок судей
CREATE TABLE scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT,
    judge_id INT,
    criterion VARCHAR(100), -- критерий оценки (техника, артистизм и т.д.)
    score DECIMAL(5,2),
    comment TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (schedule_id) REFERENCES schedule(id) ON DELETE CASCADE,
    FOREIGN KEY (judge_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_score (schedule_id, judge_id, criterion)
);

-- Таблица результатов
CREATE TABLE results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    schedule_id INT,
    category_id INT,
    total_score DECIMAL(10,2),
    rank INT,
    award_type ENUM('gold', 'silver', 'bronze', 'diploma') DEFAULT 'diploma',
    calculated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (schedule_id) REFERENCES schedule(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Таблица настроек фестиваля
CREATE TABLE festival_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    festival_id INT,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT,
    FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE,
    UNIQUE KEY unique_setting (festival_id, setting_key)
);

-- Таблица логов действий
CREATE TABLE activity_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(100),
    entity_type VARCHAR(50),
    entity_id INT,
    details TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Индексы для оптимизации поиска
CREATE INDEX idx_schedule_date ON schedule(performance_date, start_time);
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_teams_festival ON teams(festival_id);
CREATE INDEX idx_users_role ON users(role);

-- Данные для тестирования
INSERT INTO users (username, email, password_hash, role, full_name) VALUES
('admin', 'admin@colordance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'organizer', 'Администратор'),
('judge1', 'judge1@colordance.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'judge', 'Судья Иванов'),
('participant1', 'team1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'participant', 'Руководитель команды 1');

INSERT INTO festivals (name, description, start_date, end_date, location, status, created_by) VALUES
('ColorDance 2025 - Весна', 'Ежегодный фестиваль танцев', '2025-06-01', '2025-06-03', 'Москва, КЦ "Барвиха"', 'active', 1);

INSERT INTO categories (festival_id, name, age_group, style, duration_limit) VALUES
(1, 'Соло - Дети', 'children', 'Contemporary', 3),
(1, 'Дуэты - Юниоры', 'juniors', 'Jazz-Modern', 4),
(1, 'Группы - Взрослые', 'adults', 'Hip-Hop', 5);
