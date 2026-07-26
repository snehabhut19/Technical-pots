<?php
/**
 * Template: Single Course Category listing (taxonomy-course_category.php)
 * WordPress automatically loads this for term archives of the
 * "course_category" taxonomy (e.g. yoursite.com/course-category/web-design/).
 * Place it in your theme's root folder.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$term = get_queried_object();
?>

<div id="primary" class="content-area ccpt-course-category-archive">
	<main id="main" class="site-main">

		<header class="page-header">
			<h1 class="page-title">
				<?php
				/* translators: %s: course category name */
				printf( esc_html__( 'Category: %s', 'technical-pots' ), esc_html( $term->name ) );
				?>
			</h1>
			<?php if ( ! empty( $term->description ) ) : ?>
				<div class="term-description"><?php echo wp_kses_post( $term->description ); ?></div>
			<?php endif; ?>
		</header>

		<?php if ( have_posts() ) : ?>

			<div class="ccpt-course-grid">

				<?php while ( have_posts() ) : the_post(); ?>

					<article id="course-<?php the_ID(); ?>" <?php post_class( 'ccpt-course-card' ); ?>>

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

			<p><?php esc_html_e( 'No courses found in this category.', 'technical-pots' ); ?></p>

		<?php endif; ?>

	</main>
</div>

<?php
// get_sidebar();
get_footer();
