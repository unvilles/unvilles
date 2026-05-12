<?php
require_once __DIR__ . '/config.php';

/**
 * Authentication Functions
 */

function registerUser($username, $email, $password, $role = 'user') {
    global $db;
    
    // Validate input
    if (empty($username) || empty($email) || empty($password)) {
        return ['success' => false, 'message' => 'All fields are required'];
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Invalid email format'];
    }
    
    if (strlen($password) < 6) {
        return ['success' => false, 'message' => 'Password must be at least 6 characters'];
    }
    
    if (strlen($username) < 3) {
        return ['success' => false, 'message' => 'Username must be at least 3 characters'];
    }
    
    // Check if user already exists
    $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $email]);
    if ($stmt->fetch()) {
        return ['success' => false, 'message' => 'Username or email already exists'];
    }
    
    // Hash password and insert user
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $db->prepare("INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$username, $email, $passwordHash, $role]);
        $userId = $db->lastInsertId();
        
        // Create profile for new user
        $stmt = $db->prepare("INSERT INTO profiles (user_id) VALUES (?)");
        $stmt->execute([$userId]);
        
        return ['success' => true, 'message' => 'Registration successful', 'user_id' => $userId];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

function loginUser($username, $password) {
    global $db;
    
    if (empty($username) || empty($password)) {
        return ['success' => false, 'message' => 'Username and password are required'];
    }
    
    $stmt = $db->prepare("SELECT id, username, email, password_hash, role FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if (!$user) {
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
    
    if (!password_verify($password, $user['password_hash'])) {
        return ['success' => false, 'message' => 'Invalid credentials'];
    }
    
    // Set session variables
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['role'] = $user['role'];
    
    return ['success' => true, 'message' => 'Login successful'];
}

function logoutUser() {
    session_unset();
    session_destroy();
    session_start();
    generateCSRFToken();
}

function updateUserProfile($userId, $fullName, $phone, $city, $country) {
    global $db;
    
    $stmt = $db->prepare("UPDATE profiles SET full_name = ?, phone = ?, city = ?, country = ? WHERE user_id = ?");
    try {
        $stmt->execute([$fullName, $phone, $city, $country, $userId]);
        return ['success' => true, 'message' => 'Profile updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

function getUserProfile($userId) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM profiles WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

function createEnsemble($userId, $name, $directorName, $style, $description) {
    global $db;
    
    if (empty($name)) {
        return ['success' => false, 'message' => 'Ensemble name is required'];
    }
    
    $stmt = $db->prepare("INSERT INTO ensembles (user_id, name, director_name, style, description) VALUES (?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$userId, $name, $directorName, $style, $description]);
        return ['success' => true, 'message' => 'Ensemble created successfully', 'ensemble_id' => $db->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Creation failed: ' . $e->getMessage()];
    }
}

function getUserEnsembles($userId) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM ensembles WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getEnsembleById($id) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM ensembles WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function updateEnsemble($id, $userId, $name, $directorName, $style, $description) {
    global $db;
    
    $stmt = $db->prepare("UPDATE ensembles SET name = ?, director_name = ?, style = ?, description = ? WHERE id = ? AND user_id = ?");
    try {
        $stmt->execute([$name, $directorName, $style, $description, $id, $userId]);
        return ['success' => true, 'message' => 'Ensemble updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

function deleteEnsemble($id, $userId) {
    global $db;
    
    $stmt = $db->prepare("DELETE FROM ensembles WHERE id = ? AND user_id = ?");
    try {
        $stmt->execute([$id, $userId]);
        return ['success' => true, 'message' => 'Ensemble deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
    }
}

function createApplication($festivalId, $ensembleId, $userId, $participantCount, $programName, $programDuration, $notes) {
    global $db;
    
    if (empty($festivalId) || empty($ensembleId)) {
        return ['success' => false, 'message' => 'Festival and ensemble are required'];
    }
    
    $stmt = $db->prepare("INSERT INTO applications (festival_id, ensemble_id, user_id, participant_count, program_name, program_duration, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$festivalId, $ensembleId, $userId, $participantCount, $programName, $programDuration, $notes]);
        return ['success' => true, 'message' => 'Application submitted successfully', 'application_id' => $db->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Submission failed: ' . $e->getMessage()];
    }
}

function getUserApplications($userId) {
    global $db;
    
    $stmt = $db->prepare("
        SELECT a.*, f.name as festival_name, f.start_date, e.name as ensemble_name 
        FROM applications a 
        JOIN festivals f ON a.festival_id = f.id 
        JOIN ensembles e ON a.ensemble_id = e.id 
        WHERE a.user_id = ? 
        ORDER BY a.submitted_at DESC
    ");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function getApplicationById($id) {
    global $db;
    
    $stmt = $db->prepare("
        SELECT a.*, f.name as festival_name, f.start_date, e.name as ensemble_name 
        FROM applications a 
        JOIN festivals f ON a.festival_id = f.id 
        JOIN ensembles e ON a.ensemble_id = e.id 
        WHERE a.id = ?
    ");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function getAllFestivals($status = null) {
    global $db;
    
    if ($status) {
        $stmt = $db->prepare("SELECT * FROM festivals WHERE status = ? ORDER BY start_date ASC");
        $stmt->execute([$status]);
    } else {
        $stmt = $db->query("SELECT * FROM festivals ORDER BY start_date ASC");
    }
    return $stmt->fetchAll();
}

function getFestivalById($id) {
    global $db;
    
    $stmt = $db->prepare("SELECT * FROM festivals WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function searchUsers($query) {
    global $db;
    
    $searchTerm = "%{$query}%";
    $stmt = $db->prepare("
        SELECT u.*, p.full_name, p.city, p.country 
        FROM users u 
        LEFT JOIN profiles p ON u.id = p.user_id 
        WHERE u.username LIKE ? OR u.email LIKE ? OR p.full_name LIKE ?
        ORDER BY u.created_at DESC
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

function searchEnsembles($query) {
    global $db;
    
    $searchTerm = "%{$query}%";
    $stmt = $db->prepare("
        SELECT e.*, u.username as owner_username 
        FROM ensembles e 
        JOIN users u ON e.user_id = u.id 
        WHERE e.name LIKE ? OR e.director_name LIKE ? OR e.style LIKE ?
        ORDER BY e.created_at DESC
    ");
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm]);
    return $stmt->fetchAll();
}

// Admin functions
function getAllUsers() {
    global $db;
    
    $stmt = $db->query("
        SELECT u.*, p.full_name, p.phone, p.city, p.country 
        FROM users u 
        LEFT JOIN profiles p ON u.id = p.user_id 
        ORDER BY u.created_at DESC
    ");
    return $stmt->fetchAll();
}

function getAllApplications($status = null) {
    global $db;
    
    if ($status) {
        $stmt = $db->prepare("
            SELECT a.*, f.name as festival_name, e.name as ensemble_name, u.username 
            FROM applications a 
            JOIN festivals f ON a.festival_id = f.id 
            JOIN ensembles e ON a.ensemble_id = e.id 
            JOIN users u ON a.user_id = u.id 
            WHERE a.status = ? 
            ORDER BY a.submitted_at DESC
        ");
        $stmt->execute([$status]);
    } else {
        $stmt = $db->query("
            SELECT a.*, f.name as festival_name, e.name as ensemble_name, u.username 
            FROM applications a 
            JOIN festivals f ON a.festival_id = f.id 
            JOIN ensembles e ON a.ensemble_id = e.id 
            JOIN users u ON a.user_id = u.id 
            ORDER BY a.submitted_at DESC
        ");
    }
    return $stmt->fetchAll();
}

function updateApplicationStatus($id, $status, $reviewedBy, $notes = null) {
    global $db;
    
    $stmt = $db->prepare("UPDATE applications SET status = ?, reviewed_at = NOW(), reviewed_by = ?, notes = ? WHERE id = ?");
    try {
        $stmt->execute([$status, $reviewedBy, $notes, $id]);
        return ['success' => true, 'message' => 'Application status updated'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

function createFestival($name, $description, $startDate, $endDate, $location, $registrationDeadline, $status) {
    global $db;
    
    if (empty($name) || empty($startDate) || empty($endDate)) {
        return ['success' => false, 'message' => 'Name, start date, and end date are required'];
    }
    
    $stmt = $db->prepare("INSERT INTO festivals (name, description, start_date, end_date, location, registration_deadline, status) VALUES (?, ?, ?, ?, ?, ?, ?)");
    try {
        $stmt->execute([$name, $description, $startDate, $endDate, $location, $registrationDeadline, $status]);
        return ['success' => true, 'message' => 'Festival created successfully', 'festival_id' => $db->lastInsertId()];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Creation failed: ' . $e->getMessage()];
    }
}

function updateFestival($id, $name, $description, $startDate, $endDate, $location, $registrationDeadline, $status) {
    global $db;
    
    $stmt = $db->prepare("UPDATE festivals SET name = ?, description = ?, start_date = ?, end_date = ?, location = ?, registration_deadline = ?, status = ? WHERE id = ?");
    try {
        $stmt->execute([$name, $description, $startDate, $endDate, $location, $registrationDeadline, $status, $id]);
        return ['success' => true, 'message' => 'Festival updated successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Update failed: ' . $e->getMessage()];
    }
}

function deleteFestival($id) {
    global $db;
    
    $stmt = $db->prepare("DELETE FROM festivals WHERE id = ?");
    try {
        $stmt->execute([$id]);
        return ['success' => true, 'message' => 'Festival deleted successfully'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()];
    }
}

function getDashboardStats() {
    global $db;
    
    $stats = [];
    
    $stats['total_users'] = $db->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $stats['total_ensembles'] = $db->query("SELECT COUNT(*) FROM ensembles")->fetchColumn();
    $stats['total_festivals'] = $db->query("SELECT COUNT(*) FROM festivals")->fetchColumn();
    $stats['total_applications'] = $db->query("SELECT COUNT(*) FROM applications")->fetchColumn();
    $stats['pending_applications'] = $db->query("SELECT COUNT(*) FROM applications WHERE status = 'pending'")->fetchColumn();
    $stats['approved_applications'] = $db->query("SELECT COUNT(*) FROM applications WHERE status = 'approved'")->fetchColumn();
    
    return $stats;
}
?>
