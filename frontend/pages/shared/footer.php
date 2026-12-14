        <footer>
            <P>CN5006</P>
            <p>&copy; Apostolos Tsiopanos 2026</p>
        </footer>

        <!-- Includes all page scripts (can be 0 or multiple) -->
        <?php foreach ($pageScripts ?? [] as $script): ?>
            <script src="<?= BASE_URL ?>frontend/js/<?= $script ?>"></script>
        <?php endforeach; ?>
    </body>
</html>