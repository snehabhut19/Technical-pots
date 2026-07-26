<?php
/**
 * Template: Course Listing / Archive (archive-course.php)
 * WordPress automatically loads this file for the "course" CPT archive
 * (e.g. yoursite.com/courses/) since has_archive is enabled for the CPT.
 * Place it in your theme's root folder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<div id="primary" class="content-area ccpt-course-archive">
	<main id="main" class="site-main">

		<header class="page-header">
			<h1 class="page-title"><?php esc_html_e( 'Courses', 'technical-pots' ); ?></h1>
		</header>

		<?php if ( have_posts() ) : ?>

			<div class="ccpt-course-grid">

				<?php while ( have_posts() ) : the_post(); ?>

					<?php
					$post_id  = get_the_ID();
					$level    = get_post_meta( $post_id, '_ccpt_course_level', true );
					$fee      = get_post_meta( $post_id, '_ccpt_course_fee', true );
					$featured = get_post_meta( $post_id, '_ccpt_featured_course', true );

					$level_labels  = array(
						'beginner'     => __( 'Beginner', 'technical-pots' ),
						'intermediate' => __( 'Intermediate', 'technical-pots' ),
						'advanced'     => __( 'Advanced', 'technical-pots' ),
					);
					$level_display = isset( $level_labels[ $level ] ) ? $level_labels[ $level ] : '';

					$terms      = get_the_terms( $post_id, 'course_category' );
					$term_names = array();
					if ( $terms && ! is_wp_error( $terms ) ) {
						foreach ( $terms as $term ) {
							$term_names[] = $term->name; // escaped at output below
						}
					}
					?>

					<article id="course-<?php the_ID(); ?>" <?php post_class( 'ccpt-course-card' ); ?>>

						<?php if ( '1' === $featured ) : ?>
							<span class="ccpt-featured-badge"><?php esc_html_e( 'Featured', 'technical-pots' ); ?></span>
						<?php endif; ?>

						<a href="<?php the_permalink(); ?>" class="ccpt-course-card-link">
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="ccpt-course-thumb">
									<?php the_post_thumbnail( 'medium' ); ?>
								</div>
							<?php endif; ?>

							<h2 class="ccpt-course-title"><?php the_title(); ?></h2>
						</a>

						<div class="ccpt-course-excerpt">
							<?php the_excerpt(); ?>
						</div>

						<ul class="ccpt-course-meta">
							<?php if ( $level_display ) : ?>
								<li><strong><?php esc_html_e( 'Level:', 'technical-pots' ); ?></strong> <?php echo esc_html( $level_display ); ?></li>
							<?php endif; ?>

							<?php if ( '' !== $fee && null !== $fee ) : ?>
								<li><strong><?php esc_html_e( 'Fee:', 'technical-pots' ); ?></strong> <?php echo esc_html( number_format_i18n( (float) $fee, 2 ) ); ?></li>
							<?php endif; ?>

							<?php if ( $term_names ) : ?>
								<li>
									<strong><?php esc_html_e( 'Categories:', 'technical-pots' ); ?></strong>
									<?php echo esc_html( implode( ', ', $term_names ) ); ?>
								</li>
							<?php endif; ?>
						</ul>

						<a href="<?php the_permalink(); ?>" class="ccpt-read-more">
							<?php esc_html_e( 'View Course', 'technical-pots' ); ?>
						</a>

					</article>

				<?php endwhile; ?>

			</div>

			<div class="ccpt-pagination">
				<?php the_posts_pagination(); ?>
			</div>

		<?php else : ?>

			<p><?php esc_html_e( 'No courses found.', 'technical-pots' ); ?></p>

		<?php endif; ?>

	</main>
</div>

<?php
// get_sidebar();
get_footer();
