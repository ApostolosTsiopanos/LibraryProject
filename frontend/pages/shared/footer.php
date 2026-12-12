        <footer>
            <a href="">About</a>
            <p>&copy; Apostolos Tsiopanos 2026 - CN5006</p>
        </footer>

        <!-- Includes all page scripts (can be 0 or multiple) -->
        <?php foreach ($pageScripts ?? [] as $script): ?>
            <script src="<?= BASE_URL ?>frontend/js/<?= $script ?>"></script>
        <?php endforeach; ?>
    </body>
</html>