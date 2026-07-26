<?php
/**
 * =============================================================================
 * COURSES CPT, TAXONOMY & META BOX
 * -----------------------------------------------------------------------------
 * Add this code to your active theme's functions.php file
 * (or require it from there, e.g. require get_stylesheet_directory() . '/inc/courses.php';)
 * =============================================================================
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ------------------------------------------------------------------------
 * 1. REGISTER CUSTOM POST TYPE: "Courses"
 * ------------------------------------------------------------------------
 */
function ccpt_register_course_post_type() {

	$labels = array(
		'name'               => __( 'Courses', 'technical-pots' ),
		'singular_name'      => __( 'Course', 'technical-pots' ),
		'menu_name'          => __( 'Courses', 'technical-pots' ),
		'add_new'            => __( 'Add New', 'technical-pots' ),
		'add_new_item'       => __( 'Add New Course', 'technical-pots' ),
		'edit_item'          => __( 'Edit Course', 'technical-pots' ),
		'view_item'          => __( 'View Course', 'technical-pots' ),
		'all_items'          => __( 'All Courses', 'technical-pots' ),
		'search_items'       => __( 'Search Courses', 'technical-pots' ),
		'not_found'          => __( 'No courses found.', 'technical-pots' ),
		'not_found_in_trash' => __( 'No courses found in Trash.', 'technical-pots' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_nav_menus'  => true,
		'show_in_admin_bar'  => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'courses' ),
		'capability_type'    => 'post',
		'has_archive'        => true, // enables /courses/ archive -> archive-course.php
		'hierarchical'       => false,
		'menu_position'      => 20,
		'menu_icon'          => 'dashicons-welcome-learn-more',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
	);

	register_post_type( 'course', $args );
}
add_action( 'init', 'ccpt_register_course_post_type' );


/**
 * ------------------------------------------------------------------------
 * 2. REGISTER CUSTOM TAXONOMY: "Course Categories"
 * ------------------------------------------------------------------------
 */
function ccpt_register_course_taxonomy() {

	$labels = array(
		'name'              => __( 'Course Categories', 'technical-pots' ),
		'singular_name'     => __( 'Course Category', 'technical-pots' ),
		'search_items'      => __( 'Search Course Categories', 'technical-pots' ),
		'all_items'         => __( 'All Course Categories', 'technical-pots' ),
		'parent_item'       => __( 'Parent Category', 'technical-pots' ),
		'parent_item_colon' => __( 'Parent Category:', 'technical-pots' ),
		'edit_item'         => __( 'Edit Category', 'technical-pots' ),
		'update_item'       => __( 'Update Category', 'technical-pots' ),
		'add_new_item'      => __( 'Add New Category', 'technical-pots' ),
		'new_item_name'     => __( 'New Category Name', 'technical-pots' ),
		'menu_name'         => __( 'Course Categories', 'technical-pots' ),
	);

	$args = array(
		'hierarchical'      => true, // checkbox UI like post categories
		'labels'            => $labels,
		'show_ui'           => true,
		'show_admin_column' => true,
		'show_in_nav_menus' => true,
		'show_in_rest'      => true,
		'query_var'         => true,
		'rewrite'           => array( 'slug' => 'course-category' ), // -> taxonomy-course_category.php
	);

	register_taxonomy( 'course_category', array( 'course' ), $args );
}
add_action( 'init', 'ccpt_register_course_taxonomy' );


/**
 * ------------------------------------------------------------------------
 * 3. REGISTER THE META BOX: "Course Information"
 * ------------------------------------------------------------------------
 */
