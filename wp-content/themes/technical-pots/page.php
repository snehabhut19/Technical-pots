<?php
get_header(); 
get_template_part('page-templates/common/hero-img');
?>
<div class="common-content container relative ptb-60">
	<div class="row">
		<div class="col-md-12">
			<div class="cms-details">
				<?php while ( have_posts() ) : the_post(); 
					the_content();
				endwhile; ?>
			</div>
		</div>
	</div>
</div>
<?php
get_footer();
?>