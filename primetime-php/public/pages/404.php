<?php
/**
 * Страница 404
 */

$pageTitle = 'Страница не найдена';

ob_start();
?>

<div class="container py-5">
    <div class="text-center" style="padding: 4rem 0;">
        <h1 style="font-size: 8rem; font-weight: 800; color: var(--gray-300); line-height: 1;">404</h1>
        <h2 style="font-size: 2rem; margin-bottom: 1rem;">Страница не найдена</h2>
        <p class="text-muted mb-4" style="max-width: 500px; margin-left: auto; margin-right: auto;">
            К сожалению, страница, которую вы ищете, не существует или была перемещена.
        </p>
        <div style="display: flex; gap: 1rem; justify-content: center;">
            <a href="/" class="btn btn-primary">На главную</a>
            <a href="/events" class="btn btn-secondary">Мероприятия</a>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
