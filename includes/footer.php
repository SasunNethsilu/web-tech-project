<?php // includes/footer.php - closes the <main> opened in header.php ?>
</main>

<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-grid">

            <!-- About -->
            <div>
                <a href="/" class="logo footer-logo">
                    <img src="/assets/images/school_logo.svg">
                    <span>Campus <span class="accent">Marketplace</span></span>
                </a>
                <p class="footer-about">
                    A student marketplace for buying and selling textbooks, gear and hostel
                    essentials. Buyers and sellers arrange payment and pickup directly.
                </p>
            </div>

            <!-- Safety tips (plain text, no links) -->
            <div>
                <h4>Safety Tips</h4>
                <ul class="footer-list-dots">
                    <li>Meet in public campus areas</li>
                    <li>Check the item before paying</li>
                    <li>Pay in person, never in advance</li>
                </ul>
            </div>

            <!-- Categories (ids match seed.sql) -->
            <div>
                <h4>Popular Categories</h4>
                <ul>
                    <li><a href="/?category=1">Books &amp; Notes</a></li>
                    <li><a href="/?category=2">Electronics</a></li>
                    <li><a href="/?category=3">Furniture</a></li>
                    <li><a href="/?category=7">Kitchen &amp; Hostel</a></li>
                </ul>
            </div>

            <!-- Meetup spots (plain text) -->
            <div>
                <h4>Suggested Meetup Spots</h4>
                <ul class="footer-list-dots">
                    <li>Central Library Lobby</li>
                    <li>Student Union</li>
                    <li>Cafeteria</li>
                </ul>
            </div>

        </div>

        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Campus Marketplace</p>
        </div>
    </div>
</footer>

<script src="/assets/js/main.js"></script>
</body>
</html>