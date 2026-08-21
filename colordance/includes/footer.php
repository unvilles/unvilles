    </main>

    <footer class="main-footer">
        <div class="container footer-content">
            <div class="footer-section">
                <h3>ColorDance</h3>
                <p>Фестиваль танцевального искусства</p>
            </div>
            <div class="footer-section">
                <h4>Контакты</h4>
                <p>Email: info@colordance.com</p>
                <p>Тел: +7 (999) 000-00-00</p>
            </div>
            <div class="footer-section">
                <h4>Мы в соцсетях</h4>
                <div class="social-links">
                    <a href="#" class="social-link">VK</a>
                    <a href="#" class="social-link">Telegram</a>
                </div>
            </div>
        </div>
        <div class="container copyright">
            <p>&copy; <?php echo date('Y'); ?> ColorDance Festival. Все права защищены.</p>
        </div>
    </footer>

    <script src="<?php echo SITE_URL; ?>/js/main.js"></script>
    <?php if (isset($additionalScripts)): ?>
        <?php foreach ($additionalScripts as $script): ?>
            <script src="<?php echo SITE_URL . '/' . $script; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
