<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 * @package UnderStrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;
$container = get_theme_mod( 'understrap_container_type' );
?>
<?php //get_template_part( 'sidebar-templates/sidebar', 'footerfull' ); ?>
<div class="wrapper" id="wrapper-footer">
	<div class="<?php echo esc_attr( $container ); ?>">
		<footer class="site-footer" id="colophon">
			<div class="row">
				<div class="col-md-4 footer-widget">
					<?php get_template_part( 'sidebar-templates/sidebar', 'footerleft' ); ?>
				</div><!--col end -->
				<div class="col-md-4 footer-widget">
					<?php get_template_part( 'sidebar-templates/sidebar', 'footermiddle' ); ?>
				</div><!--col end -->
				<div class="col-md-4 footer-widget">
					<?php get_template_part( 'sidebar-templates/sidebar', 'footerright' ); ?>
				</div><!--col end -->
			</div><!-- row end -->
		</footer><!-- #colophon -->
	</div><!-- container end -->
</div><!-- wrapper end -->
<div id="copyright">
	&copy;Copyright <?php echo date('Y'); ?> <a href="http://afrimvoe.net" class="text-blue">AFRIMVOE</a> all rights reserved!
</div>
</div><!-- #page we need this extra closing tag here -->
<?php wp_footer(); ?>
</body>
</html>

