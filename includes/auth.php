<?php
// Διαχείριση συνεδρίας και ελέγχου πρόσβασης βάσει ρόλου (RBAC)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in() {
    return isset($_SESSION['user_id'], $_SESSION['username'], $_SESSION['role_id']);
}

function current_user() {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'user_id'   => (int)$_SESSION['user_id'],
        'username'  => $_SESSION['username'],
        'role_id'   => (int)$_SESSION['role_id'],
        'role_name' => $_SESSION['role_name'] ?? '',
    ];
}

function require_login() {
    if (!is_logged_in()) {
        set_flash('Παρακαλώ συνδεθείτε για να συνεχίσετε.');
        redirect('login.php');
    }
}

function require_role($required_role_id) {
    require_login();
    if ((int)$_SESSION['role_id'] !== (int)$required_role_id) {
        http_response_code(403);
        require __DIR__ . '/header.php';
        echo '<section class="card error-box">';
        echo '<h1>Forbidden Action</h1>';
        echo '<p>Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα.</p>';
        echo '<p><a class="btn" href="dashboard.php">Επιστροφή στο Dashboard</a></p>';
        echo '</section>';
        require __DIR__ . '/footer.php';
        exit;
    }
}