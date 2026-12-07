        </div><!-- /p-3 p-md-4 -->
    </div><!-- /admin-main -->
</div><!-- /d-flex -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/japan_surplus/assets/js/app.js"></script>
<script>
// Show sidebar toggle on mobile
if (window.innerWidth < 768) {
    document.getElementById('sidebarToggle').style.display = 'block';
}
window.addEventListener('resize', function() {
    const toggle = document.getElementById('sidebarToggle');
    if (toggle) toggle.style.display = window.innerWidth < 768 ? 'block' : 'none';
});
</script>
<?php if (isset($extraScript)) echo $extraScript; ?>
</body>
</html>
