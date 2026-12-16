<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_login();
$user = current_user();
$pageTitle = 'Πίνακας ελέγχου';

$isLibrarian = ((int)$user['role_id'] === ROLE_LIBRARIAN);

$stmtCopies = $pdo->query('SELECT COUNT(*) FROM books');
$bookCopiesCount = (int)$stmtCopies->fetchColumn();

$usersList = [];
if ($isLibrarian) {
    $stmtUsers = $pdo->query(
        'SELECT u.user_id, u.username, u.email, r.role_name, u.created_at
         FROM users u
         INNER JOIN roles r ON r.role_id = u.role_id
         ORDER BY u.created_at DESC'
    );
    $usersList = $stmtUsers->fetchAll();
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Πίνακας ελέγχου</h1>
    <p>
        Καλώς ήρθατε, <strong><?= e($user['username']) ?></strong>.
        Ρόλος: <strong><?= $isLibrarian ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?></strong>.
    </p>
    <p class="muted">
        Συνολικά καταχωρημένα αντίτυπα στη βιβλιοθήκη: <strong><?= $bookCopiesCount ?></strong>.
    </p>
</section>

<section class="grid-2">
    <?php if (!$isLibrarian): ?>
        <div class="card">
            <h2>Κατάλογος &amp; Κρατήσεις</h2>
            <p class="muted">Placeholder σελίδα για την περιήγηση αντιτύπων και κρατήσεις (Β΄ Μέρος).</p>
            <a class="btn" href="member_books.php">Άνοιγμα ενότητας</a>
        </div>

        <div class="card">
            <h2>Οι Δανεισμοί μου</h2>
            <p class="muted">Placeholder σελίδα για την προβολή δανεισμών μέλους (Β΄ Μέρος).</p>
            <a class="btn" href="member_loans.php">Άνοιγμα ενότητας</a>
        </div>
    <?php else: ?>
        <div class="card">
            <h2>Διαχείριση Βιβλίων</h2>
            <p class="muted">Placeholder σελίδα για τη διαχείριση αντιτύπων βιβλίων (Β΄ Μέρος).</p>
            <a class="btn" href="librarian_books.php">Άνοιγμα ενότητας</a>
        </div>

        <div class="card">
            <h2>Δανεισμοί &amp; Κρατήσεις</h2>
            <p class="muted">Placeholder σελίδα για τη διαχείριση κρατήσεων και δανεισμών (Β΄ Μέρος).</p>
            <a class="btn" href="librarian_loans.php">Άνοιγμα ενότητας</a>
        </div>
    <?php endif; ?>
</section>

<?php if ($isLibrarian && !empty($usersList)): ?>
    <section class="card">
        <h2>Εγγεγραμμένοι χρήστες (<?= count($usersList) ?>)</h2>
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; margin-top: 0.75rem;">
                <thead>
                    <tr>
                        <th style="text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border);">ID</th>
                        <th style="text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border);">Username</th>
                        <th style="text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border);">Email</th>
                        <th style="text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border);">Ρόλος</th>
                        <th style="text-align: left; padding: 0.5rem; border-bottom: 1px solid var(--border);">Ημερομηνία</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usersList as $u): ?>
                        <tr>
                            <td style="padding: 0.5rem; border-bottom: 1px solid var(--border);"><?= (int)$u['user_id'] ?></td>
                            <td style="padding: 0.5rem; border-bottom: 1px solid var(--border);"><?= e($u['username']) ?></td>
                            <td style="padding: 0.5rem; border-bottom: 1px solid var(--border);"><?= e($u['email']) ?></td>
                            <td style="padding: 0.5rem; border-bottom: 1px solid var(--border);"><?= e($u['role_name']) ?></td>
                            <td style="padding: 0.5rem; border-bottom: 1px solid var(--border);"><?= e($u['created_at']) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php
require_once __DIR__ . '/includes/footer.php';