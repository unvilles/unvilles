<?php
require_once 'includes/config.php';

$appId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$type = $_GET['type'] ?? 'participant';

if ($appId <= 0) {
    die('Неверный ID заявки');
}

$app = getApplicationById($appId);
if (!$app) {
    die('Заявка не найдена');
}

$festival = null;
$pdo = getDBConnection();
$stmt = $pdo->prepare("SELECT * FROM festivals WHERE id = ?");
$stmt->execute([$app['festival_id']]);
$festival = $stmt->fetch();

$teamMembers = $app['type'] === 'team' ? getTeamMembers($appId) : [];
$danceNumbers = getDanceNumbers($appId);

// Определение заголовка в зависимости от типа диплома
$diplomaTitle = 'ДИПЛОМ';
$diplomaSubtitle = 'участника фестиваля';

if ($type === 'team') {
    $diplomaTitle = 'ДИПЛОМ';
    $diplomaSubtitle = 'танцевального коллектива';
} elseif ($type === 'leader') {
    $diplomaTitle = 'БЛАГОДАРНОСТЬ';
    $diplomaSubtitle = 'руководителю коллектива';
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Диплом - <?= htmlspecialchars($app['participant_name']) ?></title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Georgia', serif;
            background: linear-gradient(135deg, #0a0a0f 0%, #12121a 100%);
            min-height: 297mm;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .diploma-container {
            width: 210mm;
            height: 297mm;
            padding: 20mm;
            box-sizing: border-box;
            background: linear-gradient(135deg, rgba(18, 18, 26, 0.95), rgba(10, 10, 15, 0.95));
            border: 3mm solid #ff4d6d;
            box-shadow: 
                0 0 50px rgba(255, 77, 109, 0.3),
                inset 0 0 50px rgba(255, 77, 109, 0.1);
            position: relative;
            text-align: center;
            color: #ffffff;
        }
        
        .diploma-container::before {
            content: '';
            position: absolute;
            top: 5mm;
            left: 5mm;
            right: 5mm;
            bottom: 5mm;
            border: 1mm solid #00f5ff;
            pointer-events: none;
        }
        
        .neon-glow {
            text-shadow: 
                0 0 10px #ff4d6d,
                0 0 20px #ff4d6d,
                0 0 40px #ff4d6d;
        }
        
        .neon-glow-blue {
            text-shadow: 
                0 0 10px #00f5ff,
                0 0 20px #00f5ff,
                0 0 40px #00f5ff;
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .title {
            font-size: 48pt;
            font-weight: bold;
            color: #ff4d6d;
            margin: 0;
            letter-spacing: 10px;
        }
        
        .subtitle {
            font-size: 18pt;
            color: #00f5ff;
            margin-top: 10px;
            text-transform: uppercase;
            letter-spacing: 5px;
        }
        
        .content {
            margin: 50px 0;
        }
        
        .award-text {
            font-size: 16pt;
            color: #b0b0b0;
            margin-bottom: 30px;
        }
        
        .recipient-name {
            font-size: 36pt;
            font-weight: bold;
            color: #ffffff;
            margin: 30px 0;
            padding: 20px;
            border-top: 2px solid #ff4d6d;
            border-bottom: 2px solid #ff4d6d;
        }
        
        .festival-name {
            font-size: 24pt;
            color: #00f5ff;
            margin: 30px 0;
        }
        
        .details {
            font-size: 14pt;
            color: #b0b0b0;
            margin-top: 40px;
            line-height: 1.8;
        }
        
        .footer {
            position: absolute;
            bottom: 25mm;
            left: 0;
            right: 0;
            display: flex;
            justify-content: space-around;
            padding: 0 20mm;
        }
        
        .signature {
            text-align: center;
        }
        
        .signature-line {
            border-top: 1px solid #ff4d6d;
            width: 200px;
            margin: 10px auto;
        }
        
        .signature-text {
            font-size: 12pt;
            color: #b0b0b0;
        }
        
        .date {
            font-size: 14pt;
            color: #00f5ff;
            margin-top: 20px;
        }
        
        .decoration {
            position: absolute;
            font-size: 100pt;
            opacity: 0.1;
            color: #ff4d6d;
        }
        
        .decoration-tl { top: 30mm; left: 30mm; }
        .decoration-tr { top: 30mm; right: 30mm; transform: scaleX(-1); }
        .decoration-bl { bottom: 30mm; left: 30mm; transform: scaleY(-1); }
        .decoration-br { bottom: 30mm; right: 30mm; transform: scale(-1); }
        
        @media print {
            body {
                background: none;
            }
            .diploma-container {
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="diploma-container">
        <!-- Декоративные элементы -->
        <div class="decoration decoration-tl">★</div>
        <div class="decoration decoration-tr">★</div>
        <div class="decoration decoration-bl">★</div>
        <div class="decoration decoration-br">★</div>
        
        <!-- Заголовок -->
        <div class="header">
            <h1 class="title neon-glow"><?= $diplomaTitle ?></h1>
            <p class="subtitle neon-glow-blue"><?= $diplomaSubtitle ?></p>
        </div>
        
        <!-- Основной контент -->
        <div class="content">
            <p class="award-text">Награждается</p>
            
            <?php if ($type === 'team'): ?>
                <div class="recipient-name neon-glow"><?= htmlspecialchars($app['team_name']) ?></div>
            <?php elseif ($type === 'leader'): ?>
                <div class="recipient-name neon-glow"><?= htmlspecialchars($app['leader_name']) ?></div>
            <?php else: ?>
                <div class="recipient-name neon-glow"><?= htmlspecialchars($app['participant_name']) ?></div>
            <?php endif; ?>
            
            <p class="award-text">за участие в фестивале</p>
            
            <div class="festival-name neon-glow-blue">
                <?= htmlspecialchars($festival['name']) ?>
            </div>
            
            <?php if (count($danceNumbers) > 0): ?>
                <div class="details">
                    <?php foreach ($danceNumbers as $number): ?>
                        <div>Номер: "<?= htmlspecialchars($number['number_name']) ?>" (<?= htmlspecialchars($number['league']) ?>)</div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($type === 'team' && count($teamMembers) > 0): ?>
                <div class="details" style="margin-top: 20px;">
                    <strong>Состав коллектива:</strong><br>
                    <?php foreach ($teamMembers as $member): ?>
                        <?= htmlspecialchars($member['full_name']) ?><br>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <div class="date">
                <?= date('d.m.Y') ?>
            </div>
        </div>
        
        <!-- Подписи -->
        <div class="footer">
            <div class="signature">
                <div class="signature-line"></div>
                <div class="signature-text">Организатор фестиваля</div>
            </div>
            <div class="signature">
                <div class="signature-line"></div>
                <div class="signature-text">Главный судья</div>
            </div>
        </div>
    </div>
    
    <script>
        // Автоматическая печать при загрузке
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
