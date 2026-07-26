<?php
/**
 * Plugin Name: University Utilities
 * Plugin URI:  https://example.com/university-utilities
 * Description: Adds handy utility shortcodes for the University website, starting with [university_year] which outputs the current copyright line.
 * Version:     1.0.0
 * Author:      Sneha Bhut
 * License:     GPL v2 or later
 * Text Domain: university-utilities
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Plugin name.
define( 'UNIVERSITY_UTILITIES_NAME', 'University Utilities' );

/**
 * Shortcode handler for [university_year].
 *
 * Outputs: © 2026 University Website
 *
 * @param array $atts Shortcode attributes (unused, reserved for future use).
 * @return string The copyright line.
 */
function university_utilities_year_shortcode( $atts = array() ) {
    $atts = shortcode_atts(
        array(
            'text' => UNIVERSITY_UTILITIES_NAME,

        ),
        $atts,
        'university_year'
    );

    $year = date_i18n( 'Y' );

    $output = sprintf(
        '&copy; %d %s',
        $year,
        esc_html( $atts['text'] )
    );

    return $output;
}
add_shortcode( 'university_year', 'university_utilities_year_shortcode' );
