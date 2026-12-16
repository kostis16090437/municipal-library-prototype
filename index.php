<?php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';

$pageTitle = 'Αρχική';
$loadLeaflet = true;
$user = current_user();

$imagePath = null;
foreach (['pictures/library.jpg', 'pictures/library.jpeg', 'pictures/library.png', 'pictures/library.webp'] as $candidate) {
    if (file_exists(__DIR__ . '/' . $candidate)) {
        $imagePath = $candidate;
        break;
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="card hero">
    <div>
        <h1>Καλώς ήρθατε στη <?= e(SITE_NAME) ?></h1>
        <p>
            Η Δημοτική Βιβλιοθήκη προσφέρει ελεύθερη πρόσβαση στη γνώση, στον πολιτισμό και τη δια βίου μάθηση.
            Μέσα από την ηλεκτρονική πλατφόρμα τα μέλη μπορούν να ενημερώνονται για το υλικό, ενώ οι βιβλιοθηκονόμοι
            διαχειρίζονται τα αντίτυπα, τις κρατήσεις και τους δανεισμούς.
        </p>
        <p class="muted">
            Ωράριο λειτουργίας: Δευτέρα – Παρασκευή, 08:30 – 20:00 | Σάββατο, 09:00 – 14:00.
        </p>

        <div class="hero-actions">
            <?php if ($user === null): ?>
                <a class="btn" href="login.php">Σύνδεση χρήστη</a>
                <a class="btn btn-secondary" href="register.php">Εγγραφή νέου χρήστη</a>
            <?php else: ?>
                <a class="btn" href="dashboard.php">Μετάβαση στο Dashboard</a>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <?php if ($imagePath !== null): ?>
            <img src="<?= e($imagePath) ?>" alt="Εσωτερικός χώρος Δημοτικής Βιβλιοθήκης">
        <?php else: ?>
            <div class="card muted">
                <strong>Χώρος εικόνας βιβλιοθήκης</strong>
                
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="grid-2">
    <div class="card">
        <h2>Υπηρεσίες &amp; Ρόλοι</h2>
        <p><strong>Μέλη:</strong> Περιήγηση στον κατάλογο, κρατήσεις διαθέσιμων αντιτύπων και προβολή δανεισμών (Β΄ Μέρος).</p>
        <p><strong>Βιβλιοθηκονόμοι:</strong> Διαχείριση αντιτύπων βιβλίων, κρατήσεων και δανεισμών μελών.</p>
    </div>

    <div class="card">
        <h2>Πού θα μας βρείτε</h2>
        <p class="muted">Διεύθυνση: Κολοκοτρώνη 110, Πλατεία Τερψιθέας, 185 35 Πειραιάς</p>
        <div id="library-map" aria-label="Χάρτης τοποθεσίας βιβλιοθήκης"></div>
    </div>
</section>

<?php
require_once __DIR__ . '/includes/footer.php';