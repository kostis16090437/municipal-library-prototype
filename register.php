<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect('dashboard.php');
}

$pageTitle = 'Εγγραφή Χρήστη';
$loadValidation = true;

$old = [
    'username' => '',
    'email'    => '',
    'role'     => 'member',
    'code'     => '',
];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Forbidden Action');
    }

    $old['username'] = trim($_POST['username'] ?? '');
    $old['email']    = trim($_POST['email'] ?? '');
    $old['role']     = trim($_POST['role'] ?? '');
    $old['code']     = trim($_POST['code'] ?? '');
    $password        = $_POST['password'] ?? '';

    if (!preg_match('/^[\p{L}\p{N}_.-]{3,30}$/u', $old['username'])) {
        $errors['username'] = 'Το username πρέπει να έχει 3 έως 30 χαρακτήρες.';
    }

    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 120) {
        $errors['email'] = 'Εισάγετε έγκυρη διεύθυνση email.';
    }

    if (mb_strlen($password) < 8) {
        $errors['password'] = 'Ο κωδικός πρόσβασης πρέπει να έχει τουλάχιστον 8 χαρακτήρες.';
    }

    if ($old['role'] !== 'member' && $old['role'] !== 'librarian') {
        $errors['role'] = 'Επιλέξτε έγκυρο ρόλο.';
    }

    $roleId = null;
    if ($old['role'] === 'member' && $old['code'] === CODE_MEMBER) {
        $roleId = ROLE_MEMBER;
    } elseif ($old['role'] === 'librarian' && $old['code'] === CODE_LIBRARIAN) {
        $roleId = ROLE_LIBRARIAN;
    } elseif (!isset($errors['role'])) {
        $errors['code'] = 'Ο ειδικός κωδικός εγγραφής δεν είναι έγκυρος για τον επιλεγμένο ρόλο.';
    }

    if (empty($errors) && $roleId !== null) {
        $stmt = $pdo->prepare('SELECT user_id FROM users WHERE username = :username OR email = :email LIMIT 1');
        $stmt->execute([
            'username' => $old['username'],
            'email'    => $old['email'],
        ]);

        if ($stmt->fetch()) {
            $errors['general'] = 'Το username ή το email χρησιμοποιείται ήδη.';
        } else {
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);
            $insert = $pdo->prepare(
                'INSERT INTO users (username, email, password_hash, role_id)
                 VALUES (:username, :email, :password_hash, :role_id)'
            );
            $insert->execute([
                'username'      => $old['username'],
                'email'         => $old['email'],
                'password_hash' => $passwordHash,
                'role_id'       => $roleId,
            ]);

            set_flash('Η εγγραφή ολοκληρώθηκε με επιτυχία. Μπορείτε τώρα να συνδεθείτε.');
            redirect('login.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card form-card">
    <h1>Εγγραφή Χρήστη</h1>
    <p class="muted">
        Συμπληρώστε τα στοιχεία σας και τον ειδικό κωδικό εγγραφής
        (Μέλος: <code><?= e(CODE_MEMBER) ?></code>, Βιβλιοθηκονόμος: <code><?= e(CODE_LIBRARIAN) ?></code>).
    </p>

    <?php if (!empty($errors['general'])): ?>
        <div class="card error-box"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form id="register-form" method="post" action="register.php" novalidate>
        <?= csrf_field() ?>

        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" data-error-target="err-username" required>
            <span id="err-username" class="field-error"><?= e($errors['username'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" data-error-target="err-email" required>
            <span id="err-email" class="field-error"><?= e($errors['email'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="password">Password (τουλάχιστον 8 χαρακτήρες)</label>
            <input type="password" id="password" name="password" data-error-target="err-password" required>
            <span id="err-password" class="field-error"><?= e($errors['password'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="role">Επιλογή ρόλου</label>
            <select id="role" name="role" data-error-target="err-role">
                <option value="member" <?= $old['role'] === 'member' ? 'selected' : '' ?>>Μέλος</option>
                <option value="librarian" <?= $old['role'] === 'librarian' ? 'selected' : '' ?>>Βιβλιοθηκονόμος</option>
            </select>
            <span id="err-role" class="field-error"><?= e($errors['role'] ?? '') ?></span>
        </div>

        <div class="form-group">
            <label for="code">Ειδικός κωδικός εγγραφής</label>
            <input type="text" id="code" name="code" value="<?= e($old['code']) ?>" data-error-target="err-code" required>
            <span id="err-code" class="field-error"><?= e($errors['code'] ?? '') ?></span>
        </div>

        <button type="submit" class="btn">Ολοκλήρωση Εγγραφής</button>
    </form>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';