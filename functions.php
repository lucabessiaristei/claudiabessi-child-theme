<?php
function claudiabessi_enqueue_assets()
{
    wp_dequeue_style('hello-elementor');

    wp_enqueue_style(
        'tailwind-cdn',
        'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css'
    );

    // wp_enqueue_style(
    //     'claudiabessi-style',
    //     get_stylesheet_directory_uri() . '/assets/css/style.min.css',
    //     array(),
    //     filemtime(get_stylesheet_directory() . '/assets/css/style.min.css')
    // );
    wp_enqueue_style(
        'claudiabessi-style',
        get_stylesheet_directory_uri() . '/assets/css/style.min.css',
        array(),
        time()
    );
}
add_action('wp_enqueue_scripts', 'claudiabessi_enqueue_assets', 20);

// function claudiabessi_setup() {
//     add_theme_support('title-tag');
//     add_theme_support('post-thumbnails');
// }
// add_action('after_setup_theme', 'claudiabessi_setup');

class Image_Menu_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $classes = empty($item->classes) ? array() : (array) $item->classes;
        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args, $depth));
        $class_names = $class_names ? ' class="' . esc_attr($class_names) . '"' : '';
        
        $output .= '<li' . $class_names . '>';
        
        $atts = array();
        $atts['href'] = !empty($item->url) ? $item->url : '';
        $attributes = '';
        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $attributes .= ' ' . $attr . '="' . esc_attr($value) . '"';
            }
        }
        
        $image_url = get_post_meta($item->ID, '_menu_item_image', true);
        
        if ($image_url) {
            $version = filemtime(ABSPATH . parse_url($image_url, PHP_URL_PATH));
            $item_output = '<a' . $attributes . '>';
            $item_output .= '<img src="' . esc_url($image_url) . '?v=' . $version . '" alt="' . esc_attr($item->title) . '">';
            $item_output .= '</a>';
        } else {
            $item_output = '<a' . $attributes . '>' . $item->title . '</a>';
        }
        
        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);
    }
}

function add_menu_item_image_field($item_id, $item) {
    $image_url = get_post_meta($item_id, '_menu_item_image', true);
    ?>
    <p class="description description-wide">
        <label for="edit-menu-item-image-<?php echo $item_id; ?>">
            Menu Item Image URL<br>
            <input type="text" id="edit-menu-item-image-<?php echo $item_id; ?>" class="widefat" name="menu-item-image[<?php echo $item_id; ?>]" value="<?php echo esc_attr($image_url); ?>">
        </label>
    </p>
    <?php
}
add_action('wp_nav_menu_item_custom_fields', 'add_menu_item_image_field', 10, 2);

function save_menu_item_image_field($menu_id, $menu_item_db_id) {
    if (isset($_POST['menu-item-image'][$menu_item_db_id])) {
        update_post_meta($menu_item_db_id, '_menu_item_image', sanitize_text_field($_POST['menu-item-image'][$menu_item_db_id]));
    } else {
        delete_post_meta($menu_item_db_id, '_menu_item_image');
    }
}
add_action('wp_update_nav_menu_item', 'save_menu_item_image_field', 10, 2);


// home-page slider
require_once get_stylesheet_directory() . '/includes/slider-metabox.php';

//login required
function require_login() {
    if (!is_user_logged_in() && !is_admin()) {
        auth_redirect();
    }
}
add_action('template_redirect', 'require_login');