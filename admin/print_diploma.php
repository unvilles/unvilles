<?php
/**
 * admin/print_diploma.php - Печать дипломов
 */
require_once '../config.php';

// Проверка прав администратора
if (!isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$appId = $_GET['id'] ?? 0;
$type = $_GET['type'] ?? 'individual'; // individual, team, thank

// Получаем данные заявки
try {
    $stmt = $pdo->prepare("
        SELECT a.*, f.name as festival_name, f.start_date, f.end_date, f.location,
               u.username as user_username
        FROM applications a
        JOIN festivals f ON a.festival_id = f.id
        JOIN users u ON a.user_id = u.id
        WHERE a.id = ?
    ");
    $stmt->execute([$appId]);
    $app = $stmt->fetch();
    
    if (!$app) {
        die('Заявка не найдена');
    }
    
    // Участники коллектива
    if ($app['participant_type'] === 'team') {
        $stmt = $pdo->prepare("SELECT full_name FROM team_members WHERE application_id = ?");
        $stmt->execute([$appId]);
        $teamMembers = $stmt->fetchAll(PDO::FETCH_COLUMN);
    } else {
        $teamMembers = [];
    }
    
    // Танцевальные номера
    $stmt = $pdo->prepare("SELECT number_name, league FROM dance_numbers WHERE application_id = ?");
    $stmt->execute([$appId]);
    $danceNumbers = $stmt->fetchAll();
    
} catch (PDOException $e) {
    die('Ошибка при загрузке данных');
}

// Формируем содержимое диплома
$diplomaTitle = '';
$diplomaText = '';
$recipientName = '';

switch ($type) {
    case 'individual':
        $diplomaTitle = 'ДИПЛОМ';
        $recipientName = $app['full_name'];
        $nomination = match($app['dance_style']) {
            'hiphop' => 'Hip-Hop',
            'contemporary' => 'Contemporary',
            'ballet' => 'Ballet',
            'breakdance' => 'Breakdance',
            'jazz' => 'Jazz',
            'folk' => 'Folk',
            default => 'Танцевальное искусство'
        };
        
        $numbersList = '';
        foreach ($danceNumbers as $num) {
            $numbersList .= "<li>{$num['number_name']} (лига {$num['league']})</li>";
        }
        
        $diplomaText = "
            <p class='mt-4'>Награждается</p>
            <h2 class='recipient-name'>{$recipientName}</h2>
            <p>за участие в фестивале <strong>'" . e($app['festival_name']) . "'</strong></p>
            <p>Номинация: <strong>{$nomination}</strong></p>
            <p class='mt-3'>Танцевальные номера:</p>
            <ul class='numbers-list'>{$numbersList}</ul>
        ";
        break;
        
    case 'team':
        $diplomaTitle = 'ДИПЛОМ КОЛЛЕКТИВА';
        $recipientName = $app['team_name'] ?: 'Танцевальный коллектив';
        
        $membersList = '';
        foreach ($teamMembers as $member) {
            $membersList .= "<li>" . e($member) . "</li>";
        }
        
        $numbersList = '';
        foreach ($danceNumbers as $num) {
            $numbersList .= "<li>{$num['number_name']} (лига {$num['league']})</li>";
        }
        
        $diplomaText = "
            <p class='mt-4'>Награждается танцевальный коллектив</p>
            <h2 class='recipient-name'>{$recipientName}</h2>
            <p>за участие в фестивале <strong>'" . e($app['festival_name']) . "'</strong></p>
            <p>Руководитель: <strong>" . e($app['leader_name'] ?: $app['full_name']) . "</strong></p>
            <p class='mt-3'>Состав коллектива:</p>
            <ul class='members-list'>{$membersList}</ul>
            <p class='mt-3'>Танцевальные номера:</p>
            <ul class='numbers-list'>{$numbersList}</ul>
        ";
        break;
        
    case 'thank':
        $diplomaTitle = 'БЛАГОДАРНОСТЬ';
        $recipientName = $app['full_name'];
        
        if ($app['participant_type'] === 'team') {
            $recipientName = $app['leader_name'] ?: $app['full_name'];
        }
        
        $diplomaText = "
            <p class='mt-4'>Выражаем благодарность</p>
            <h2 class='recipient-name'>{$recipientName}</h2>
            <p>за вклад в развитие танцевального искусства</p>
            <p>и участие в фестивале <strong>'" . e($app['festival_name']) . "'</strong></p>
            <p class='mt-4'>Желаем новых творческих побед!</p>
        ";
        break;
}

$festivalDates = date('d.m.Y', strtotime($app['start_date'])) . ' - ' . date('d.m.Y', strtotime($app['end_date']));
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Диплом - <?php echo e($recipientName); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @page {
            size: A4;
            margin: 0;
        }
        
        body {
            margin: 0;
            padding: 0;
            font-family: 'Georgia', serif;
            background: #fff;
        }
        
        .diploma-container {
            width: 297mm;
            height: 210mm;
            padding: 15mm;
            box-sizing: border-box;
            position: relative;
            background: linear-gradient(135deg, #fffef5 0%, #fff 100%);
        }
        
        .border-frame {
            border: 8px solid #d4af37;
            height: 100%;
            padding: 20px;
            box-sizing: border-box;
            position: relative;
        }
        
        .border-frame::before {
            content: '';
            position: absolute;
            top: 10px;
            left: 10px;
            right: 10px;
            bottom: 10px;
            border: 2px solid #d4af37;
            pointer-events: none;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .diploma-title {
            font-size: 48px;
            font-weight: bold;
            color: #d4af37;
            text-transform: uppercase;
            letter-spacing: 8px;
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }
        
        .festival-name {
            font-size: 24px;
            color: #333;
            margin-top: 10px;
        }
        
        .content {
            text-align: center;
            padding: 20px 40px;
        }
        
        .content p {
            font-size: 18px;
            color: #555;
            margin: 15px 0;
        }
        
        .recipient-name {
            font-size: 36px;
            font-weight: bold;
            color: #333;
            margin: 20px 0;
            font-style: italic;
        }
        
        ul.numbers-list, ul.members-list {
            list-style: none;
            padding: 0;
            margin: 15px 0;
        }
        
        ul.numbers-list li, ul.members-list li {
            font-size: 16px;
            padding: 5px 0;
            color: #555;
        }
        
        .footer {
            position: absolute;
            bottom: 30mm;
            left: 0;
            right: 0;
            text-align: center;
        }
        
        .date-location {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .signature-line {
            display: inline-block;
            width: 200px;
            border-top: 2px solid #333;
            margin: 0 20px;
            padding-top: 5px;
            font-size: 14px;
            color: #666;
        }
        
        .decorative-element {
            position: absolute;
            font-size: 100px;
            color: rgba(212, 175, 55, 0.1);
            z-index: 0;
        }
        
        .top-right {
            top: 20mm;
            right: 20mm;
        }
        
        .bottom-left {
            bottom: 20mm;
            left: 20mm;
        }
        
        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }
            
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print mb-3 p-3 bg-light text-center">
        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="fas fa-print me-2"></i>Печать
        </button>
        <button onclick="window.close()" class="btn btn-secondary">Закрыть</button>
    </div>
    
    <div class="diploma-container">
        <div class="decorative-element top-right">🎭</div>
        <div class="decorative-element bottom-left">💃</div>
        
        <div class="border-frame">
            <div class="header">
                <h1 class="diploma-title"><?php echo $diplomaTitle; ?></h1>
                <p class="festival-name"><?php echo e($app['festival_name']); ?></p>
                <p class="text-muted"><?php echo $festivalDates; ?> | <?php echo e($app['location']); ?></p>
            </div>
            
            <div class="content">
                <?php echo $diplomaText; ?>
            </div>
            
            <div class="footer">
                <p class="date-location">
                    <?php echo date('d.m.Y'); ?> | <?php echo e($app['location']); ?>
                </p>
                <div>
                    <span class="signature-line">Организатор</span>
                    <span class="signature-line">Жюри фестиваля</span>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>
