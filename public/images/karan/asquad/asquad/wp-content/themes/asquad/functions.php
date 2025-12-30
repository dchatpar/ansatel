<?php
function my_custom_theme_setup()
{
    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable featured images (post thumbnails)
    add_theme_support('post-thumbnails');

    // Add custom logo support
    add_theme_support('custom-logo', array(
        'height' => 100,
        'width' => 300,
        'flex-height' => true,
        'flex-width' => true,
    ));


    // Enable custom header support
    add_theme_support('custom-header', array(
        'width' => 1920,
        'height' => 600,
        'flex-height' => true,
        'flex-width' => true,
        'header-text' => false,
    ));

    // Enable automatic feed links
    add_theme_support('automatic-feed-links');

    // Enable HTML5 markup support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Enable selective refresh for widgets in the Customizer
    add_theme_support('customize-selective-refresh-widgets');

    // add_theme_support( 'woocommerce' );

    // Register navigation menus
    register_nav_menus(array(
        'main_menu' => __('Main Menu', 'my-custom-theme'),
        'footer_menu' => __('Footer Menu', 'my-custom-theme'),
    ));
}
add_action('after_setup_theme', 'my_custom_theme_setup');


function my_custom_theme_styles()
{
    // Enqueue Styles
    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css');
    wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css');
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
    wp_enqueue_style(
        'google-fonts',
        'https://fonts.googleapis.com/css2?family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Dancing+Script:wght@400;500;600;700&display=swap'
    );
    wp_enqueue_style('theme-style', get_template_directory_uri() . '/asset/css/style.css', array(), filemtime(get_template_directory() . '/asset/css/style.css'));
}
add_action('wp_enqueue_scripts', 'my_custom_theme_styles');


function my_custom_theme_scripts()
{
    // Enqueue Scripts
    wp_enqueue_script('tailwind', 'https://cdn.tailwindcss.com', array(), null, false);
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js', array(), null, true);
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), null, true);
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.1/gsap.min.js', array(), null, true);
    wp_enqueue_script('scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.1/ScrollTrigger.min.js', array('gsap'), null, true);
    wp_enqueue_script('animejs', 'https://cdn.jsdelivr.net/npm/animejs@3.2.1/lib/anime.min.js', array(), null, true);
    wp_enqueue_script('theme-script', get_template_directory_uri() . '/asset/js/script.js', array('jquery'), filemtime(get_template_directory() . '/asset/js/script.js'), true);
}
add_action('wp_enqueue_scripts', 'my_custom_theme_scripts');



class Main_Menu_Walker extends Walker_Nav_Menu
{
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item));

        $output .= '<a href="' . $item->url . '" class="hover:text-secondary transition-colors ' . esc_attr($class_names) . '">' . $item->title . '</a>';
    }
}

// Mobile Menu Walker
class Mobile_Menu_Walker extends Walker_Nav_Menu
{
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        $is_last = ($item->menu_order == $args->menu->count); // Check if it's the last item

        $output .= '<a href="' . $item->url . '" class="hover:text-secondary transition-colors py-2 ';

        // Add border except for last item
        if (!$is_last) {
            $output .= 'border-b border-secondary border-opacity-20';
        }

        $output .= '">' . $item->title . '</a>';
    }
}

// Footer Menu Walker
class Footer_Menu_Walker extends Walker_Nav_Menu
{
    function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
    {
        $output .= '<li><a href="' . $item->url . '" class="text-gray-300 hover:text-white transition-colors">' . $item->title . '</a></li>';
    }

    function start_lvl(&$output, $depth = 0, $args = array())
    {
        $output .= '<ul class="space-y-2">';
    }

    function end_lvl(&$output, $depth = 0, $args = array())
    {
        $output .= '</ul>';
    }
}

if (function_exists('acf_add_options_page')) {
    // Register the Options page
    acf_add_options_page(array(
        'page_title' => 'General Settings',
        'menu_title' => 'General Settings',
        'menu_slug' => 'general-settings',
        'capability' => 'manage_options', // User capability required
        'redirect' => false,
        'icon_url' => 'dashicons-admin-settings', // Icon for the menu
    ));
}


// AJAX Load More Posts
add_action('wp_ajax_load_more_posts', 'load_more_posts_handler');
add_action('wp_ajax_nopriv_load_more_posts', 'load_more_posts_handler');

function load_more_posts_handler() {
    $page = isset($_POST['page']) ? intval($_POST['page']) : 1;
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'paged' => $page,
        'post_status' => 'publish'
    );
    
    if($category !== 'all') {
        $args['category_name'] = $category;
    }
    
    $query = new WP_Query($args);
    
    if($query->have_posts()):
        while($query->have_posts()): $query->the_post();
            get_template_part('template/content', 'blog-card');
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p class="col-span-full text-center">No more articles found.</p>';
    endif;
    
    wp_die(); // Required to terminate immediately and return a proper response
}

// AJAX Filter Posts
add_action('wp_ajax_filter_posts', 'filter_posts_handler');
add_action('wp_ajax_nopriv_filter_posts', 'filter_posts_handler');

function filter_posts_handler() {
    $category = isset($_POST['category']) ? sanitize_text_field($_POST['category']) : 'all';
    
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'post_status' => 'publish'
    );
    
    if($category !== 'all') {
        $args['category_name'] = $category;
    }
    
    $query = new WP_Query($args);
    
    if($query->have_posts()):
        while($query->have_posts()): $query->the_post();
            get_template_part('template/content', 'blog-card');
        endwhile;
        wp_reset_postdata();
    else:
        echo '<p class="col-span-full text-center">No articles found in this category.</p>';
    endif;
    
    wp_die(); // Required to terminate immediately and return a proper response
}