<?php
/**
 * Template Name: Home
 *
 * Template for displaying a page without sidebar even if a sidebar widget is published.
 *
 * @package UnderStrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

get_header();
?>
<div class="home-banner">
    <?php if ( !function_exists('dynamic_sidebar') || !dynamic_sidebar("topfull") ) : ?><?php endif;?>
</div>
<section id="afrimvoeSlider" class="">
    <?php echo do_shortcode( '['.get_theme_mod( 'slider_section_shortcode').']' ); ?>
</section>
<section id="services-container" class="py-4">
    <div class="container">
        <h2 class="title"><span><?php echo get_theme_mod( 'service_section_title'); ?></span></h2>
        <?php echo do_shortcode( '['.get_theme_mod( 'service_section_shortcode').']' ); ?>
    </div>
</section>
<section id="notre-equipe-container" class="py-4">
    <div class="container">
        <h2 class="title"><span><?php echo get_theme_mod( 'team_section_title'); ?></span></h2>
        <div class="py-2"><?php echo do_shortcode( '['.get_theme_mod( 'team_section_shortcode').']' ); ?></div>
    </div>
</section>
<section id="actualites_recentes" class="py-4">
    <div class="container">
        <h2 class="title"><span><?php echo get_theme_mod( 'last_posts_section_title'); ?></span></h2>
        <div class="py-2"><?php echo do_shortcode( '['.get_theme_mod( 'last_posts_section_shortcode').']' ); ?></div>
    </div>
</section>
<section id="partenaires" class="py-4">
    <div class="container">
        <h2 class="title"><span><?php echo get_theme_mod( 'partner_section_title'); ?></span></h2>
        <div class="py-2"><?php echo do_shortcode( '['.get_theme_mod( 'partner_section_shortcode').']' ); ?></div>
    </div>
</section>
<?php
get_footer();
