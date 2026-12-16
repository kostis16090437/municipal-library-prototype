<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = 'Σύνδεση Χρήστη';
$loadValidation = true;

$email = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Forbidden Action');
    }

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
        $errorMessage = 'Εισάγετε έγκυρο email και κωδικό πρόσβασης.';
    } else {
        $stmt = $pdo->prepare(
            'SELECT u.user_id, u.username, u.password_hash, u.role_id, r.role_name
             FROM users u
             INNER JOIN roles r ON r.role_id = u.role_id
             WHERE u.email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => $email]);
        $foundUser = $stmt->fetch();

        if ($foundUser && password_verify($password, $foundUser['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$foundUser['user_id'];
            $_SESSION['username']  = $foundUser['username'];
            $_SESSION['role_id']   = (int)$foundUser['role_id'];
            $_SESSION['role_name'] = $foundUser['role_name'];

            set_flash('Καλώς ήρθατε στη Δημοτική Βιβλιοθήκη.');
            redirect('dashboard.php');
        } else {
            $errorMessage = 'Λάθος email ή κωδικός πρόσβασης.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card form-card">
    <h1>Σύνδεση Χρήστη</h1>

    <?php if ($errorMessage !== ''): ?>
        <div class="card error-box"><?= e($errorMessage) ?></div>
    <?php endif; ?>

    <form id="login-form" method="post" action="login.php" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="login-email">Email</label>
            <input type="email" id="login-email" name="email" value="<?= e($email) ?>" data-error-target="err-login-email" required>
            <span id="err-login-email" class="field-error"></span>
        </div>

        <div class="form-group">
            <label for="login-password">Password</label>
            <input type="password" id="login-password" name="password" data-error-target="err-login-password" required>
            <span id="err-login-password" class="field-error"></span>
        </div>

        <button type="submit" class="btn">Σύνδεση</button>
    </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';