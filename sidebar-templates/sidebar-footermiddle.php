<?php
/**
 * Sidebar setup for footer full
 *
 * @package UnderStrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

$container = get_theme_mod( 'understrap_container_type' );

?>

<?php if ( is_active_sidebar( 'footermiddle' ) ) : ?>
	<?php dynamic_sidebar( 'footermiddle' ); ?>
<?php
endif;
