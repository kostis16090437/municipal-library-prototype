<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

require_role(ROLE_MEMBER);
$pageTitle = 'Κατάλογος & Κρατήσεις';

require_once __DIR__ . '/includes/header.php';
?>

<section class="card">
    <h1>Κατάλογος &amp; Κρατήσεις (Μέλος)</h1>
    <p class="muted">Η λειτουργικότητα αναζήτησης αντιτύπων και κρατήσεων θα υλοποιηθεί στο Β΄ Μέρος της εργασίας.</p>
    <p><a class="btn" href="dashboard.php">Επιστροφή στο Dashboard</a></p>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';