<?php
function ds_style() {
  wp_enqueue_style('digitalschool-style', get_stylesheet_uri(), array(), filemtime(get_stylesheet_directory() . '/style.css'));
}
add_action('wp_enqueue_scripts', 'ds_style');


function digitalschool_setup() {
    register_nav_menus( array(
        'primary' => 'Primary Menu',
    ) );
    add_theme_support('post-thumbnails');
    add_theme_support('title-tag');
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption'));
    add_theme_support('automatic-feed-links');
}
add_action( 'after_setup_theme', 'digitalschool_setup' );

function ds_js(){
  wp_enqueue_script('ds-js',get_theme_file_uri('js/main.js'), array(), filemtime(get_theme_file_path('js/main.js')), true);
}
add_action ('wp_enqueue_scripts', 'ds_js');


add_action('wp_enqueue_scripts', function () {

  // Only on pages using aboutus.php
  if ( is_page_template('aboutus.php') ) {
    wp_enqueue_script(
      'tailwind-play',
      'https://cdn.tailwindcss.com'
    );
  }
});
?>