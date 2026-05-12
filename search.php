<?php
require_once 'includes/config.php';

$searchQuery = '';
$results = [];

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $searchQuery = cleanInput($_GET['q']);
    if (strlen($searchQuery) >= 2) {
        $results = searchParticipants($searchQuery);
    }
}

$pageTitle = 'Поиск - ' . APP_NAME;
include 'includes/header.php';
?>

<div class="container py-5">
    <h1 class="neon-title text-center mb-5 fade-in">
        <i class="bi bi-search"></i> Поиск участников и коллективов
    </h1>
    
    <div class="row justify-content-center mb-5">
        <div class="col-md-8 col-lg-6">
            <form method="GET" action="" class="fade-in">
                <div class="input-group input-group-lg">
                    <input 
                        type="text" 
                        name="q" 
                        class="form-control" 
                        placeholder="Введите ФИО участника или название коллектива"
                        value="<?= htmlspecialchars($searchQuery) ?>"
                        minlength="2"
                    >
                    <button type="submit" class="btn btn-neon">
                        <i class="bi bi-search"></i> Найти
                    </button>
                </div>
            </form>
        </div>
    </div>
    
    <?php if ($searchQuery && strlen($searchQuery) < 2): ?>
        <div class="alert alert-neon fade-in">
            <i class="bi bi-info-circle"></i> Введите минимум 2 символа для поиска
        </div>
    <?php elseif (count($results) > 0): ?>
        <div class="row g-4 fade-in">
            <div class="col-12">
                <h3 class="neon-title-blue mb-4">
                    <i class="bi bi-list-ul"></i> Результаты поиска (<?= count($results) ?>)
                </h3>
            </div>
            
            <?php foreach ($results as $result): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card">
                        <div class="card-body">
                            <?php if ($result['type'] === 'individual'): ?>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary rounded-circle p-3 me-3" style="background: var(--neon-pink) !important;">
                                        <i class="bi bi-person-fill fs-4 text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0"><?= htmlspecialchars($result['participant_name']) ?></h5>
                                        <small class="text-secondary">Индивидуальный участник</small>
                                    </div>
                                </div>
                                <?php if ($result['dance_style']): ?>
                                    <p class="mb-0 text-secondary">
                                        <i class="bi bi-star"></i> <?= htmlspecialchars($result['dance_style']) ?>
                                    </p>
                                <?php endif; ?>
                            <?php else: ?>
                                <div class="d-flex align-items-center mb-3">
                                    <div class="bg-primary rounded-circle p-3 me-3" style="background: var(--neon-blue) !important;">
                                        <i class="bi bi-people-fill fs-4 text-white"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0"><?= htmlspecialchars($result['team_name']) ?></h5>
                                        <small class="text-secondary">Коллектив</small>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <span class="badge <?= $result['status'] === 'approved' ? 'badge-status-approved' : 'badge-status-pending' ?>">
                                <?= $result['status'] === 'approved' ? 'Принята' : 'На рассмотрении' ?>
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif ($searchQuery): ?>
        <div class="text-center fade-in">
            <i class="bi bi-inbox fs-1 mb-3" style="color: var(--neon-pink);"></i>
            <h4>Ничего не найдено</h4>
            <p class="text-secondary">По запросу "<?= htmlspecialchars($searchQuery) ?>" результатов не найдено.</p>
        </div>
    <?php else: ?>
        <div class="text-center fade-in">
            <i class="bi bi-search fs-1 mb-3" style="color: var(--neon-blue);"></i>
            <h4>Введите запрос для поиска</h4>
            <p class="text-secondary">Поиск осуществляется среди заявок со статусом "Принята" или "На рассмотрении"</p>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
