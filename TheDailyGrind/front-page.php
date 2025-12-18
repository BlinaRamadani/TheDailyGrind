<?php get_header(); ?>

<style>

body, html {
    margin: 0;
    padding: 0;
    font-family: 'Inter', 'Segoe UI', -apple-system, sans-serif;
    background: #faf7f2;
    color: #2c2c2c;
}

header, .site-header {
    margin-bottom: 0 !important;
    padding-bottom: 0 !important;
}


.coffee-hero {
    width: 100%;
    height: 100vh;
    background: linear-gradient(135deg, rgba(196, 154, 108, 0.2) 0%, rgba(74, 47, 23, 0.3) 100%),
                url('<?php echo get_template_directory_uri(); ?>/assets/img/coffee-hero.jpg') center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    text-align: center;
    color: #fff;
    overflow: hidden;
}

.coffee-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(180deg, rgba(15, 7, 2, 0.4) 0%, rgba(15, 7, 2, 0.7) 100%);
    animation: heroFade 1.2s ease-out;
}

@keyframes heroFade {
    from { opacity: 0; }
    to { opacity: 1; }
}

.coffee-hero-content {
    position: relative;
    z-index: 2;
    padding: 0 20px;
    animation: slideUp 1s ease-out;
}

@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.coffee-hero h1 {
    font-size: 72px;
    font-weight: 800;
    margin-bottom: 20px;
    letter-spacing: -1px;
    text-shadow: 0 4px 20px rgba(0,0,0,0.3);
    line-height: 1.1;
}

.coffee-hero p {
    font-size: 24px;
    opacity: 0.95;
    font-weight: 300;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
}

.coffee-btn {
    display: inline-block;
    margin-top: 35px;
    padding: 16px 48px;
    background: linear-gradient(135deg, #c49a6c 0%, #a47c50 100%);
    color: white;
    border-radius: 50px;
    text-decoration: none;
    font-size: 18px;
    font-weight: 600;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 8px 25px rgba(196, 154, 108, 0.4);
    letter-spacing: 0.5px;
}

.coffee-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 35px rgba(196, 154, 108, 0.5);
    background: linear-gradient(135deg, #a47c50 0%, #8b6844 100%);
}


.coffee-features {
    display: flex;
    justify-content: center;
    gap: 40px;
    max-width: 1200px;
    margin: 100px auto;
    padding: 0 30px;
}

.feature-box {
    flex: 1;
    background: linear-gradient(145deg, #ffffff 0%, #fefdfb 100%);
    padding: 45px 30px;
    text-align: center;
    border-radius: 24px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(196, 154, 108, 0.1);
    position: relative;
    overflow: hidden;
}

.feature-box::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background: linear-gradient(90deg, #c49a6c 0%, #a47c50 100%);
    transform: scaleX(0);
    transition: transform 0.4s ease;
}

.feature-box:hover::before {
    transform: scaleX(1);
}

.feature-box:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 50px rgba(0,0,0,0.12);
}

.feature-box h3 {
    margin-bottom: 15px;
    font-size: 24px;
    font-weight: 700;
    color: #2c2c2c;
}

.feature-box p {
    color: #6a6a6a;
    line-height: 1.6;
    font-size: 16px;
}


.about-section {
    display: flex;
    align-items: center;
    max-width: 1200px;
    margin: 120px auto;
    padding: 0 30px;
    gap: 70px;
}

.about-image, .about-text {
    width: 50%;
}

.about-image {
    position: relative;
}

.about-image img {
    width: 100%;
    border-radius: 24px;
    box-shadow: 0 20px 60px rgba(0,0,0,0.15);
    transition: transform 0.4s ease;
}

.about-image:hover img {
    transform: scale(1.02);
}

.about-image::after {
    content: "";
    position: absolute;
    top: 20px;
    right: -20px;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(196, 154, 108, 0.2) 0%, rgba(164, 124, 80, 0.2) 100%);
    border-radius: 24px;
    z-index: -1;
}

.about-text h2 {
    font-size: 48px;
    margin-bottom: 25px;
    font-weight: 800;
    background: linear-gradient(135deg, #2c2c2c 0%, #5a5a5a 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.about-text p {
    font-size: 18px;
    line-height: 1.8;
    color: #4a4a4a;
    font-weight: 400;
}


.product-section {
    text-align: center;
    padding: 120px 30px;
    background: linear-gradient(180deg, #fff8f0 0%, #fff3e7 100%);
}

.product-section h2 {
    font-size: 48px;
    margin-bottom: 60px;
    font-weight: 800;
    color: #2c2c2c;
}

.product-grid {
    display: flex;
    justify-content: center;
    gap: 40px;
    flex-wrap: wrap;
    max-width: 1200px;
    margin: 0 auto;
}

.product-card {
    width: calc(33.333% - 27px);
    min-width: 280px;
    background: #ffffff;
    padding: 30px;
    border-radius: 28px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.08);
    text-align: center;
    transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
    border: 1px solid rgba(196, 154, 108, 0.15);
    position: relative;
    overflow: hidden;
}

.product-card::before {
    content: "";
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, rgba(196, 154, 108, 0.05) 0%, transparent 100%);
    opacity: 0;
    transition: opacity 0.4s ease;
}

.product-card:hover::before {
    opacity: 1;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 60px rgba(0,0,0,0.15);
}

