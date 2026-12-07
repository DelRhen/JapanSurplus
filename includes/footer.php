    <footer class="footer-surplus" style="margin-top:auto;">
        <p class="mb-0">
            &copy; <?= date('Y') ?> <span>Japan Surplus</span> - Ano, Tara?
            <?php if (isAdmin()): ?>
                <a href="/japan_surplus/admin/dashboard.php" style="color:var(--gold);margin-left:1rem;">Admin Panel</a>
            <?php endif; ?>
        </p>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- App JS -->
    <script src="/japan_surplus/assets/js/app.js"></script>
    <?php if (isset($extraScript)) echo $extraScript; ?>
</body>
</html>
