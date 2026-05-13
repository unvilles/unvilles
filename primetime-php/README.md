# PrimeTime Clone - PHP версия

Полнофункциональный аналог платформы PrimeTime.today для организации и проведения мероприятий, конкурсов и фестивалей.

## 📋 Возможности

### Для участников:
- Регистрация и личный кабинет
- Поиск и просмотр мероприятий
- Подача заявок на участие онлайн
- Загрузка документов и фонограмм
- Просмотр результатов и дипломов

### Для организаторов:
- Создание и управление мероприятиями
- Настройка категорий и номинаций
- Управление заявками (одобрение/отклонение)
- Формирование расписания выступлений
- Назначение судей

### Для судей:
- Оценка выступлений по критериям
- Ввод баллов и комментариев
- Просмотр результатов

### Автоматизация:
- Авторасчёт результатов
- Определение призёров
- Генерация дипломов с уникальными кодами
- Онлайн-проверка подлинности дипломов

## 🏗️ Структура проекта

```
primetime-php/
├── config/                 # Конфигурация
│   └── config.php
├── sql/                    # SQL схемы
│   └── schema.sql
├── src/
│   ├── models/            # Модели данных
│   │   ├── Database.php
│   │   ├── User.php
│   │   ├── Event.php
│   │   ├── Application.php
│   │   ├── Result.php
│   │   └── Diploma.php
│   ├── middleware/        # Промежуточное ПО
│   │   └── Auth.php
│   ├── controllers/       # Контроллеры
│   └── services/          # Сервисы
├── public/
│   ├── css/
│   │   └── style.css
│   ├── js/
│   │   └── main.js
│   ├── uploads/           # Загруженные файлы
│   │   ├── documents/
│   │   ├── diplomas/
│   │   └── phonograms/
│   └── pages/             # Страницы
│       ├── layout.php
│       ├── index.php
│       ├── 404.php
│       ├── auth/
│       ├── events/
│       ├── applications/
│       └── ...
├── index.php              # Точка входа
└── README.md
```

## 🚀 Установка

### Требования:
- PHP 7.4 или выше
- MySQL 5.7+ / MariaDB 10.3+
- Веб-сервер (Apache/Nginx)

### 1. Клонирование и настройка

```bash
cd /workspace/primetime-php
```

### 2. Настройка базы данных

```bash
mysql -u root -p < sql/schema.sql
```

Или импортируйте `sql/schema.sql` через phpMyAdmin.

### 3. Конфигурация

Отредактируйте `config/config.php` или установите переменные окружения:

```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=primetime_db
DB_USER=root
DB_PASSWORD=your_password

APP_URL=http://localhost
APP_DEBUG=true
```

### 4. Настройка веб-сервера

#### Apache (.htaccess):
```apache
RewriteEngine On
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d
RewriteRule ^(.*)$ index.php [QSA,L]
```

#### Nginx:
```nginx
server {
    listen 80;
    server_name localhost;
    root /workspace/primetime-php/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php7.4-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }
}
```

### 5. Права доступа

```bash
chmod -R 755 /workspace/primetime-php
chmod -R 777 /workspace/primetime-php/public/uploads
```

## 👤 Учётные данные по умолчанию

**Администратор:**
- Email: `admin@primetime.local`
- Пароль: `admin123`

## 📊 База данных

### Основные таблицы:
- `users` - пользователи (участники, организаторы, судьи, админы)
- `events` - мероприятия
- `categories` - категории/номинации
- `criteria` - критерии оценки
- `applications` - заявки участников
- `application_files` - файлы заявок
- `schedule` - расписание выступлений
- `judges` - судьи мероприятий
- `scores` - оценки судей
- `results` - результаты
- `diplomas` - дипломы
- `diploma_verifications` - логи проверок дипломов
- `settings` - настройки системы
- `activity_logs` - журнал действий
- `notifications` - уведомления

## 🔐 Роли пользователей

| Роль | Права |
|------|-------|
| `admin` | Полный доступ ко всем функциям |
| `organizer` | Создание мероприятий, управление заявками, расписанием |
| `judge` | Просмотр выступлений, ввод оценок |
| `participant` | Подача заявок, просмотр результатов |

## 🎯 API Endpoints

RESTful API доступен по следующим адресам:

- `GET /api/events` - список мероприятий
- `POST /api/applications` - создание заявки
- `GET /api/results?event_id=X` - результаты мероприятия
- `POST /api/scores` - добавление оценки

## 📁 Загрузка файлов

Поддерживаемые типы файлов:
- Документы: PDF, DOC, DOCX
- Изображения: JPG, JPEG, PNG
- Аудио: MP3, WAV
- Видео: MP4

Максимальный размер: 10 MB (настраивается в конфиге)

## 🔒 Безопасность

- Хеширование паролей (bcrypt)
- CSRF-токены для форм
- Защита от XSS атак
- Валидация входных данных
- Сессионная авторизация
- Логирование действий пользователей

## 🛠️ Разработка

### Добавление новой страницы:

1. Создайте файл в `public/pages/your-page.php`
2. Используйте шаблон `layout.php`
3. Добавьте маршрут в `index.php`

### Добавление модели:

```php
<?php
require_once __DIR__ . '/Database.php';

class YourModel {
    private $db;
    
    public function __construct() {
        $this->db = Database::getInstance();
    }
    
    // Ваши методы
}
```

## 📝 Лицензия

Проект создан в образовательных целях.

## 🤝 Поддержка

Вопросы и предложения направляйте на info@primetime.local

---

**PrimeTime Clone** © 2024 - Платформа для организации мероприятий
