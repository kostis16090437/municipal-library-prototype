</main>

<footer class="footer">
    <div class="container">
        <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?> — Σύστημα Διαχείρισης Βιβλιοθήκης</p>
    </div>
</footer>

<?php if (!empty($loadLeaflet)): ?>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="assets/js/map.js"></script>
<?php endif; ?>

<?php if (!empty($loadValidation)): ?>
    <script src="assets/js/validation.js"></script>
<?php endif; ?>
</body>
</html>