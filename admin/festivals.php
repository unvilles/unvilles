<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Require admin login
if (!isLoggedIn() || !isAdmin()) {
    setMessage('error', 'Access denied. Admin privileges required.');
    redirect('../login.php');
}

$error = '';
$success = '';

// Handle festival actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $action = $_POST['action'] ?? '';
        
        if ($action === 'create' || $action === 'edit') {
            $name = sanitize($_POST['name'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $startDate = $_POST['start_date'] ?? '';
            $endDate = $_POST['end_date'] ?? '';
            $location = sanitize($_POST['location'] ?? '');
            $registrationDeadline = $_POST['registration_deadline'] ?? null;
            $status = $_POST['status'] ?? 'upcoming';
            
            if ($action === 'create') {
                $result = createFestival($name, $description, $startDate, $endDate, $location, $registrationDeadline, $status);
                if ($result['success']) {
                    setMessage('success', $result['message']);
                    redirect('festivals.php');
                } else {
                    $error = $result['message'];
                }
            } else {
                $id = (int)($_POST['id'] ?? 0);
                $result = updateFestival($id, $name, $description, $startDate, $endDate, $location, $registrationDeadline, $status);
                if ($result['success']) {
                    setMessage('success', $result['message']);
                    redirect('festivals.php');
                } else {
                    $error = $result['message'];
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $result = deleteFestival($id);
            if ($result['success']) {
                setMessage('success', $result['message']);
                redirect('festivals.php');
            } else {
                $error = $result['message'];
            }
        }
    }
}

$action = $_GET['action'] ?? '';
$editFestival = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $editFestival = getFestivalById((int)$_GET['id']);
}

$festivals = getAllFestivals();

$pageTitle = 'Manage Festivals';
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <div class="sidebar">
            <h3 class="mb-2">⚙️ Admin Panel</h3>
            <ul>
                <li><a href="index.php">📊 Dashboard</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="festivals.php" class="active">🎪 Festivals</a></li>
                <li><a href="applications.php">📝 Applications</a></li>
                <li><a href="search.php">🔍 Search</a></li>
                <li><a href="../dashboard.php">← Back to Site</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2 class="mb-2">Manage Festivals</h2>
            
            <?php if ($error): ?>
                <div class="message message-error"><?php echo sanitize($error); ?></div>
            <?php endif; ?>
            
            <?php if ($action === 'create' || $action === 'edit'): ?>
                <div class="card mb-3">
                    <div class="card-header">
                        <h3><?php echo $action === 'create' ? 'Create New Festival' : 'Edit Festival'; ?></h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" data-validate>
                            <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                            <input type="hidden" name="action" value="<?php echo $action; ?>">
                            <?php if ($action === 'edit'): ?>
                                <input type="hidden" name="id" value="<?php echo $editFestival['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="form-group">
                                <label for="name">Festival Name *</label>
                                <input type="text" id="name" name="name" required value="<?php echo $action === 'edit' ? sanitize($editFestival['name']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description"><?php echo $action === 'edit' ? sanitize($editFestival['description']) : ''; ?></textarea>
                            </div>
                            
                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label for="start_date">Start Date *</label>
                                    <input type="date" id="start_date" name="start_date" required value="<?php echo $action === 'edit' ? $editFestival['start_date'] : ''; ?>">
                                </div>
                                
                                <div class="form-group">
                                    <label for="end_date">End Date *</label>
                                    <input type="date" id="end_date" name="end_date" required value="<?php echo $action === 'edit' ? $editFestival['end_date'] : ''; ?>">
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="location">Location</label>
                                <input type="text" id="location" name="location" value="<?php echo $action === 'edit' ? sanitize($editFestival['location']) : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="registration_deadline">Registration Deadline</label>
                                <input type="date" id="registration_deadline" name="registration_deadline" value="<?php echo $action === 'edit' ? $editFestival['registration_deadline'] : ''; ?>">
                            </div>
                            
                            <div class="form-group">
                                <label for="status">Status</label>
                                <select id="status" name="status">
                                    <option value="upcoming" <?php echo ($action === 'edit' && $editFestival['status'] === 'upcoming') ? 'selected' : ''; ?>>Upcoming</option>
                                    <option value="active" <?php echo ($action === 'edit' && $editFestival['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                                    <option value="completed" <?php echo ($action === 'edit' && $editFestival['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn btn-secondary"><?php echo $action === 'create' ? 'Create' : 'Update'; ?> Festival</button>
                            <a href="festivals.php" class="btn btn-primary">Cancel</a>
                        </form>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($action !== 'create' && $action !== 'edit'): ?>
                <a href="?action=create" class="btn btn-secondary mb-2">+ Create New Festival</a>
                
                <?php if (count($festivals) > 0): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Dates</th>
                                    <th>Location</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($festivals as $festival): ?>
                                    <tr>
                                        <td>#<?php echo $festival['id']; ?></td>
                                        <td><?php echo sanitize($festival['name']); ?></td>
                                        <td><?php echo date('M d, Y', strtotime($festival['start_date'])); ?> - <?php echo date('M d, Y', strtotime($festival['end_date'])); ?></td>
                                        <td><?php echo sanitize($festival['location'] ?: '-'); ?></td>
                                        <td>
                                            <span class="badge <?php echo $festival['status'] === 'upcoming' ? 'badge-info' : ($festival['status'] === 'active' ? 'badge-success' : 'badge-danger'); ?>">
                                                <?php echo ucfirst($festival['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <a href="?action=edit&id=<?php echo $festival['id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Edit</a>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this festival?');">
                                                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="id" value="<?php echo $festival['id']; ?>">
                                                <button type="submit" class="btn btn-primary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem; background: var(--danger);">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>No festivals found. Create your first festival!</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
