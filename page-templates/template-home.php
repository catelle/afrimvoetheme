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
    <div class="owl-carousel owl-theme">
        <div class="item" style="background-image:url('<?php echo esc_url(get_template_directory_uri().'/img/welcom.jpg'); ?>');"> </div>
        <div class="item" style="background-image:url('<?php echo esc_url(get_template_directory_uri().'/img/welcom.jpg'); ?>');"> </div>
        <div class="item" style="background-image:url('<?php echo esc_url(get_template_directory_uri().'/img/welcom.jpg'); ?>');"> </div>
    </div>
</section>
<section id="services" class="py-4">
    <div class="container">
        <h2><?php echo get_theme_mod( 'service_section_title'); ?></h2>
        <?php echo do_shortcode( '['.get_theme_mod( 'service_section_shortcode').']' ); ?>
    </div>
</section>
<section id="team">
    <div class="container">
        <h2 class="title py-3 mb-3 text-center border-bottom text-primary"><?php echo get_theme_mod( 'team_section_title', ''); ?></h2>
        <div class="row">
            <img src="<?php echo esc_url(get_theme_mod( 'team_section_image', get_template_directory_uri().'/img/team.jpg')); ?>" alt="">
        </div>
    </div>
</section>
<section id="news-letter">
    <div class="container">
        <div class="row">
            <p><?php echo get_theme_mod('newsletter_section_title', ''); ?></p>
        </div>
        <div class="row">
            <?php echo do_shortcode('[contact-form-7 id="39" title="Newsletter"]'); ?>
        </div>
    </div>
</section>
<?php
get_footer();
