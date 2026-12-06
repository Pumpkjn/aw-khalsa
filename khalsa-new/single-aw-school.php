<?php
/**
 * The template for displaying all single posts.
 *
 * @package khasal
 */

get_header(); ?>
	<div id="content">
		<div id="content-inner">
			<div id="primary" class="content-area">
				<main id="main" class="site-main" role="main">

				<?php
					do_action( 'storefront_single_post_before' );

					get_template_part( 'content', 'school' );

					do_action( 'storefront_single_post_after' );
				?>

				</main><!-- #main -->
			</div><!-- #primary -->
		</div>
	</div>
<?php
do_action( 'school_sidebar' );
get_footer();
