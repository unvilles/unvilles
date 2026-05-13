<?php
/**
 * Проверка дипломов
 */

require_once SRC_PATH . '/models/Diploma.php';

$diplomaModel = new Diploma();
$result = null;
$error = '';
$verificationLogged = false;

// Обработка формы проверки
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['verification_code'] ?? '');
    $diplomaNumber = sanitize($_POST['diploma_number'] ?? '');
    
    if (empty($code) && empty($diplomaNumber)) {
        $error = 'Введите код проверки или номер диплома';
    } else {
        if (!empty($code)) {
            $result = $diplomaModel->findByVerificationCode($code);
        } elseif (!empty($diplomaNumber)) {
            $result = $diplomaModel->findByDiplomaNumber($diplomaNumber);
        }
        
        // Логирование проверки
        if ($result) {
            $diplomaModel->logVerification(
                $result['id'],
                $code ?: $diplomaNumber,
                true,
                $_SERVER['REMOTE_ADDR'] ?? null,
                $_SERVER['HTTP_USER_AGENT'] ?? null
            );
            $verificationLogged = true;
        }
    }
}

$pageTitle = 'Проверка дипломов';
$currentPage = 'diplomas';

ob_start();
?>

<div class="container py-5">
    <div style="max-width: 600px; margin: 0 auto;">
        <h1 class="text-center mb-4" style="font-size: 2rem; font-weight: 700;">Проверка подлинности диплома</h1>
        <p class="text-center text-muted mb-4">
            Введите код проверки или номер диплома для подтверждения его подлинности
        </p>
        
        <?php if ($error): ?>
            <div class="alert alert-error">
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>
        
        <?php if ($result): ?>
            <!-- Результат проверки -->
            <div class="card" style="border-top: 4px solid var(--success-color);">
                <div class="card-body">
                    <div class="alert alert-success mb-4">
                        <strong>✓ Диплом подлинный!</strong>
                    </div>
                    
                    <div style="display: grid; gap: 1.5rem;">
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem;">Номер диплома</div>
                            <div style="font-size: 1.25rem; font-weight: 600;"><?php echo htmlspecialchars($result['diploma_number']); ?></div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">ФИО получателя</div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($result['last_name'] . ' ' . $result['first_name']); ?></div>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">Команда/Коллектив</div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($result['team_name'] ?? '—'); ?></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="text-muted" style="font-size: 0.875rem;">Мероприятие</div>
                            <div style="font-weight: 500;"><?php echo htmlspecialchars($result['event_title']); ?></div>
                            <div class="text-muted" style="font-size: 0.875rem;"><?php echo formatDate($result['event_date']); ?></div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">Категория/Номинация</div>
                                <div style="font-weight: 500;"><?php echo htmlspecialchars($result['category_name'] ?? '—'); ?></div>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">Призовое место</div>
                                <div style="font-weight: 500;">
                                    <?php
                                    $places = ['1' => 'I место', '2' => 'II место', '3' => 'III место', 'diploma' => 'Дипломант'];
                                    echo htmlspecialchars($places[$result['prize_place']] ?? 'Участник');
                                    ?>
                                </div>
                            </div>
                        </div>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">Сумма баллов</div>
                                <div style="font-weight: 500;"><?php echo number_format($result['total_score'], 2); ?></div>
                            </div>
                            <div>
                                <div class="text-muted" style="font-size: 0.875rem;">Ранг в категории</div>
                                <div style="font-weight: 500;">#<?php echo $result['rank']; ?></div>
                            </div>
                        </div>
                        
                        <?php if (!empty($result['file_path'])): ?>
                            <div class="mt-4">
                                <a href="<?php echo htmlspecialchars($result['file_path']); ?>" 
                                   class="btn btn-primary" target="_blank">
                                    📄 Скачать диплом (PDF)
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <button onclick="window.print()" class="btn btn-secondary">
                    🖨 Распечатать справку
                </button>
            </div>
            
        <?php else: ?>
            <!-- Форма проверки -->
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="" data-validate>
                        <div class="form-group">
                            <label class="form-label" for="verification_code">Код проверки</label>
                            <input type="text" id="verification_code" name="verification_code" 
                                   class="form-control" 
                                   value="<?php echo htmlspecialchars($_POST['verification_code'] ?? ''); ?>"
                                   placeholder="Введите код из диплома"
                                   style="font-family: monospace; font-size: 1.1rem; letter-spacing: 2px;">
                            <small class="text-muted">Длинная строка символов, указанная в дипломе</small>
                        </div>
                        
                        <div class="auth-divider">или</div>
                        
                        <div class="form-group">
                            <label class="form-label" for="diploma_number">Номер диплома</label>
                            <input type="text" id="diploma_number" name="diploma_number" 
                                   class="form-control"
                                   value="<?php echo htmlspecialchars($_POST['diploma_number'] ?? ''); ?>"
                                   placeholder="Например: PT000123"
                                   style="font-family: monospace; font-size: 1.1rem;">
                            <small class="text-muted">Формат: буквы + цифры</small>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                            🔍 Проверить диплом
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Информация о проверке -->
        <div class="card mt-4" style="background: var(--gray-50); border: none;">
            <div class="card-body">
                <h3 style="font-size: 1.1rem; margin-bottom: 1rem;">ℹ️ О проверке дипломов</h3>
                <ul style="color: var(--gray-600); font-size: 0.875rem; line-height: 1.8;">
                    <li>Все дипломы имеют уникальный код проверки и номер</li>
                    <li>Проверка занимает несколько секунд</li>
                    <li>Результат проверки показывает полную информацию о награде</li>
                    <li>Каждая проверка фиксируется в системе</li>
                    <li>При возникновении вопросов обратитесь к организаторам мероприятия</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'layout.php';
?>
