<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_role(ROLE_LIBRARIAN);
$pageTitle = 'Διαχείριση Βιβλίων';

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Διαχείριση Βιβλίων (Βιβλιοθηκονόμος)</h1>
    <p class="muted">Η λειτουργικότητα διαχείρισης αντιτύπων βιβλίων θα υλοποιηθεί στο Β΄ Μέρος της εργασίας.</p>
    <p><a class="btn" href="dashboard.php">Επιστροφή στο Dashboard</a></p>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';