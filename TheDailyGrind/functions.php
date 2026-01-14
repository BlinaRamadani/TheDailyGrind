<?php
function thedailygrind_style() {
  wp_enqueue_style('thedailygrind-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
}
add_action('wp_enqueue_scripts', 'thedailygrind_style');


function thedailygrind_setup() {
    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('automatic-feed-links');
}
add_action( 'after_setup_theme', 'thedailygrind_setup' );

function thedailygrind_js(){
  wp_enqueue_script('thedailygrind-js',get_theme_file_uri('js/main.js'), array(), filemtime(get_theme_file_path('js/main.js')), true);
}
add_action ('wp_enqueue_scripts', 'thedailygrind_js');



add_action('wp_enqueue_scripts', function () {

  // Only on pages using aboutus.php
  if ( is_page_template('aboutus.php') ) {
    wp_enqueue_script(
      'tailwind-play',
      'https://cdn.tailwindcss.com'
    );
  }
});

function dg_load_fontawesome() {
    wp_enqueue_style(
        'font-awesome',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
        array(),
        '6.5.1'
    );
}
add_action('wp_enqueue_scripts', 'dg_load_fontawesome');


function handle_contact_form() {
    if(isset($_POST['name'], $_POST['email'], $_POST['message'], $_POST['subject'])){
        $name = sanitize_text_field($_POST['name']);
        $email = sanitize_email($_POST['email']);
        $subject = sanitize_text_field($_POST['subject']);
        $message = sanitize_textarea_field($_POST['message']);

        $to = get_option('admin_email');
        $headers = "From: $name <$email>";

        wp_mail($to, $subject, $message, $headers);

        wp_redirect(home_url('/thank-you'));
        exit;
    }
}
add_action('admin_post_nopriv_contact_form_submit', 'handle_contact_form');
add_action('admin_post_contact_form_submit', 'handle_contact_form');

?>