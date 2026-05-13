<?php
/**
 * index.php - Главная страница сайта
 */
$pageTitle = 'Главная';
require_once 'header.php';

// Получаем активные фестивали
try {
    $stmt = $pdo->query("SELECT * FROM festivals WHERE is_active = 1 ORDER BY start_date ASC LIMIT 3");
    $activeFestivals = $stmt->fetchAll();
} catch (PDOException $e) {
    $activeFestivals = [];
}
?>

<!-- Hero секция -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="fade-in-up">🎭 ColorDance Festival</h1>
                <p class="fade-in-up" style="animation-delay: 0.2s;">
                    Международный фестиваль танцевального искусства, где встречаются таланты, 
                    энергия и творчество! Присоединяйтесь к нам и станьте частью большого праздника танца.
                </p>
                <div class="mt-4 fade-in-up" style="animation-delay: 0.4s;">
                    <?php if (isLoggedIn()): ?>
                        <a href="apply.php" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-plus-circle me-2"></i>Подать заявку
                        </a>
                        <a href="dashboard.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user me-2"></i>Личный кабинет
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn btn-light btn-lg me-3">
                            <i class="fas fa-user-plus me-2"></i>Регистрация
                        </a>
                        <a href="login.php" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Вход
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- О фестивале -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">О фестивале</h2>
            <p class="text-muted">Уже более 5 лет мы объединяем лучших танцоров страны</p>
        </div>
        
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="card h-100 p-4">
                    <div class="display-4 mb-3">🏆</div>
                    <h3 class="fw-bold text-primary">5+ лет</h3>
                    <p class="text-muted mb-0">Успешной работы</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card h-100 p-4">
                    <div class="display-4 mb-3">👥</div>
                    <h3 class="fw-bold text-primary">2000+</h3>
                    <p class="text-muted mb-0">Участников</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card h-100 p-4">
                    <div class="display-4 mb-3">💃</div>
                    <h3 class="fw-bold text-primary">50+</h3>
                    <p class="text-muted mb-0">Коллективов</p>
                </div>
            </div>
            <div class="col-md-3 text-center">
                <div class="card h-100 p-4">
                    <div class="display-4 mb-3">🎯</div>
                    <h3 class="fw-bold text-primary">15+</h3>
                    <p class="text-muted mb-0">Номинаций</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Видео превью -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Посмотрите, как это было</h2>
            <p class="text-muted">Яркие моменты прошлых фестивалей</p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="ratio ratio-16x9 rounded-3 overflow-hidden shadow">
                    <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="ColorDance Festival" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Активные фестивали -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Ближайшие фестивали</h2>
            <p class="text-muted">Выберите фестиваль и подайте заявку прямо сейчас</p>
        </div>
        
        <?php if (empty($activeFestivals)): ?>
            <div class="text-center py-5">
                <p class="text-muted">В данный момент нет активных фестивалей для подачи заявок.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($activeFestivals as $festival): ?>
                    <div class="col-md-4">
                        <div class="card h-100">
                            <?php if ($festival['poster']): ?>
                                <img src="<?php echo e($festival['poster']); ?>" class="card-img-top" alt="<?php echo e($festival['name']); ?>">
                            <?php else: ?>
                                <img src="https://images.unsplash.com/photo-1504609773096-104ff2c73ba4?w=600&h=400&fit=crop" class="card-img-top" alt="Festival">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title fw-bold"><?php echo e($festival['name']); ?></h5>
                                <p class="card-text text-muted">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    <?php echo date('d.m.Y', strtotime($festival['start_date'])); ?> - 
                                    <?php echo date('d.m.Y', strtotime($festival['end_date'])); ?>
                                    <br>
                                    <i class="fas fa-map-marker-alt me-2"></i>
                                    <?php echo e($festival['location']); ?>
                                </p>
                                <?php if ($festival['description']): ?>
                                    <p class="card-text small"><?php echo e(mb_substr($festival['description'], 0, 100)); ?>...</p>
                                <?php endif; ?>
                                <a href="apply.php?festival_id=<?php echo $festival['id']; ?>" class="btn btn-primary w-100">
                                    <i class="fas fa-paper-plane me-2"></i>Подать заявку
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Галерея миниатюры -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Галерея</h2>
            <p class="text-muted">Фотографии с наших мероприятий</p>
        </div>
        
        <div class="row g-3">
            <div class="col-md-4 col-sm-6">
                <div class="gallery-item">
                    <a href="https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=800" class="glightbox" data-gallery="gallery">
                        <img src="https://images.unsplash.com/photo-1508700929628-666bc8bd84ea?w=400&h=300&fit=crop" alt="Dance 1">
                    </a>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="gallery-item">
                    <a href="https://images.unsplash.com/photo-1547153760-18fc86324498?w=800" class="glightbox" data-gallery="gallery">
                        <img src="https://images.unsplash.com/photo-1547153760-18fc86324498?w=400&h=300&fit=crop" alt="Dance 2">
                    </a>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="gallery-item">
                    <a href="https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=800" class="glightbox" data-gallery="gallery">
                        <img src="https://images.unsplash.com/photo-1518834107812-67b0b7c58434?w=400&h=300&fit=crop" alt="Dance 3">
                    </a>
                </div>
            </div>
        </div>
        
        <div class="text-center mt-4">
            <a href="gallery.php" class="btn btn-outline-primary">
                <i class="fas fa-images me-2"></i>Смотреть всю галерею
            </a>
        </div>
    </div>
</section>

<!-- Соцсети -->
<section class="py-5">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">Мы в соцсетях</h2>
        <div class="social-icons justify-center d-flex">
            <a href="#" class="me-3"><i class="fab fa-vk fa-2x"></i></a>
            <a href="#" class="me-3"><i class="fab fa-telegram fa-2x"></i></a>
            <a href="#" class="me-3"><i class="fab fa-youtube fa-2x"></i></a>
            <a href="#"><i class="fab fa-instagram fa-2x"></i></a>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
