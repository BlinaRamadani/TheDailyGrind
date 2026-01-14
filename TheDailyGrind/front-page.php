<?php get_header(); ?>

    <section class="dg-hero-banner">
        <div class="dg-hero-content">
            <span class="dg-hero-label">PREMIUM COFFEE</span>
            <h1 class="dg-hero-heading">The Daily Grind</h1>
            <p class="dg-hero-tagline">Discover artisan coffee roasted fresh daily. From bean to cup, we craft every moment with care and passion.</p>
            <div class="dg-hero-buttons">
                <a href="#contactus" class="dg-hero-btn">Contact Us</a>
                <a href="#aboutus.php" class="dg-hero-btn dg-hero-btn-secondary">Learn More</a>
            </div>
        </div>
        <!-- <div class="dg-hero-image"> -->
         <img src="<?php echo get_template_directory_uri(); ?>/images/main.png" alt="Coffee Cup">
        <!-- </div> -->

    </section>

    <!-- Featured Products Section -->
    <section id="products" class="dg-products-showcase">
        <div class="dg-section-header">
            <h2 class="dg-section-heading">Our Signature Blends</h2>
            <p class="dg-section-subheading">Handcrafted with passion, brewed to perfection</p>
        </div>
        <div class="dg-products-grid">
            <div class="dg-product-item">
            <div class="dg-product-img">
               <img src="<?php echo get_template_directory_uri(); ?>/images/coffee.jpg" alt="Coffee Cup">
            </div>
                <div class="dg-product-details">
                    <h3 class="dg-product-name">Morning Sunrise</h3>
                    <p class="dg-product-text">A bright and smooth blend to kickstart your day with notes of citrus and honey.</p>
                    <span class="dg-product-cost">$14.99</span>
                </div>
            </div>
            <div class="dg-product-item">
                <div class="dg-product-img">
               <img src="<?php echo get_template_directory_uri(); ?>/images/cofe.webp" alt="Coffee Cup">
            </div>
                <div class="dg-product-details">
                    <h3 class="dg-product-name">Dark Roast Reserve</h3>
                    <p class="dg-product-text">Bold and robust with hints of chocolate and caramel. Perfect for the true coffee lover.</p>
                    <span class="dg-product-cost">$16.99</span>
                </div>
            </div>
            <div class="dg-product-item">
                <div class="dg-product-img">
               <img src="<?php echo get_template_directory_uri(); ?>/images/vanilla.jpg" alt="Coffee Cup">
            </div>
                <div class="dg-product-details">
                    <h3 class="dg-product-name">Vanilla Dream</h3>
                    <p class="dg-product-text">Smooth medium roast infused with natural vanilla for a sweet, comforting experience.</p>
                    <span class="dg-product-cost">$15.99</span>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="dg-about-area">
        <div class="dg-about-wrapper">
            <div class="dg-about-header">
                <h2>Why Choose The Daily Grind?</h2>
                <p class="dg-subheading">We're more than just a coffee shop. We're a community dedicated to bringing you the finest coffee experience, one cup at a time.</p>
            </div>
            <div class="dg-about-features">
                <div class="dg-feature-box">
                    <div class="dg-feature-icon"><i class="fa-solid fa-seedling"></i></div>
                    <h3>Ethically Sourced</h3>
                    <p>We partner directly with farmers who practice sustainable agriculture, ensuring fair wages and environmental responsibility.</p>
                </div>
                <div class="dg-feature-box">
                    <div class="dg-feature-icon"><i class="fa-solid fa-fire"></i></div>
                    <h3>Freshly Roasted</h3>
                    <p>Every batch is roasted in-house to perfection. We never compromise on freshness or quality.</p>
                </div>
                <div class="dg-feature-box">
                    <div class="dg-feature-icon"><i class="fa-solid fa-award"></i></div>
                    <h3>Award Winning</h3>
                    <p>Recognized by coffee experts and loved by our community. Our dedication to excellence shows in every sip.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="dg-reviews-area">
        <div class="dg-section-header">
            <h2 class="dg-section-heading">What Our Customers Say</h2>
            
        </div>
        <div class="dg-reviews-grid">
            <div class="dg-review-box">
                <p class="dg-review-quote">"The best coffee in town! The Morning Sunrise blend is now my daily ritual. The staff is friendly and the atmosphere is perfect for working or relaxing."</p><br>
                <p class="dg-review-name">— Sarah Johnson</p>
            </div>
            <div class="dg-review-box">
                <p class="dg-review-quote">"I've tried coffee shops all over the city, but nothing compares to The Daily Grind. Their Dark Roast Reserve is incredible, and you can taste the quality in every sip."</p>
                <p class="dg-review-name">— Michael Chen</p>
            </div>
            <div class="dg-review-box">
                <p class="dg-review-quote">"A hidden gem! Great coffee, wonderful pastries, and the most welcoming vibe. It's become my favorite spot to meet friends and get work done."</p><br>
                <p class="dg-review-name">— Emma Rodriguez</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="dg-callout-area">
        <h2>Have a Question or Need Help?</h2>
        <p>We’re here to help you to get in touch with us anytime</p>
        <a href="<?php echo home_url('/contact'); ?>" class="dg-callout-btn">Contact Us</a>
    </section>
<?php get_footer(); ?>