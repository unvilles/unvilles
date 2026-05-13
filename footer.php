<?php
/**
 * Footer - общий подвал сайта
 */
?>
    <!-- Футер -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5><i class="fas fa-theater-masks me-2"></i>ColorDance Festival</h5>
                    <p class="text-muted">Ежегодный международный фестиваль танцевального искусства. Объединяем таланты со всего мира с 2019 года.</p>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h5>Контакты</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-phone me-2"></i>+7 (999) 123-45-67</li>
                        <li><i class="fas fa-envelope me-2"></i>info@colordance.ru</li>
                        <li><i class="fas fa-map-marker-alt me-2"></i>Москва, ул. Танцевальная, 1</li>
                    </ul>
                </div>
                
                <div class="col-lg-4 mb-4">
                    <h5>Мы в соцсетях</h5>
                    <div class="social-icons">
                        <a href="#"><i class="fab fa-vk"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
            </div>
            
            <hr class="my-4" style="border-color: rgba(255,255,255,0.1);">
            
            <div class="text-center text-muted">
                <p class="mb-0">&copy; <?php echo date('Y'); ?> ColorDance Festival. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- GLightbox -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    
    <!-- Основные скрипты -->
    <script src="script.js"></script>
    
    <!-- Инициализация галереи -->
    <?php if (isset($enableGallery) && $enableGallery): ?>
    <script>
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
            autoplayVideos: true
        });
    </script>
    <?php endif; ?>
</body>
</html>
