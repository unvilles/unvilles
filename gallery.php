<?php
require_once 'includes/config.php';

$pageTitle = 'Галерея - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="neon-title text-center mb-5 fade-in">
        <i class="bi bi-images"></i> Галерея фестиваля
    </h1>
    
    <!-- Фотографии -->
    <div class="row g-4 mb-5">
        <div class="col-12">
            <h2 class="neon-title-blue mb-4 fade-in">
                <i class="bi bi-camera"></i> Фотографии
            </h2>
        </div>
        
        <?php
        $photos = [
            ['url' => 'https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?w=800', 'title' => 'Выступление на сцене'],
            ['url' => 'https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=800', 'title' => 'Танцевальный номер'],
            ['url' => 'https://images.unsplash.com/photo-1547153760-18fc86324498?w=800', 'title' => 'Яркие костюмы'],
            ['url' => 'https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=800', 'title' => 'Групповой танец'],
            ['url' => 'https://images.unsplash.com/photo-1535525153412-5a42439a210d?w=800', 'title' => 'Сольное выступление'],
            ['url' => 'https://images.unsplash.com/photo-1505236858219-8359eb29e329?w=800', 'title' => 'Награждение'],
        ];
        
        foreach ($photos as $photo):
        ?>
            <div class="col-md-6 col-lg-4 fade-in">
                <div class="gallery-item">
                    <a href="<?= $photo['url'] ?>" class="glightbox" data-gallery="gallery-images" data-title="<?= $photo['title'] ?>">
                        <img src="<?= $photo['url'] ?>" alt="<?= $photo['title'] ?>" class="img-fluid w-100" style="height: 250px; object-fit: cover;">
                    </a>
                </div>
                <p class="text-center text-secondary mt-2"><?= $photo['title'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
    
    <!-- Видео -->
    <div class="row g-4">
        <div class="col-12">
            <h2 class="neon-title-purple mb-4 fade-in">
                <i class="bi bi-camera-video"></i> Видеозаписи
            </h2>
        </div>
        
        <?php
        $videos = [
            ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'title' => 'Лучшие моменты фестиваля'],
            ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'title' => 'Открытие фестиваля'],
            ['url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ', 'title' => 'Финальный гала-концерт'],
        ];
        
        foreach ($videos as $video):
        ?>
            <div class="col-md-4 fade-in">
                <div class="gallery-item">
                    <a href="<?= $video['url'] ?>" class="glightbox" data-gallery="gallery-videos" data-title="<?= $video['title'] ?>">
                        <div class="ratio ratio-16x9">
                            <img src="https://img.youtube.com/vi/dQw4w9WgXcQ/maxresdefault.jpg" alt="<?= $video['title'] ?>" class="w-100 h-100" style="object-fit: cover;">
                            <div class="position-absolute top-50 start-50 translate-middle">
                                <i class="bi bi-play-circle-fill fs-1" style="color: var(--neon-pink);"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <p class="text-center text-secondary mt-2"><?= $video['title'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lightbox = GLightbox({
        selector: '.glightbox',
        touchNavigation: true,
        loop: true,
        autoplayVideos: true
    });
});
</script>

<?php include 'includes/footer.php'; ?>
