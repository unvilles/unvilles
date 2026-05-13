<?php
/**
 * Скрипт установки базы данных и создания тестовых данных
 * Запустить один раз при первом запуске сайта, затем удалить
 */

require_once 'config.php';

// Отключаем проверки сессии для установщика
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

echo "<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Установка ColorDance Festival</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css' rel='stylesheet'>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .install-box { background: white; padding: 40px; border-radius: 20px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); max-width: 600px; }
        .success { color: #28a745; }
        .error { color: #dc3545; }
        h1 { color: #ff4d6d; }
    </style>
</head>
<body>
    <div class='install-box'>
        <h1 class='text-center mb-4'>🎭 Установка ColorDance Festival</h1>
        <div id='output'></div>
    </div>
    <script>
        const output = document.getElementById('output');
        let html = '';
        
        function addLog(message, type = 'info') {
            const className = type === 'error' ? 'text-danger' : (type === 'success' ? 'text-success' : 'text-muted');
            html += `<p class='${className}'>${message}</p>`;
            output.innerHTML = html;
        }
        
        async function runInstall() {
            try {
                addLog('Начало установки...', 'info');
                
                const response = await fetch('install.php?action=run', { method: 'POST' });
                const result = await response.json();
                
                if (result.success) {
                    result.messages.forEach(msg => {
                        addLog(msg.text, msg.type);
                    });
                    addLog('<strong>✅ Установка завершена успешно!</strong><br>Теперь удалите файл install.php и перейдите на <a href=\"index.php\">главную страницу</a>.', 'success');
                } else {
                    addLog('❌ Ошибка: ' + result.error, 'error');
                }
            } catch (e) {
                addLog('❌ Ошибка соединения: ' + e.message, 'error');
            }
        }
        
        runInstall();
    </script>
</body>
</html>";

// Обработка запроса на установку
if (isset($_GET['action']) && $_GET['action'] === 'run' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');
    
    $messages = [];
    
    try {
        // Создание таблицы users
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) UNIQUE NOT NULL,
            email VARCHAR(255) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            role ENUM('user','owner','admin') DEFAULT 'user',
            phone VARCHAR(20),
            city VARCHAR(100),
            birth_date DATE,
            team_name VARCHAR(200),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);
        $messages[] = ['text' => '✅ Таблица users создана', 'type' => 'success'];
        
        // Создание таблицы festivals
        $sql = "CREATE TABLE IF NOT EXISTS festivals (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(200) NOT NULL,
            start_date DATE NOT NULL,
            end_date DATE NOT NULL,
            location VARCHAR(300) NOT NULL,
            description TEXT,
            is_active TINYINT(1) DEFAULT 0,
            poster VARCHAR(255)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);
        $messages[] = ['text' => '✅ Таблица festivals создана', 'type' => 'success'];
        
        // Создание таблицы applications
        $sql = "CREATE TABLE IF NOT EXISTS applications (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            festival_id INT NOT NULL,
            status ENUM('pending','accepted','rejected') DEFAULT 'pending',
            participant_type ENUM('individual','team') DEFAULT 'individual',
            team_name VARCHAR(200),
            members_count INT DEFAULT 1,
            full_name VARCHAR(200) NOT NULL,
            age INT NOT NULL,
            dance_style VARCHAR(50) NOT NULL,
            experience TEXT,
            additional_info TEXT,
            contact_phone VARCHAR(20) NOT NULL,
            contact_email VARCHAR(255) NOT NULL,
            leader_name VARCHAR(200),
            leader_phone VARCHAR(20),
            leader_email VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (festival_id) REFERENCES festivals(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);
        $messages[] = ['text' => '✅ Таблица applications создана', 'type' => 'success'];
        
        // Создание таблицы team_members
        $sql = "CREATE TABLE IF NOT EXISTS team_members (
            id INT AUTO_INCREMENT PRIMARY KEY,
            application_id INT NOT NULL,
            full_name VARCHAR(200) NOT NULL,
            FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);
        $messages[] = ['text' => '✅ Таблица team_members создана', 'type' => 'success'];
        
        // Создание таблицы dance_numbers
        $sql = "CREATE TABLE IF NOT EXISTS dance_numbers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            application_id INT NOT NULL,
            number_name VARCHAR(200) NOT NULL,
            league VARCHAR(50) NOT NULL,
            FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $pdo->exec($sql);
        $messages[] = ['text' => '✅ Таблица dance_numbers создана', 'type' => 'success'];
        
        // Создание тестового администратора
        $adminPassword = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = 'admin'");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
            $stmt->execute(['admin', 'admin@colordance.com', $adminPassword, 'admin']);
            $messages[] = ['text' => '✅ Создан тестовый администратор (логин: admin, пароль: admin123)', 'type' => 'success'];
        } else {
            $messages[] = ['text' => 'ℹ️ Администратор уже существует', 'type' => 'info'];
        }
        
        // Создание тестового фестиваля
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM festivals");
        $stmt->execute();
        if ($stmt->fetchColumn() == 0) {
            $stmt = $pdo->prepare("INSERT INTO festivals (name, start_date, end_date, location, description, is_active) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([
                'ColorDance Fest 2025',
                '2025-07-10',
                '2025-07-12',
                'Москва, ДК Горбунова',
                'Ежегодный международный фестиваль танцевального искусства. Более 50 коллективов, 15 номинаций, лучшие хореографы страны.',
                1
            ]);
            $messages[] = ['text' => '✅ Создан тестовый фестиваль "ColorDance Fest 2025"', 'type' => 'success'];
        } else {
            $messages[] = ['text' => 'ℹ️ Фестивали уже существуют', 'type' => 'info'];
        }
        
        echo json_encode(['success' => true, 'messages' => $messages]);
        
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
    
    exit;
}
