<?php
/**
 * gallery.php - Страница галереи
 */
$pageTitle = 'Галерея';
$enableGallery = true;
require_once 'header.php';

// Пример фотографий (в реальном проекте можно загружать из БД)
$galleryImages = [
    ['url' => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=800', 'thumb' => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=400&h=300&fit=crop', 'title' => 'Выступление 1'],
    ['url' => 'https://images.unsplash.com/photo-1547153760-18fc86324498?w=800', 'thumb' => 'https://images.unsplash.com/photo-1547153760-18fc86324498?w=400&h=300&fit=crop', 'title' => 'Выступление 2'],
    ['url' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=800', 'thumb' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=400&h=300&fit=crop', 'title' => 'Выступление 3'],
    ['url' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?w=800', 'thumb' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?w=400&h=300&fit=crop', 'title' => 'Фестиваль 2024'],
    ['url' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?w=800', 'thumb' => 'https://images.unsplash.com/photo-1524594152303-9fd13543fe6e?w=400&h=300&fit=crop', 'title' => 'Танец'],
    ['url' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=800', 'thumb' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=400&h=300&fit=crop', 'title' => 'Концерт'],
    ['url' => 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?w=800', 'thumb' => 'https://images.unsplash.com/photo-1509248961158-e54f6934749c?w=400&h=300&fit=crop', 'title' => 'На сцене'],
    ['url' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=800', 'thumb' => 'https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?w=400&h=300&fit=crop', 'title' => 'Хореография'],
    ['url' => 'https://images.unsplash.com/photo-1546484396-fb3b63c79447?w=800', 'thumb' => 'https://images.unsplash.com/photo-1546484396-fb3b63c79447?w=400&h=300&fit=crop', 'title' => 'Балет'],
];
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold">📸 Галерея фестиваля</h1>
        <p class="text-muted">Яркие моменты наших мероприятий</p>
    </div>
    
    <div class="row g-4">
        <?php foreach ($galleryImages as $image): ?>
            <div class="col-lg-4 col-md-6">
                <div class="gallery-item card">
                    <a href="<?php echo e($image['url']); ?>" class="glightbox" data-gallery="gallery" title="<?php echo e($image['title']); ?>">
                        <img src="<?php echo e($image['thumb']); ?>" class="card-img-top" alt="<?php echo e($image['title']); ?>">
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Видео секция -->
    <div class="mt-5 pt-5 border-top">
        <h2 class="fw-bold text-center mb-4">🎬 Видео с фестивалей</h2>
        
        <div class="row g-4">
            <div class="col-md-6">
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video 1" allowfullscreen></iframe>
                </div>
                <p class="text-center mt-2 fw-bold">Открытие фестиваля 2024</p>
            </div>
            <div class="col-md-6">
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video 2" allowfullscreen></iframe>
                </div>
                <p class="text-center mt-2 fw-bold">Финальный гала-концерт</p>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
