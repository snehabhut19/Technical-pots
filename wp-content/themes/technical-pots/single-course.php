<?php
/**
 * Template: Course Detail (single-course.php)
 * WordPress automatically loads this file for single "course" posts
 * because the CPT slug is "course". Place it in your theme's root folder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div id="primary" class="content-area ccpt-single-course">
	<main id="main" class="site-main">

		<?php while ( have_posts() ) : the_post(); ?>

			<article id="course-<?php the_ID(); ?>" <?php post_class(); ?>>

				<header class="entry-header">
					<h1 class="entry-title"><?php the_title(); ?></h1>
				</header>

				<?php if ( has_post_thumbnail() ) : ?>
					<div class="course-thumbnail">
						<?php the_post_thumbnail( 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="entry-content">
					<?php the_content(); ?>
				</div>

				<?php
				/**
				 * ------------------------------------------------------------
				 * COURSE INFORMATION (from the custom meta box)
				 * All values are escaped before output.
				 * ------------------------------------------------------------
				 */
				$post_id  = get_the_ID();
				$duration = get_post_meta( $post_id, '_ccpt_course_duration', true );
				$fee      = get_post_meta( $post_id, '_ccpt_course_fee', true );
				$level    = get_post_meta( $post_id, '_ccpt_course_level', true );
				$deadline = get_post_meta( $post_id, '_ccpt_admission_deadline', true );
				$featured = get_post_meta( $post_id, '_ccpt_featured_course', true );

				$level_labels = array(
					'beginner'     => __( 'Beginner', 'technical-pots' ),
					'intermediate' => __( 'Intermediate', 'technical-pots' ),
					'advanced'     => __( 'Advanced', 'technical-pots' ),
				);
				$level_display = isset( $level_labels[ $level ] ) ? $level_labels[ $level ] : '';

				$deadline_display = '';
				if ( $deadline ) {
					$date_obj         = DateTime::createFromFormat( 'Y-m-d', $deadline );
					$deadline_display = $date_obj ? $date_obj->format( get_option( 'date_format' ) ) : $deadline;
				}
				?>

				<section class="ccpt-course-details">
					<h2><?php esc_html_e( 'Course Information', 'technical-pots' ); ?></h2>
					<ul class="ccpt-course-info-list">

						<?php if ( $duration ) : ?>
							<li>
								<strong><?php esc_html_e( 'Duration:', 'technical-pots' ); ?></strong>
								<?php echo esc_html( $duration ); ?>
							</li>
						<?php endif; ?>

						<?php if ( '' !== $fee && null !== $fee ) : ?>
							<li>
								<strong><?php esc_html_e( 'Fee:', 'technical-pots' ); ?></strong>
								<?php echo esc_html( number_format_i18n( (float) $fee, 2 ) ); ?>
							</li>
						<?php endif; ?>

						<?php if ( $level_display ) : ?>
							<li>
								<strong><?php esc_html_e( 'Level:', 'technical-pots' ); ?></strong>
								<?php echo esc_html( $level_display ); ?>
							</li>
						<?php endif; ?>

						<?php if ( $deadline_display ) : ?>
							<li>
								<strong><?php esc_html_e( 'Admission Deadline:', 'technical-pots' ); ?></strong>
								<?php echo esc_html( $deadline_display ); ?>
							</li>
						<?php endif; ?>

						<?php if ( '1' === $featured ) : ?>
							<li class="ccpt-featured-badge">
								<strong><?php esc_html_e( 'Featured Course', 'technical-pots' ); ?></strong>
							</li>
						<?php endif; ?>

					</ul>
				</section>

				<?php
				/**
				 * ------------------------------------------------------------
				 * COURSE CATEGORIES (taxonomy terms)
				 * ------------------------------------------------------------
				 */
				$terms = get_the_terms( $post_id, 'course_category' );
				if ( $terms && ! is_wp_error( $terms ) ) :
					?>
					<section class="ccpt-course-categories">
						<strong><?php esc_html_e( 'Categories:', 'technical-pots' ); ?></strong>
						<ul class="ccpt-category-list">
							<?php foreach ( $terms as $term ) : ?>
								<li>
									<a href="<?php echo esc_url( get_term_link( $term ) ); ?>">
										<?php echo esc_html( $term->name ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</section>
				<?php endif; ?>

			</article>

			<?php
			// Optional: comments support.
			if ( comments_open() || get_comments_number() ) {
				comments_template();
			}
			?>

		<?php endwhile; ?>

	</main>
</div>

<?php
// get_sidebar();
get_footer();