.product-card img {
    width: 100%;
    border-radius: 20px;
    margin-bottom: 20px;
    transition: transform 0.4s ease;
}

.product-card:hover img {
    transform: scale(1.05);
}

.product-card h3 {
    font-size: 22px;
    font-weight: 700;
    color: #2c2c2c;
}


.testimonials {
    background: linear-gradient(135deg, #fdf8f3 0%, #faf5ee 100%);
    padding: 120px 30px;
    text-align: center;
    position: relative;
}

.testimonials h2 {
    font-size: 48px;
    margin-bottom: 50px;
    font-weight: 800;
    color: #2c2c2c;
}

.testimonial-box {
    max-width: 800px;
    margin: auto;
    font-size: 22px;
    line-height: 1.9;
    font-style: italic;
    color: #4a4a4a;
    padding: 50px;
    background: white;
    border-radius: 24px;
    box-shadow: 0 15px 50px rgba(0,0,0,0.08);
    position: relative;
    font-weight: 300;
}

.testimonial-box::before {
    content: """;
    position: absolute;
    top: 15px;
    left: 30px;
    font-size: 80px;
    color: rgba(196, 154, 108, 0.2);
    font-family: Georgia, serif;
    line-height: 1;
}


.newsletter {
    text-align: center;
    padding: 100px 40px;
    background: linear-gradient(135deg, #c49a6c 0%, #a47c50 100%);
    color: white;
    position: relative;
    overflow: hidden;
}

.newsletter::before {
    content: "";
    position: absolute;
    top: -50%;
    right: -10%;
    width: 500px;
    height: 500px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.newsletter h2 {
    font-size: 42px;
    margin-bottom: 18px;
    font-weight: 800;
    position: relative;
}

.newsletter p {
    font-size: 18px;
    margin-bottom: 35px;
    opacity: 0.95;
    position: relative;
}

.newsletter-form {
    display: inline-flex;
    gap: 20px;
    position: relative;
}

.newsletter input {
    padding: 16px 24px;
    width: 320px;
    border-radius: 50px;
    border: none;
    outline: none;
    font-size: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.newsletter input:focus {
    box-shadow: 0 6px 25px rgba(0,0,0,0.15);
}

.newsletter button {
    padding: 16px 36px;
    background: #4a2f17;
    color: #fff;
    border: none;
    border-radius: 50px;
    cursor: pointer;
    transition: all 0.3s ease;
    font-weight: 600;
    font-size: 16px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.2);
}

.newsletter button:hover {
    background: #3a2412;
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0,0,0,0.3);
}


body, main, section, .site-content, .content-area, .entry-content {
    margin: 0 !important;
    padding: 0 !important;
}

footer, .site-footer {
    margin: 0;
    padding: 60px 0;
}


@media (max-width: 900px) {
    .coffee-hero h1 {
        font-size: 38px;
    }

    .coffee-hero p {
        font-size: 20px;
    }

    .coffee-features,
    .product-grid,
    .about-section {
        flex-direction: column;
        text-align: center;
    }

    .feature-box,
    .about-image,
    .about-text {
        width: 100%;
    }

    .product-card {
        width: 100%;
    }

    .about-image::after {
        display: none;
    }

    .about-section {
        gap: 40px;
    }

    .newsletter-form {
        flex-direction: column;
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
    }

    .newsletter input {
        width: 100%;
    }
}
</style>

<!-- HERO -->
<section class="coffee-hero">
    <div class="coffee-hero-content">
        <h1>A Taste of Perfection</h1>
        <p>Enjoy premium handcrafted coffee made fresh every day.</p>
        <a href="#" class="coffee-btn">Explore Our Menu</a>
    </div>
</section>
<br>

<section class="coffee-features">
    <div class="feature-box">
        <h3>☕ Premium Beans</h3>
        <p>Only the best beans roasted with care.</p>
    </div>
    <div class="feature-box">
        <h3>🔥 Fresh Roast</h3>
        <p>Perfect roasting for maximum flavor.</p>
    </div>
    <div class="feature-box">
        <h3>🚚 Fast Delivery</h3>
        <p>Get your coffee delivered right to your door.</p>
    </div>
</section>


<section class="about-section">
    <div class="about-image">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/img/about-coffee.jpg" alt="Our Coffee Story">
    </div>
    <div class="about-text">
        <h2>Our Story</h2>
        <p>
            We started as a small coffee shop with a simple mission:
            to bring joy through exceptional coffee. Every bean is selected,
            roasted, and prepared with passion and care.
        </p>
    </div>
</section>


<section class="product-section">
    <h2>Customer Favorites</h2>
    <div class="product-grid">
        <div class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/coffee1.jpg" alt="Dark Roast Blend">
            <h3>Dark Roast Blend</h3>
        </div>
        <div class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/coffee2.jpg" alt="Espresso Deluxe">
            <h3>Espresso Deluxe</h3>
        </div>
        <div class="product-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/coffee3.jpg" alt="Caramel Latte">
            <h3>Caramel Latte</h3>
        </div>
    </div>
</section>




<section class="newsletter">
    <h2>Join Our Coffee Club</h2>
    <p>Get exclusive offers and updates.</p>
    <div class="newsletter-form">
        <input type="email" placeholder="Enter your email">
        <button>Subscribe</button>
    </div>
</section>
<br>
<?php get_footer(); ?>