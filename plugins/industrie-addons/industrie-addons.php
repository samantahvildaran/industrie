<?php
/**
 * Plugin Name: Industrie Addons
 * Description: مجموعه ویجت‌ها و امکانات اختصاصی قالب Industrie برای صفحه‌ساز Elementor.
 * Plugin URI:  https://rstheme.com/
 * Version:     1.3.0
 * Author:      rs-theme
 * Author URI:  https://rstheme.com/
 * Text Domain: rsaddon
 */

if (!defined('ABSPATH')) {
    exit;
}
define( 'RSADDON_FILE', __FILE__ );
define( 'RSADDON_DIR_PATH_PRO', plugin_dir_path( __FILE__ ) );
define( 'RSADDON_DIR_URL_PRO', plugin_dir_url( __FILE__ ) );
define( 'RSADDON_ASSETS_PRO', trailingslashit( RSADDON_DIR_URL_PRO . 'assets' ) );
define('RSELEMENT_VERSION','1.3.0');
define( 'RSADDON_PLUGIN_FILE', __FILE__ );
require RSADDON_DIR_PATH_PRO . 'base.php';
require RSADDON_DIR_PATH_PRO . 'post-type/post-type.php';
require RSADDON_DIR_PATH_PRO . 'inc/widgets/post_recent_widget.php';
require RSADDON_DIR_PATH_PRO . 'inc/widgets/social-icon.php';
require RSADDON_DIR_PATH_PRO . 'inc/widgets/rs_contact.php';
require RSADDON_DIR_PATH_PRO . 'inc/widgets/rs_cta.php';
// RSTheme remote marketing/advertising module intentionally disabled.
require_once RSADDON_DIR_PATH_PRO .'/cmb2/init.php';
require_once RSADDON_DIR_PATH_PRO .'/cmb2/rs-functions.php';
add_image_size( 'rsaddon-team-round-style', 500, 500, true );

/**
 * Include files for plugin admin section
 */
require RSADDON_DIR_PATH_PRO . 'admin/admin-init.php';

// Allow additional font file types
if(!function_exists('allow_induste_custom_font_upload')){
    function allow_induste_custom_font_upload($mimes) {
    $mimes['woff'] = 'font/woff';
    $mimes['woff2'] = 'font/woff2';
    $mimes['ttf'] = 'font/ttf';
    $mimes['otf'] = 'font/otf';
    $mimes['eot'] = 'font/eot';
    return $mimes;
    }

    add_filter('upload_mimes', 'allow_induste_custom_font_upload');

}


if(!function_exists('induste_font__filetypes')){
    function induste_font__filetypes( $data, $file, $filename, $mimes, $real_mime ) {
        if ( ! empty( $data['ext'] ) && ! empty( $data['type'] ) ) {
            return $data;
        }
        $wp_file_type = wp_check_filetype( $filename, $mimes );
        if ( 'ttf' === $wp_file_type['ext'] ) {
            $data['ext'] = 'ttf';
            $data['type'] = 'font/ttf';
        }
        if ( 'otf' === $wp_file_type['ext'] ) {
            $data['ext'] = 'otf';
            $data['type'] = 'font/otf';
        }
        if ( 'woff' === $wp_file_type['ext'] ) {
            $data['ext'] = 'woff';
            $data['type'] = 'font/woff';
        }
        if ( 'woff2' === $wp_file_type['ext'] ) {
            $data['ext'] = 'woff2';
            $data['type'] = 'font/woff2';
        }
        if ( 'eot' === $wp_file_type['ext'] ) {
            $data['ext'] = 'eot';
            $data['type'] = 'font/eot';
        }
        return $data;
    }
    add_filter( 'wp_check_filetype_and_ext', 'induste_font__filetypes', 10, 5 );
}

// Get All Post Types
function RS_get_post_types() {
    $output_post_types = array();

    $args = array(
        'public' => true,
    );

    $output = 'names';
    $operator = 'and';

    $selected_post_types = get_post_types( $args, $output, $operator );

    $exclude_post_types = array(
        'page',
        'e-floating-buttons',
        'elementor-rshf',
        'attachment',
        'elementor_library'
    );

    foreach ( $selected_post_types as $type ) {
        if ( in_array( $type, $exclude_post_types, true ) ) {
            continue;
        }

        $output_post_types[ $type ] = $type;
    }

    return $output_post_types;
}

// Get All Post Types Category
function RS_get_categories( $post_type = 'post' ) {
    $all_categories = array();
    $taxonomies = get_object_taxonomies( $post_type, 'objects' );

    foreach ( $taxonomies as $taxonomy ) {
        if ( ! $taxonomy->hierarchical ) {
            continue;
        }

        $terms = get_terms( array(
            'taxonomy'   => $taxonomy->name,
            'hide_empty' => true,
        ) );

        if ( is_wp_error( $terms ) ) {
            continue;
        }

        foreach ( $terms as $term ) {
            $all_categories[ $term->slug ] = $term->name;
        }
    }

    return $all_categories;
}

// Get Posts of a Post Type as id => title
function RS_get_posts_by_type( $post_type = 'post', $limit = 100 ) {
    $output_posts = array();

    $post_ids = get_posts( array(
        'post_type'      => $post_type,
        'post_status'    => 'publish',
        'posts_per_page' => $limit,
        'orderby'        => 'title',
        'order'          => 'ASC',
        'fields'         => 'ids',
    ) );

    foreach ( $post_ids as $post_id ) {
        $output_posts[ $post_id ] = get_the_title( $post_id );
    }

    return $output_posts;
}

// RS Post type elementor support  on activation
function induste_custom_post_type_elementor_support_on_activation() {
    $post_types = ['page', 'post', 'teams', 'services', 'careers', 'testimonials', 'events', 'portfolios', 'elementor-rshf']; // Your CPT slugs
    $existing_support = get_option('elementor_cpt_support', []);
    $merged = array_unique(array_merge($existing_support, $post_types));
    sort($merged);
    
    if ($merged !== $existing_support) {
        update_option('elementor_cpt_support', $merged);
    }

    //disable elementor default styles
    update_option('elementor_disable_color_schemes', 'yes');
    update_option('elementor_disable_typography_schemes', 'yes');
}

register_activation_hook(__FILE__, 'induste_custom_post_type_elementor_support_on_activation');
