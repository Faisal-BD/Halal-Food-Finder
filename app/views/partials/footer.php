</main>

<footer class="footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-logo">
                <span class="logo-icon">☪</span>
                Halal Food Finder
            </div>
            <p class="footer-tagline">Helping Muslims find halal food, worldwide.</p>
        </div>
        <div class="footer-links">
            <a href="<?= BASE_URL ?>home">Home</a>
            <a href="<?= BASE_URL ?>restaurant">Restaurants</a>
            <a href="<?= BASE_URL ?>restaurant/add">Add Restaurant</a>
            <?php if (!is_logged_in()): ?>
                <a href="<?= BASE_URL ?>auth/register">Register</a>
            <?php endif; ?>
        </div>
    </div>
    <div class="footer-bottom">
        <span class="footer-copy">&copy; <?= date('Y') ?> Halal Food Finder. All rights reserved.</span>
        <span class="footer-made">Made with ❤️ for the Ummah</span>
    </div>
</footer>

<button id="backToTop" class="back-to-top" aria-label="Back to top" title="Back to top">↑</button>

<script src="<?= BASE_URL ?>js/main.js"></script>
</body>
</html>
