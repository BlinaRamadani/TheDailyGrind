<?php
/*
Template Name: Contact Us
*/
get_header();
?>

<!-- Contact Section Between Header & Footer -->
<section class="contact-section">
    <div class="contact-card">
        <h2>Contact Us</h2>
        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
            <input type="hidden" name="action" value="contact_form_submit">
            <input type="text" name="name" placeholder="First Name" required>
            <input type="text" name="lastname" placeholder="Last Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <textarea name="message" rows="5" placeholder="Write your message..." required></textarea>
            <button type="submit">Send Message</button>
        </form>
    </div>
</section>

<?php get_footer(); ?>
