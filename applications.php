<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Require login
if (!isLoggedIn()) {
    redirect('login.php');
}

$user = getCurrentUser();
$error = '';
$success = '';

// Handle application submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrfToken = $_POST['csrf_token'] ?? '';
    
    if (!verifyCSRFToken($csrfToken)) {
        $error = 'Invalid security token';
    } else {
        $festivalId = (int)($_POST['festival_id'] ?? 0);
        $ensembleId = (int)($_POST['ensemble_id'] ?? 0);
        $participantCount = (int)($_POST['participant_count'] ?? 1);
        $programName = sanitize($_POST['program_name'] ?? '');
        $programDuration = sanitize($_POST['program_duration'] ?? '');
        $notes = sanitize($_POST['notes'] ?? '');
        
        $result = createApplication($festivalId, $ensembleId, $user['id'], $participantCount, $programName, $programDuration, $notes);
        
        if ($result['success']) {
            setMessage('success', $result['message']);
            redirect('applications.php');
        } else {
            $error = $result['message'];
        }
    }
}

$applications = getUserApplications($user['id']);
$ensembles = getUserEnsembles($user['id']);

$pageTitle = 'My Applications';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <div class="dashboard">
        <?php include __DIR__ . '/includes/sidebar.php'; ?>
        
        <div class="main-content">
            <h2 class="mb-2">My Applications</h2>
            
            <?php if ($error): ?>
                <div class="message message-error"><?php echo sanitize($error); ?></div>
            <?php endif; ?>
            
            <?php if (isset($_GET['apply']) && isset($_GET['id'])): ?>
                <?php
                $festival = getFestivalById((int)$_GET['id']);
                if ($festival):
                ?>
                    <div class="card mb-3">
                        <div class="card-header">
                            <h3>Apply for: <?php echo sanitize($festival['name']); ?></h3>
                        </div>
                        <div class="card-body">
                            <?php if (count($ensembles) === 0): ?>
                                <div class="message message-warning">
                                    You need to create an ensemble before applying. <a href="ensembles.php?action=create">Create one now</a>.
                                </div>
                            <?php else: ?>
                                <form method="POST" data-validate>
                                    <input type="hidden" name="csrf_token" value="<?php echo generateCSRFToken(); ?>">
                                    <input type="hidden" name="festival_id" value="<?php echo $festival['id']; ?>">
                                    
                                    <div class="form-group">
                                        <label for="ensemble_id">Select Ensemble *</label>
                                        <select id="ensemble_id" name="ensemble_id" required>
                                            <option value="">Choose your ensemble</option>
                                            <?php foreach ($ensembles as $ens): ?>
                                                <option value="<?php echo $ens['id']; ?>"><?php echo sanitize($ens['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="participant_count">Number of Participants *</label>
                                        <input type="number" id="participant_count" name="participant_count" min="1" value="1" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="program_name">Program/Performance Name *</label>
                                        <input type="text" id="program_name" name="program_name" required>
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="program_duration">Duration (HH:MM:SS)</label>
                                        <input type="time" id="program_duration" name="program_duration">
                                    </div>
                                    
                                    <div class="form-group">
                                        <label for="notes">Additional Notes</label>
                                        <textarea id="notes" name="notes"></textarea>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-secondary">Submit Application</button>
                                    <a href="applications.php" class="btn btn-primary">Cancel</a>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
            
            <?php if (!isset($_GET['apply'])): ?>
                <?php if (count($applications) > 0): ?>
                    <div class="table-responsive">
                        <table>
                            <thead>
                                <tr>
                                    <th>Festival</th>
                                    <th>Ensemble</th>
                                    <th>Program</th>
                                    <th>Participants</th>
                                    <th>Status</th>
                                    <th>Date Submitted</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($applications as $app): ?>
                                    <tr>
                                        <td><?php echo sanitize($app['festival_name']); ?></td>
                                        <td><?php echo sanitize($app['ensemble_name']); ?></td>
                                        <td><?php echo sanitize($app['program_name'] ?: '-'); ?></td>
                                        <td><?php echo $app['participant_count']; ?></td>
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
                                            <a href="application-view.php?id=<?php echo $app['id']; ?>" class="btn btn-secondary" style="padding: 0.25rem 0.5rem; font-size: 0.875rem;">View</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p>You haven't submitted any applications yet.</p>
                <?php endif; ?>
                
                <h3 class="mt-3 mb-2">Available Festivals</h3>
                <?php
                $festivals = getAllFestivals();
                if (count($festivals) > 0):
                ?>
                    <div class="grid grid-2">
                        <?php foreach ($festivals as $festival): ?>
                            <div class="card">
                                <div class="card-header">
                                    <h3><?php echo sanitize($festival['name']); ?></h3>
                                </div>
                                <div class="card-body">
                                    <p><strong>Dates:</strong> <?php echo date('M d, Y', strtotime($festival['start_date'])); ?> - <?php echo date('M d, Y', strtotime($festival['end_date'])); ?></p>
                                    <p><strong>Location:</strong> <?php echo sanitize($festival['location']); ?></p>
                                    <p><strong>Status:</strong> 
                                        <span class="badge <?php echo $festival['status'] === 'upcoming' ? 'badge-info' : ($festival['status'] === 'active' ? 'badge-success' : 'badge-danger'); ?>">
                                            <?php echo ucfirst($festival['status']); ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="card-footer">
                                    <a href="?apply=1&id=<?php echo $festival['id']; ?>" class="btn btn-secondary">Apply Now</a>
                                    <a href="festival-view.php?id=<?php echo $festival['id']; ?>" class="btn btn-primary">Details</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p>No festivals available at the moment.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
