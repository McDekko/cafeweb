<?php
require_once __DIR__ . '/includes/functions.php';
$_base = '';
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<section class="hero-section">
    <div class="hero-copy">
        <span class="eyebrow">A boutique cafe experience</span>
        <h1>Warm coffee, calm design, vibrant flavors.</h1>
        <p>Enjoy premium blends, handcrafted pastries, and a mellow atmosphere that feels like your second home.</p>
        <div class="hero-actions">
            <a href="<?= BASE_URL ?>pages/menu.php" class="button button-primary">Order Now</a>
            <a href="<?= BASE_URL ?>pages/reserve.php" class="button button-secondary">Reserve Table</a>
        </div>
    </div>
    <div class="hero-visual hero-card">
        <div class="hero-badge">New Seasonal Roast</div>
        <div class="hero-image"><img src="<?= BASE_URL ?>assets/images/coffee-1.svg" alt="Signature brew"></div>
        <p class="hero-note">Silky espresso, hazelnut crema, and a soft citrus finish.</p>
    </div>
</section>
<section class="feature-grid">
    <article class="feature-card hover-fade">
        <span class="feature-icon">☕</span>
        <h3>Curated Menu</h3>
        <p>From espresso to pastries, every item is designed for a memorable taste.</p>
    </article>
    <article class="feature-card hover-fade">
        <span class="feature-icon">✨</span>
        <h3>Chic Ambiance</h3>
        <p>Modern interiors with calm lighting and natural wood details.</p>
    </article>
    <article class="feature-card hover-fade">
        <span class="feature-icon">🚚</span>
        <h3>Fast Checkout</h3>
        <p>Order online, pay your way, and enjoy orderly pickup or delivery.</p>
    </article>
</section>
<section class="section-intro" id="featured-menu">
    <div class="section-header">
        <span>Featured Menu</span>
        <h2>Popular picks from the menu</h2>
    </div>
    <div class="menu-grid">
        <?php
        $items = get_menu_items();
        $featured = array_slice($items, 0, 4);
        foreach ($featured as $item):
        ?>
            <div class="menu-card hover-rise">
                <img src="<?= BASE_URL ?>assets/images/<?= sanitize($item['image']) ?>" alt="<?= sanitize($item['name']) ?>">
                <div class="menu-info">
                    <h4><?= sanitize($item['name']) ?></h4>
                    <p><?= sanitize($item['description']) ?></p>
                </div>
                <div class="menu-meta">
                    <span>$<?= number_format($item['price'], 2) ?></span>
                    <a href="pages/menu.php" class="button button-slim">View Menu</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>
<section class="section-intro about-section">
    <div class="about-copy">
        <span>Our story</span>
        <h2>A calm coffee destination built for the modern city.</h2>
        <p>We blend premium beans, warm hospitality, and polished design into every cup. Whether you're working quietly or catching up with friends, Cafe Ember brings a thoughtful pause to your day.</p>
        <a href="<?= BASE_URL ?>pages/reserve.php" class="button button-primary">Make a Reservation</a>
    </div>
    <div class="about-visual">
        <img src="<?= BASE_URL ?>assets/images/coffee-2.svg" alt="Cafe interior illustration">
    </div>
</section>
<section class="gallery-section">
    <div class="section-header">
        <span>Gallery</span>
        <h2>Moments from our cafe</h2>
    </div>
    <div class="gallery-scroll" id="galleryScroll">
        <div class="gallery-card"><img src="assets/images/coffee-3.svg" alt="Gallery item"></div>
        <div class="gallery-card"><img src="assets/images/coffee-4.svg" alt="Gallery item"></div>
        <div class="gallery-card"><img src="assets/images/coffee-5.svg" alt="Gallery item"></div>
        <div class="gallery-card"><img src="assets/images/coffee-6.svg" alt="Gallery item"></div>
    </div>
</section>
<section class="testimonials-section">
    <div class="section-header">
        <span>Testimonials</span>
        <h2>Trusted by local coffee lovers</h2>
    </div>
    <div class="testimonials-grid">
        <article class="testimonial-card hover-rise">
            <p>"The atmosphere is calm, the coffee is exceptional, and every visit feels premium."</p>
            <strong>— Mia, frequent guest</strong>
        </article>
        <article class="testimonial-card hover-rise">
            <p>"I love the simple ordering flow and the variety of drinks available. Highly recommend!"</p>
            <strong>— Aaron, creative director</strong>
        </article>
        <article class="testimonial-card hover-rise">
            <p>"Reservation was fast, and the staff made our celebration feel seamless."</p>
            <strong>— Priya, repeat customer</strong>
        </article>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
