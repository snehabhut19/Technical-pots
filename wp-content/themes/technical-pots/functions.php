<?php
require get_template_directory() . '/inc/functions-courses.php';
// require get_template_directory() . '/inc/posttype-functions.php';
// require get_template_directory() . '/inc/bootstrap-navwalker.php';
// require get_template_directory() . '/inc/ajax-functions.php';

register_nav_menus(
	array(
		'main_menu'    => __( 'Main Menu' ),
		'footer_quick_links_menu'    => __( 'Footer Quick Links Menu' ),
        'privacy_footer_links' => __('Privacy Footer Links'),
	)
);

/* Enqueue Scripts & Enqueue Style */
function wpdocs_theme_name_scripts() {
    // Fonts & Bootstrap CDN
    wp_enqueue_style( 'google-font-lexend', 'https://fonts.googleapis.com/css2?family=Lexend+Deca:wght@300;400;500;600;700&display=swap', array(), null );
    wp_enqueue_style( 'bootstrap-css', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3' );
    wp_enqueue_style( 'bootstrap-icons', 'https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css', array(), '1.11.3' );

    // Enqueue theme styles
    wp_enqueue_style( 'theme-style-css', get_template_directory_uri() . '/style.css', false, '1.1', 'all' );
    wp_enqueue_style( 'style-min-css', get_template_directory_uri() . '/css/style.css' );
    wp_enqueue_style( 'responsive-css', get_template_directory_uri() . '/css/responsive.css' );
    wp_enqueue_style( 'course-css', get_template_directory_uri() . '/css/course.css' );
   
    // Enqueue scripts
    wp_enqueue_script( 'jquery' );
    wp_enqueue_script( 'bootstrap-js', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true );
    wp_enqueue_script( 'main-js', get_template_directory_uri() . '/js/main.js', array(), null, true );
    wp_localize_script( 'main-js', 'ajax_object', array( 'ajaxurl' => admin_url( 'admin-ajax.php' ) ) );
    wp_enqueue_script( 'script-js', get_template_directory_uri() . '/js/script.js', array('jquery'), null, true );
}
add_action( 'wp_enqueue_scripts', 'wpdocs_theme_name_scripts' );

function cc_mime_types($mimes)
{
    $mimes['svg'] = 'image/svg+xml';
    $mimes['ico'] = 'image/vnd.microsoft.icon';
    $mimes['webp'] = 'image/webp';
    

    return $mimes;
}
add_filter('upload_mimes', 'cc_mime_types');

/**
 * Enable Featured Image (Thumbnail) Support
 */
function mytheme_setup() {
    add_theme_support('post-thumbnails');

    // Enable for specific post types (optional)
    add_post_type_support('post', 'thumbnail');
    
}
add_action('after_setup_theme', 'mytheme_setup');



class Bootstrap_NavWalker extends Walker_Nav_Menu {

    public function start_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $submenu = ($depth > 0) ? ' sub-menu' : '';
        $output .= "\n$indent<ul class=\"dropdown-menu{$submenu}\">\n";
    }

    public function end_lvl(&$output, $depth = 0, $args = null) {
        $indent = str_repeat("\t", $depth);
        $output .= "$indent</ul>\n";
    }

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {

        $has_children = in_array('menu-item-has-children', $item->classes);

        $classes = empty($item->classes) ? array() : (array) $item->classes;

        $classes[] = 'nav-item';

        if ($has_children && $depth == 0) {
            $classes[] = 'dropdown';
        }

        $class_names = implode(' ', array_filter($classes));

        $output .= '<li class="' . esc_attr($class_names) . '">';

        $atts = array();

        $atts['href'] = !empty($item->url) ? $item->url : '';

        if ($depth == 0) {
            $atts['class'] = 'nav-link';
        } else {
            $atts['class'] = 'dropdown-item';
        }

        if ($item->current || $item->current_item_ancestor) {
            $atts['class'] .= ' active';
        }

        if ($has_children && $depth == 0) {
            $atts['class'] .= ' dropdown-toggle';
            $atts['data-bs-toggle'] = 'dropdown';
            $atts['role'] = 'button';
            $atts['aria-expanded'] = 'false';
        }

        $attributes = '';

        foreach ($atts as $attr => $value) {
            if (!empty($value)) {
                $value = ($attr == 'href') ? esc_url($value) : esc_attr($value);
                $attributes .= ' ' . $attr . '="' . $value . '"';
            }
        }

        $item_output  = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= $item_output;
    }

    public function end_el(&$output, $item, $depth = 0, $args = null) {
        $output .= "</li>\n";
    }
}

// --------------------------------------------------------------------------
// Custom Post Type for Lead Submissions
// --------------------------------------------------------------------------
function register_lead_submission_cpt() {
    $labels = array(
        'name'                  => _x( 'Lead Submissions', 'Post Type General Name', 'text_domain' ),
        'singular_name'         => _x( 'Lead Submission', 'Post Type Singular Name', 'text_domain' ),
        'menu_name'             => __( 'Lead Submissions', 'text_domain' ),
        'name_admin_bar'        => __( 'Lead Submission', 'text_domain' ),
        'all_items'             => __( 'All Submissions', 'text_domain' ),
        'add_new_item'          => __( 'Add New Submission', 'text_domain' ),
        'add_new'               => __( 'Add New', 'text_domain' ),
        'new_item'              => __( 'New Submission', 'text_domain' ),
        'edit_item'             => __( 'Edit Submission', 'text_domain' ),
        'update_item'           => __( 'Update Submission', 'text_domain' ),
        'view_item'             => __( 'View Submission', 'text_domain' ),
        'search_items'          => __( 'Search Submissions', 'text_domain' ),
        'not_found'             => __( 'Not found', 'text_domain' ),
        'not_found_in_trash'    => __( 'Not found in Trash', 'text_domain' ),
    );
    $args = array(
        'label'                 => __( 'Lead Submission', 'text_domain' ),
        'description'           => __( 'Lead Submissions Form Data', 'text_domain' ),
        'labels'                => $labels,
        'supports'              => array( 'title', 'custom-fields' ),
        'hierarchical'          => false,
        'public'                => false,
        'show_ui'               => true,
        'show_in_menu'          => true,
        'menu_position'         => 25,
        'menu_icon'             => 'dashicons-feedback',
        'show_in_admin_bar'     => true,
        'show_in_nav_menus'     => false,
        'can_export'            => true,
        'has_archive'           => false,
        'exclude_from_search'   => true,
        'publicly_queryable'    => false,
        'capability_type'       => 'post',
    );
    register_post_type( 'lead_submission', $args );
}
add_action( 'init', 'register_lead_submission_cpt', 0 );

