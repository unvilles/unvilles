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
$statusFilter = $_GET['status'] ?? '';

// Handle application status update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $newStatus = $_POST['status'] ?? '';
        $notes = sanitize($_POST['notes'] ?? '');
        
        if (in_array($newStatus, ['pending', 'approved', 'rejected', 'cancelled'])) {
            $result = updateApplicationStatus($id, $newStatus, $user['id'], $notes);
            if ($result['success']) {
                setMessage('success', $result['message']);
                redirect('applications.php' . ($statusFilter ? '?status=' . $statusFilter : ''));
            } else {
                $error = $result['message'];
            }
        }
    }
}

$user = getCurrentUser();
$applications = getAllApplications($statusFilter);

$pageTitle = 'Manage Applications';
include __DIR__ . '/../includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <div class="sidebar">
            <h3 class="mb-2">⚙️ Admin Panel</h3>
            <ul>
                <li><a href="index.php">📊 Dashboard</a></li>
                <li><a href="users.php">👥 Users</a></li>
                <li><a href="festivals.php">🎪 Festivals</a></li>
                <li><a href="applications.php" class="active">📝 Applications</a></li>
                <li><a href="search.php">🔍 Search</a></li>
                <li><a href="../dashboard.php">← Back to Site</a></li>
            </ul>
        </div>
        
        <div class="main-content">
            <h2 class="mb-2">Manage Applications</h2>
            
            <?php if ($error): ?>
                <div class="message message-error"><?php echo sanitize($error); ?></div>
            <?php endif; ?>
            
            <div class="mb-2">
                <strong>Filter by status:</strong>
                <a href="applications.php" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; margin-left: 10px;">All</a>
                <a href="?status=pending" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; background: var(--warning);">Pending</a>
                <a href="?status=approved" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; background: var(--success);">Approved</a>
                <a href="?status=rejected" class="btn btn-secondary" style="padding: 0.25rem 0.75rem; font-size: 0.875rem; background: var(--danger);">Rejected</a>
            </div>
            
            <?php if (count($applications) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Festival</th>
                                <th>Ensemble</th>
                                <th>User</th>
                                <th>Program</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>#<?php echo $app['id']; ?></td>
                                    <td><?php echo sanitize($app['festival_name']); ?></td>
                                    <td><?php echo sanitize($app['ensemble_name']); ?></td>
                                    <td><?php echo sanitize($app['username']); ?></td>
                                    <td><?php echo sanitize($app['program_name'] ?: '-'); ?></td>
                                    <td>
                                        <?php
                                        $badgeClass = match($app['status']) {
                                            'pending' => 'badge-warning',
                                            'approved' => 'badge-success',
                                            'rejected' => 'badge-danger',
                                            'cancelled' => 'badge-info',
                                            default => 'badge-info'
                                        };
                                        ?>
                                        <span class="badge <?php echo $badgeClass; ?>"><?php echo ucfirst($app['status']); ?></span>
                                    </td>
                                    <td><?php echo date('M d, Y', strtotime($app['submitted_at'])); ?></td>
                                    <td>
                                        <button onclick="toggleReviewModal(<?php echo $app['id']; ?>, '<?php echo $app['status']; ?>')" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">Review</button>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No applications found<?php echo $statusFilter ? ' with status "' . $statusFilter . '"' : ''; ?>.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div id="reviewModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 2000; align-items: center; justify-content: center;">
    <div class="card" style="max-width: 500px; width: 90%; max-height: 80vh; overflow-y: auto;">
        <div class="card-header">
            <h3>Review Application</h3>
        </div>
        <div class="card-body">
            <form method="POST" id="reviewForm">
                <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                <input type="hidden" name="id" id="modalAppId">
                
                <div class="form-group">
                    <label for="status">New Status *</label>
                    <select id="status" name="status" required>
                        <option value="pending">Pending</option>
                        <option value="approved">Approved</option>
                        <option value="rejected">Rejected</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="notes">Admin Notes</label>
                    <textarea id="notes" name="notes" placeholder="Add any notes about this decision..."></textarea>
                </div>
                
                <button type="submit" class="btn btn-secondary">Update Status</button>
                <button type="button" onclick="closeReviewModal()" class="btn btn-primary">Cancel</button>
            </form>
        </div>
    </div>
</div>

<script>
function toggleReviewModal(appId, currentStatus) {
    document.getElementById('modalAppId').value = appId;
    document.getElementById('status').value = currentStatus;
    document.getElementById('reviewModal').style.display = 'flex';
}

function closeReviewModal() {
    document.getElementById('reviewModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('reviewModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeReviewModal();
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
