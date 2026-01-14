<?php
/*
Template Name: About Us
Template Post Type: page
*/
get_header();
?>


<!-- HERO -->
<section class="about-hero">
    <h1>Our Coffee Story</h1>
    <p>Brewing passion, serving community, one cup at a time</p>
</section>

<!-- Coffee Story / Values Section -->
<section class="about-section">
    <h2>Our Coffee Philosophy</h2>
    <div class="grid-3x2">
        <div>
            <div class="icon"><i class="fa-solid fa-mug-saucer" style="color: #683f06;"></i></div>
            <h3>Quality Beans</h3>
            <p>We source only the finest coffee beans from sustainable farms worldwide.</p>
        </div>
        <div>
            <div class="icon"><i class="fa-solid fa-seedling"style="color: #683f06;"></i></div>
            <h3>Sustainable Practices</h3>
            <p>Our processes are designed to protect the environment and support communities.</p>
        </div>
        <div>
            <div class="icon"><i class="fa-solid fa-people-group"style="color: #683f06;"></i></div>
            <h3>Community</h3>
            <p>Our café is a gathering place where people connect and make memories.</p>
        </div>
        <div>
            <div class="icon"><i class="fa-solid fa-truck-fast"style="color: #683f06;"></i></div>
            <h3>Fast Service</h3>
            <p>We make sure every cup is served quickly without compromising quality.</p>
        </div>
        <div>
            <div class="icon"><i class="fa-solid fa-gift"style="color: #683f06;"></i></div>
            <h3>Special Offers</h3>
            <p>Enjoy discounts and promotions to make your coffee experience even better.</p>
        </div>
        <div>
            <div class="icon"><i class="fa-solid fa-bell-concierge"style="color: #683f06;"></i></div>
            <h3>Support</h3>
            <p>Our team is ready to assist you with any questions or concerns you may have.</p>
        </div>
    </div>
</section>




<!-- TEAM (DYNAMIC) -->
<section class="team-section">
    <div class="about-container">
        <h2>Meet Our Team</h2>
        <div class="team-grid">

        <?php
        $team = new WP_Query([
            'post_type' => 'post',
            'posts_per_page' => -1,
            'category_name' => 'team',
            'orderby' => 'title',
            'order' => 'ASC',
        ]);

        if ($team->have_posts()) :
            while ($team->have_posts()) : $team->the_post();
                $role = function_exists('get_field') ? get_field('role') : '';
        ?>
            <div class="team-member">
                <div class="team-photo">
                    <?php if (has_post_thumbnail()) {
                        the_post_thumbnail('medium', ['alt' => get_the_title()]);
                    } ?>
                </div>
                <h4><?php the_title(); ?></h4>
                <?php if ($role): ?>
                    <p><?php echo esc_html($role); ?></p>
                <?php endif; ?>
            </div>
        <?php
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p style="color:#fff;">No team members found.</p>';
        endif;
        ?>

        </div>
    </div>
</section>



<?php get_footer(); ?>
