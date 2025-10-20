<!-- Footer -->
    <footer style="background: var(--bg-card); padding: 2rem 0; margin-top: 4rem; border-top: 1px solid var(--border);">
        <div class="container">
            <div style="text-align: center; color: var(--text-light);">
                <p style="margin-bottom: 0.5rem;">
                    <strong style="color: var(--primary);">🌱 Habit Tracker</strong>
                </p>
                <p style="font-size: 0.9rem;">
                    Bangun kebiasaan baik, raih kesuksesan!
                </p>
                <p style="font-size: 0.85rem; margin-top: 1rem;">
                    &copy; <?php echo date('Y'); ?> Habit Tracker. Dibuat dengan ❤️ untuk tugas Pemrograman Web.
                </p>
            </div>
        </div>
    </footer>

    <!-- JavaScript -->
    <script src="../assets/js/script.js"></script>
    
    <?php if (isset($extra_js)): ?>
        <?php echo $extra_js; ?>
    <?php endif; ?>
</body>
</html>