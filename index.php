<?php
require_once 'includes/config.php';

$pageTitle = 'Главная - ' . APP_NAME;
include 'includes/header.php';
?>

<!-- Hero секция -->
<section class="hero-section">
    <div class="container text-center position-relative" style="z-index: 1;">
        <h1 class="neon-title display-3 mb-4 fade-in">
            <i class="bi bi-lightning-fill"></i> Neon Dance Festival
        </h1>
        <p class="lead text-white mb-5 fade-in" style="max-width: 700px; margin: 0 auto;">
            Международная система управления фестивалями танцевального искусства.
            Подавайте заявки онлайн, отслеживайте статусы и получайте дипломы в неоновом стиле!
        </p>
        
        <div class="d-flex gap-3 justify-content-center fade-in">
            <?php if (!isLoggedIn()): ?>
                <a href="/register.php" class="btn btn-neon btn-lg">
                    <i class="bi bi-person-plus"></i> Регистрация
                </a>
                <a href="/login.php" class="btn btn-neon-blue btn-lg">
                    <i class="bi bi-box-arrow-in-right"></i> Вход
                </a>
            <?php else: ?>
                <a href="/dashboard.php" class="btn btn-neon btn-lg">
                    <i class="bi bi-person-circle"></i> Личный кабинет
                </a>
                <a href="/application.php" class="btn btn-neon-blue btn-lg">
                    <i class="bi bi-file-earmark-plus"></i> Подать заявку
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Преимущества -->
<section class="py-5">
    <div class="container">
        <h2 class="neon-title text-center mb-5 fade-in">
            <i class="bi bi-stars"></i> Преимущества системы
        </h2>
        
        <div class="row g-4">
            <div class="col-md-4 fade-in">
                <div class="card h-100 p-4">
                    <div class="text-center mb-3">
                        <i class="bi bi-speedometer2 fs-1" style="color: var(--neon-pink);"></i>
                    </div>
                    <h4 class="text-center mb-3">Быстрая подача заявок</h4>
                    <p class="text-secondary text-center">
                        Удобная форма подачи заявок на участие в фестивалях. 
                        Поддержка индивидуальных участников и коллективов.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4 fade-in">
                <div class="card h-100 p-4">
                    <div class="text-center mb-3">
                        <i class="bi bi-eye fs-1" style="color: var(--neon-blue);"></i>
                    </div>
                    <h4 class="text-center mb-3">Прозрачный статус</h4>
                    <p class="text-secondary text-center">
                        Отслеживайте статус вашей заявки в реальном времени. 
                        Уведомления об изменениях и результатах рассмотрения.
                    </p>
                </div>
            </div>
            
            <div class="col-md-4 fade-in">
                <div class="card h-100 p-4">
                    <div class="text-center mb-3">
                        <i class="bi bi-trophy fs-1" style="color: var(--neon-purple);"></i>
                    </div>
                    <h4 class="text-center mb-3">Электронные дипломы</h4>
                    <p class="text-secondary text-center">
                        Автоматическая генерация дипломов для участников и коллективов. 
                        Печать в формате A4 с неоновым дизайном.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Активные фестивали -->
<section class="py-5" style="background: rgba(18, 18, 26, 0.5);">
    <div class="container">
        <h2 class="neon-title-blue text-center mb-5 fade-in">
            <i class="bi bi-calendar-event"></i> Активные фестивали
        </h2>
        
        <?php
        $festivals = getActiveFestivals();
        if (count($festivals) > 0):
        ?>
            <div class="row g-4">
                <?php foreach ($festivals as $festival): ?>
                    <div class="col-md-6 col-lg-4 fade-in">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title neon-title"><?= htmlspecialchars($festival['name']) ?></h5>
                                <p class="card-text text-secondary">
                                    <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($festival['location']) ?>
                                </p>
                                <p class="card-text text-secondary">
                                    <i class="bi bi-calendar-range"></i> 
                                    <?= formatDate($festival['start_date']) ?> - <?= formatDate($festival['end_date']) ?>
                                </p>
                                <?php if ($festival['description']): ?>
                                    <p class="card-text text-secondary small">
                                        <?= htmlspecialchars($festival['description']) ?>
                                    </p>
                                <?php endif; ?>
                                
                                <?php if (isLoggedIn()): ?>
                                    <a href="/application.php?festival_id=<?= $festival['id'] ?>" class="btn btn-neon btn-sm mt-2">
                                        <i class="bi bi-plus-circle"></i> Подать заявку
                                    </a>
                                <?php else: ?>
                                    <a href="/login.php" class="btn btn-neon btn-sm mt-2">
                                        <i class="bi bi-box-arrow-in-right"></i> Войти для подачи
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center fade-in">
                <p class="text-secondary">В данный момент нет активных фестивалей.</p>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Как это работает -->
<section class="py-5">
    <div class="container">
        <h2 class="neon-title text-center mb-5 fade-in">
            <i class="bi bi-gear-wide-connected"></i> Как это работает
        </h2>
        
        <div class="row g-4">
            <div class="col-md-3 text-center fade-in">
                <div class="display-4 mb-3" style="color: var(--neon-pink);">1</div>
                <h5>Регистрация</h5>
                <p class="text-secondary">Создайте аккаунт и выберите роль участника или руководителя</p>
            </div>
            
            <div class="col-md-3 text-center fade-in">
                <div class="display-4 mb-3" style="color: var(--neon-blue);">2</div>
                <h5>Выбор фестиваля</h5>
                <p class="text-secondary">Выберите активный фестиваль для участия</p>
            </div>
            
            <div class="col-md-3 text-center fade-in">
                <div class="display-4 mb-3" style="color: var(--neon-purple);">3</div>
                <h5>Подача заявки</h5>
                <p class="text-secondary">Заполните форму и добавьте информацию о номерах</p>
            </div>
            
            <div class="col-md-3 text-center fade-in">
                <div class="display-4 mb-3" style="color: var(--neon-green);">4</div>
                <h5>Получение диплома</h5>
                <p class="text-secondary">После одобрения получите электронный диплом</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
