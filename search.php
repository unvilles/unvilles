<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

// Search functionality
$searchQuery = sanitize($_GET['q'] ?? '');
$searchType = $_GET['type'] ?? 'all'; // all, users, ensembles

$usersResults = [];
$ensemblesResults = [];

if ($searchQuery) {
    if ($searchType === 'all' || $searchType === 'users') {
        $usersResults = searchUsers($searchQuery);
    }
    if ($searchType === 'all' || $searchType === 'ensembles') {
        $ensemblesResults = searchEnsembles($searchQuery);
    }
}

$pageTitle = 'Search';
include __DIR__ . '/includes/header.php';
?>

<div class="container mt-3">
    <h2 class="text-center mb-2">Search</h2>
    
    <form method="GET" class="search-bar">
        <input type="text" name="q" placeholder="Search for users or ensembles..." value="<?php echo isset($_GET['q']) ? sanitize($_GET['q']) : ''; ?>">
        <select name="type">
            <option value="all" <?php echo $searchType === 'all' ? 'selected' : ''; ?>>All</option>
            <option value="users" <?php echo $searchType === 'users' ? 'selected' : ''; ?>>Users</option>
            <option value="ensembles" <?php echo $searchType === 'ensembles' ? 'selected' : ''; ?>>Ensembles</option>
        </select>
        <button type="submit" class="btn btn-secondary">Search</button>
    </form>
    
    <?php if ($searchQuery): ?>
        <p class="mb-2">Search results for "<strong><?php echo sanitize($searchQuery); ?></strong>"</p>
        
        <?php if ($searchType === 'all' || $searchType === 'users'): ?>
            <h3 class="mt-3 mb-2">Users (<?php echo count($usersResults); ?>)</h3>
            <?php if (count($usersResults) > 0): ?>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>Username</th>
                                <th>Email</th>
                                <th>Full Name</th>
                                <th>City</th>
                                <th>Country</th>
                                <th>Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usersResults as $user): ?>
                                <tr>
                                    <td><?php echo sanitize($user['username']); ?></td>
                                    <td><?php echo sanitize($user['email']); ?></td>
                                    <td><?php echo sanitize($user['full_name'] ?: '-'); ?></td>
                                    <td><?php echo sanitize($user['city'] ?: '-'); ?></td>
                                    <td><?php echo sanitize($user['country'] ?: '-'); ?></td>
                                    <td><span class="badge badge-info"><?php echo ucfirst($user['role']); ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p>No users found.</p>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if ($searchType === 'all' || $searchType === 'ensembles'): ?>
            <h3 class="mt-3 mb-2">Ensembles (<?php echo count($ensemblesResults); ?>)</h3>
            <?php if (count($ensemblesResults) > 0): ?>
                <div class="grid grid-2">
                    <?php foreach ($ensemblesResults as $ensemble): ?>
                        <div class="card">
                            <div class="card-header">
                                <h3><?php echo sanitize($ensemble['name']); ?></h3>
                            </div>
                            <div class="card-body">
                                <p><strong>Style:</strong> <?php echo sanitize($ensemble['style'] ?: 'Not specified'); ?></p>
                                <p><strong>Director:</strong> <?php echo sanitize($ensemble['director_name'] ?: 'Not specified'); ?></p>
                                <p><strong>Owner:</strong> <?php echo sanitize($ensemble['owner_username']); ?></p>
                                <p><?php echo sanitize(substr($ensemble['description'], 0, 100)); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p>No ensembles found.</p>
            <?php endif; ?>
        <?php endif; ?>
        
        <?php if (count($usersResults) === 0 && count($ensemblesResults) === 0): ?>
            <p>No results found. Try a different search term.</p>
        <?php endif; ?>
    <?php else: ?>
        <p class="text-center">Enter a search term to find users and ensembles.</p>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
