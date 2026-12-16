<?php
$user = current_user();
$pageTitle = $pageTitle ?? SITE_NAME;
$currentPage = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="el">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <?php if (!empty($loadLeaflet)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
    <?php endif; ?>
</head>
<body>
<header class="topbar">
    <div class="container topbar-inner">
        <a class="brand" href="index.php"><?= e(SITE_NAME) ?></a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Άνοιγμα μενού">
        <label for="nav-toggle" class="nav-button">☰ Μενού</label>

        <nav class="nav" aria-label="Κύρια πλοήγηση">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Αρχική</a>

            <?php if ($user === null): ?>
                <a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Σύνδεση</a>
                <a href="register.php" class="<?= $currentPage === 'register.php' ? 'active' : '' ?>">Εγγραφή</a>
            <?php else: ?>
                <a href="dashboard.php" class="<?= $currentPage === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>

                <?php if ((int)$user['role_id'] === ROLE_MEMBER): ?>
                    <a href="member_books.php" class="<?= $currentPage === 'member_books.php' ? 'active' : '' ?>">Κατάλογος / Κρατήσεις</a>
                    <a href="member_loans.php" class="<?= $currentPage === 'member_loans.php' ? 'active' : '' ?>">Δανεισμοί μου</a>
                <?php elseif ((int)$user['role_id'] === ROLE_LIBRARIAN): ?>
                    <a href="librarian_books.php" class="<?= $currentPage === 'librarian_books.php' ? 'active' : '' ?>">Διαχείριση Βιβλίων</a>
                    <a href="librarian_loans.php" class="<?= $currentPage === 'librarian_loans.php' ? 'active' : '' ?>">Δανεισμοί &amp; Κρατήσεις</a>
                <?php endif; ?>

                <span class="nav-user">
                    <?= e($user['username']) ?>
                    (<?= (int)$user['role_id'] === ROLE_LIBRARIAN ? 'Βιβλιοθηκονόμος' : 'Μέλος' ?>)
                </span>

                <form method="post" action="logout.php" class="inline-form">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-logout">Αποσύνδεση</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="container main-content">
    <?php foreach (get_flash() as $msg): ?>
        <div class="flash-message"><?= e($msg) ?></div>
    <?php endforeach; ?>