function ccpt_add_course_meta_box() {
	add_meta_box(
		'ccpt_course_information',
		__( 'Course Information', 'technical-pots' ),
		'ccpt_render_course_meta_box',
		'course',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ccpt_add_course_meta_box' );

function ccpt_render_course_meta_box( $post ) {

	// Nonce field for verification on save.
	wp_nonce_field( 'ccpt_save_course_meta', 'ccpt_course_meta_nonce' );

	$duration = get_post_meta( $post->ID, '_ccpt_course_duration', true );
	$fee      = get_post_meta( $post->ID, '_ccpt_course_fee', true );
	$level    = get_post_meta( $post->ID, '_ccpt_course_level', true );
	$deadline = get_post_meta( $post->ID, '_ccpt_admission_deadline', true );
	$featured = get_post_meta( $post->ID, '_ccpt_featured_course', true );

	$levels = array(
		'beginner'     => __( 'Beginner', 'technical-pots' ),
		'intermediate' => __( 'Intermediate', 'technical-pots' ),
		'advanced'     => __( 'Advanced', 'technical-pots' ),
	);
	?>
	<table class="form-table ccpt-meta-table">
		<tbody>
			<tr>
				<th><label for="ccpt_course_duration"><?php esc_html_e( 'Course Duration', 'technical-pots' ); ?></label></th>
				<td>
					<input type="text"
						id="ccpt_course_duration"
						name="ccpt_course_duration"
						value="<?php echo esc_attr( $duration ); ?>"
						class="regular-text"
						placeholder="<?php esc_attr_e( 'e.g. 6 Weeks / 3 Months', 'technical-pots' ); ?>" />
				</td>
			</tr>

			<tr>
				<th><label for="ccpt_course_fee"><?php esc_html_e( 'Course Fee', 'technical-pots' ); ?></label></th>
				<td>
					<input type="number"
						id="ccpt_course_fee"
						name="ccpt_course_fee"
						value="<?php echo esc_attr( $fee ); ?>"
						step="0.01"
						min="0"
						class="regular-text" />
				</td>
			</tr>

			<tr>
				<th><label for="ccpt_course_level"><?php esc_html_e( 'Course Level', 'technical-pots' ); ?></label></th>
				<td>
					<select id="ccpt_course_level" name="ccpt_course_level">
						<option value=""><?php esc_html_e( '— Select Level —', 'technical-pots' ); ?></option>
						<?php foreach ( $levels as $value => $label ) : ?>
							<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $level, $value ); ?>>
								<?php echo esc_html( $label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</td>
			</tr>

			<tr>
				<th><label for="ccpt_admission_deadline"><?php esc_html_e( 'Admission Deadline', 'technical-pots' ); ?></label></th>
				<td>
					<input type="date"
						id="ccpt_admission_deadline"
						name="ccpt_admission_deadline"
						value="<?php echo esc_attr( $deadline ); ?>" />
				</td>
			</tr>

			<tr>
				<th><label for="ccpt_featured_course"><?php esc_html_e( 'Featured Course', 'technical-pots' ); ?></label></th>
				<td>
					<label>
						<input type="checkbox"
							id="ccpt_featured_course"
							name="ccpt_featured_course"
							value="1"
							<?php checked( $featured, '1' ); ?> />
						<?php esc_html_e( 'Mark this course as featured', 'technical-pots' ); ?>
					</label>
				</td>
			</tr>
		</tbody>
	</table>
	<?php
}


/**
 * ------------------------------------------------------------------------
 * 4. SAVE META BOX DATA
 *    Nonce verification, capability check, sanitize everything.
 * ------------------------------------------------------------------------
 */
function ccpt_save_course_meta( $post_id ) {

	// Nonce check.
	if ( ! isset( $_POST['ccpt_course_meta_nonce'] ) ||
		! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ccpt_course_meta_nonce'] ) ), 'ccpt_save_course_meta' ) ) {
		return;
	}

	// Ignore autosaves.
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	// Ignore revisions/autosave copies.
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	// Confirm correct post type.
	if ( ! isset( $_POST['post_type'] ) || 'course' !== $_POST['post_type'] ) {
		return;
	}

	// Capability check.
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Course Duration (text).
	if ( isset( $_POST['ccpt_course_duration'] ) ) {
		update_post_meta( $post_id, '_ccpt_course_duration', sanitize_text_field( wp_unslash( $_POST['ccpt_course_duration'] ) ) );
	}

	// Course Fee (number).
	if ( isset( $_POST['ccpt_course_fee'] ) ) {
		$fee = sanitize_text_field( wp_unslash( $_POST['ccpt_course_fee'] ) );
		$fee = is_numeric( $fee ) ? floatval( $fee ) : 0;
		update_post_meta( $post_id, '_ccpt_course_fee', $fee );
	}

	// Course Level (whitelist check).
	if ( isset( $_POST['ccpt_course_level'] ) ) {
		$allowed_levels = array( 'beginner', 'intermediate', 'advanced' );
		$level          = sanitize_text_field( wp_unslash( $_POST['ccpt_course_level'] ) );
		if ( in_array( $level, $allowed_levels, true ) ) {
			update_post_meta( $post_id, '_ccpt_course_level', $level );
		} else {
			delete_post_meta( $post_id, '_ccpt_course_level' );
		}
	}

	// Admission Deadline (validated date).
	if ( isset( $_POST['ccpt_admission_deadline'] ) ) {
		$deadline_raw = sanitize_text_field( wp_unslash( $_POST['ccpt_admission_deadline'] ) );
		$date_obj     = DateTime::createFromFormat( 'Y-m-d', $deadline_raw );
		if ( $date_obj && $date_obj->format( 'Y-m-d' ) === $deadline_raw ) {
			update_post_meta( $post_id, '_ccpt_admission_deadline', $deadline_raw );
		} else {
			delete_post_meta( $post_id, '_ccpt_admission_deadline' );
		}
	}

	// Featured Course (checkbox — absent from $_POST when unchecked).
	$featured = isset( $_POST['ccpt_featured_course'] ) ? '1' : '0';
	update_post_meta( $post_id, '_ccpt_featured_course', $featured );
}
add_action( 'save_post', 'ccpt_save_course_meta' );


/**
 * ------------------------------------------------------------------------
 * 5. ADMIN LIST TABLE COLUMNS (optional convenience)
 * ------------------------------------------------------------------------
 */
function ccpt_course_columns( $columns ) {
	$columns['course_level']    = __( 'Level', 'technical-pots' );
	$columns['course_fee']      = __( 'Fee', 'technical-pots' );
	$columns['course_featured'] = __( 'Featured', 'technical-pots' );
	return $columns;
}
add_filter( 'manage_course_posts_columns', 'ccpt_course_columns' );

function ccpt_course_columns_content( $column, $post_id ) {
	switch ( $column ) {
		case 'course_level':
			$level  = get_post_meta( $post_id, '_ccpt_course_level', true );
			$labels = array(
				'beginner'     => __( 'Beginner', 'technical-pots' ),
				'intermediate' => __( 'Intermediate', 'technical-pots' ),
				'advanced'     => __( 'Advanced', 'technical-pots' ),
			);
			echo isset( $labels[ $level ] ) ? esc_html( $labels[ $level ] ) : '—';
			break;

		case 'course_fee':
			$fee = get_post_meta( $post_id, '_ccpt_course_fee', true );
			echo ( '' !== $fee ) ? esc_html( number_format_i18n( (float) $fee, 2 ) ) : '—';
			break;

		case 'course_featured':
			$featured = get_post_meta( $post_id, '_ccpt_featured_course', true );
			echo ( '1' === $featured ) ? '&#9733;' : '&#9734;';
			break;
	}
}
add_action( 'manage_course_posts_custom_column', 'ccpt_course_columns_content', 10, 2 );
