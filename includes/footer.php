    </main>

    <!-- Футер -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5 class="neon-title mb-3"><i class="bi bi-lightning-fill"></i> <?= APP_NAME ?></h5>
                    <p class="text-secondary">
                        Система управления фестивалями танцевального искусства.
                        Подавайте заявки, отслеживайте статусы и получайте дипломы онлайн.
                    </p>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="neon-title-blue mb-3">Быстрые ссылки</h5>
                    <ul class="list-unstyled">
                        <li><a href="/" class="text-decoration-none text-secondary hover-neon">Главная</a></li>
                        <li><a href="/gallery.php" class="text-decoration-none text-secondary hover-neon">Галерея</a></li>
                        <li><a href="/search.php" class="text-decoration-none text-secondary hover-neon">Поиск</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="/dashboard.php" class="text-decoration-none text-secondary hover-neon">Личный кабинет</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                
                <div class="col-md-4 mb-4">
                    <h5 class="neon-title-purple mb-3">Контакты</h5>
                    <ul class="list-unstyled text-secondary">
                        <li><i class="bi bi-envelope"></i> info@dancefestival.ru</li>
                        <li><i class="bi bi-telephone"></i> +7 (999) 000-00-00</li>
                        <li><i class="bi bi-geo-alt"></i> Москва, Россия</li>
                    </ul>
                    
                    <div class="mt-3">
                        <a href="#" class="text-secondary me-3 fs-4"><i class="bi bi-telegram"></i></a>
                        <a href="#" class="text-secondary me-3 fs-4"><i class="bi bi-vk"></i></a>
                        <a href="#" class="text-secondary fs-4"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
            </div>
            
            <hr class="neon-divider">
            
            <div class="text-center text-secondary">
                <p>&copy; <?= date('Y') ?> <?= APP_NAME ?>. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Glightbox JS -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/js/main.js"></script>
    
    <?php if (isset($pageScript)): ?>
        <script src="<?= $pageScript ?>"></script>
    <?php endif; ?>
</body>
</html>