// --------------------------------------------------------------------------
// Handle Lead Form AJAX Submission
// --------------------------------------------------------------------------
function handle_lead_form_submission() {
    if ( ! isset( $_POST['email'] ) || empty( $_POST['email'] ) ) {
        wp_send_json_error( array( 'message' => 'Email is required.' ) );
    }

    $enquiry_as = sanitize_text_field( $_POST['enquiry_as'] ?? '' );
    $level_interest = sanitize_text_field( $_POST['level_interest'] ?? '' );
    $programme = sanitize_text_field( $_POST['programme'] ?? '' );
    $first_name = sanitize_text_field( $_POST['first_name'] ?? '' );
    $last_name = sanitize_text_field( $_POST['last_name'] ?? '' );
    $country = sanitize_text_field( $_POST['country'] ?? '' );
    $city = sanitize_text_field( $_POST['city'] ?? '' );
    $phone = sanitize_text_field( $_POST['phone'] ?? '' );
    $email = sanitize_email( $_POST['email'] ?? '' );

    // Create a new post in the custom post type lead_submission
    $post_title = $first_name . ' ' . $last_name . ' - ' . $email;
    $post_id = wp_insert_post( array(
        'post_title'   => $post_title,
        'post_type'    => 'lead_submission',
        'post_status'  => 'publish',
    ) );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array( 'message' => 'Failed to save submission detail.' ) );
    }

    // Save fields as post metadata
    update_post_meta( $post_id, 'enquiry_as', $enquiry_as );
    update_post_meta( $post_id, 'level_interest', $level_interest );
    update_post_meta( $post_id, 'programme_interest', $programme );
    update_post_meta( $post_id, 'first_name', $first_name );
    update_post_meta( $post_id, 'last_name', $last_name );
    update_post_meta( $post_id, 'country', $country );
    update_post_meta( $post_id, 'city', $city );
    update_post_meta( $post_id, 'phone', $phone );
    update_post_meta( $post_id, 'email', $email );

    wp_send_json_success( array( 'message' => 'Detail saved successfully.' ) );
}
add_action( 'wp_ajax_submit_lead_form', 'handle_lead_form_submission' );
add_action( 'wp_ajax_nopriv_submit_lead_form', 'handle_lead_form_submission' );



// --------------------------------------------------------------------------
// Admin Columns
// --------------------------------------------------------------------------
function lead_submission_columns($columns){

    return array(
        'cb'          => '<input type="checkbox" />',
        'title'       => 'Name',
        'email'       => 'Email',
        'phone'       => 'Phone',
        'programme'   => 'Programme',
        'country'     => 'Country',
        'date'        => 'Date'
    );

}
add_filter('manage_lead_submission_posts_columns','lead_submission_columns');



function lead_submission_column_content($column,$post_id){

    switch($column){

        case 'email':
            echo esc_html(get_post_meta($post_id,'email',true));
        break;

        case 'phone':
            echo esc_html(get_post_meta($post_id,'phone',true));
        break;

        case 'programme':
            echo esc_html(get_post_meta($post_id,'programme_interest',true));
        break;

        case 'country':
            echo esc_html(get_post_meta($post_id,'country',true));
        break;

    }

}
add_action('manage_lead_submission_posts_custom_column','lead_submission_column_content',10,2);




// --------------------------------------------------------------------------
// Details Metabox
// --------------------------------------------------------------------------
function lead_submission_metabox(){

    add_meta_box(
        'lead_submission_details',
        'Lead Submission Details',
        'lead_submission_metabox_callback',
        'lead_submission',
        'normal',
        'high'
    );

}
add_action('add_meta_boxes','lead_submission_metabox');



function lead_submission_metabox_callback($post){

    $fields = array(
        'enquiry_as'         => 'Enquiry As',
        'level_interest'     => 'Level of Interest',
        'programme_interest' => 'Programme',
        'first_name'         => 'First Name',
        'last_name'          => 'Last Name',
        'country'            => 'Country',
        'city'               => 'City',
        'phone'              => 'Phone',
        'email'              => 'Email',
    );

    echo '<table class="widefat striped">';
    echo '<tbody>';

    foreach($fields as $key => $label){

        echo '<tr>';
        echo '<th width="220">'.$label.'</th>';
        echo '<td>'.esc_html(get_post_meta($post->ID,$key,true)).'</td>';
        echo '</tr>';

    }

    echo '</tbody>';
    echo '</table>';

}



// --------------------------------------------------------------------------
// Make Read Only
// --------------------------------------------------------------------------
function lead_submission_remove_support(){

    remove_post_type_support('lead_submission','editor');

}
add_action('admin_init','lead_submission_remove_support');