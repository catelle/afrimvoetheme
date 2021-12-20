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
<section id="services" class="py-4">
    <div class="container">
        <h2 class="title"><span><?php echo get_theme_mod( 'service_section_title'); ?></span></h2>
        <div class="row row-eq-height">
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-procedures"></i></span>
                        <h3>Soins Curatifs</h3>
                        <p>Prise en charge, consultations, cabinet dentaire, salle de soins intensifs, activité orientée vers l'hôpital de jour</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-heartbeat"></i></span>
                        <h3>Prévention et Réhabilitation</h3>
                        <p>Service de médecine de dépistage et de prévention proposant des bilans de santé complets à la demande</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-x-ray"></i></span>
                        <h3>Radiologie et Imagerie Médicale</h3>
                        <p>Consiste essentiellement en échographie, échodoppier, radiologie digitale, panoramique dentaire, scanner et IRM</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-vial"></i></span>
                        <h3>Analyses et Biologie Médicale</h3>
                        <p>Examens utiles en urgence et faisables via des automates multifonctions, hématologie, sérologies, biochimie, bactériologie, parasitologie</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-hospital-user"></i></span>
                        <h3>Explorations Fonctionnelles et Endoscopiques</h3>
                        <p>ECG, Holter, MAPA, EEG, EMG, spirométrie, débit urinaire, composition corporelle, Endoscopie digestive, ORL etc.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-pills"></i></span>
                        <h3>Pharmacie et Médecine Traditionnelle </h3>
                        <p>Le Centre Médical Afrimvoé Health Institute est doté d'une unité de pharmacie complète</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon"><i class="fas fa-chalkboard-teacher"></i></span>
                        <h3>Formation, Documentation et Recherche</h3>
                        <p>Le Centre Médical MultiSpécailités Afrimvoé est un site de stage dans tous ses domaines d'activité: radiologie, soins infirmiers, laboratoire, informatique, etc.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-3 p-2">
                <a href="#">
                    <div class="service-wrap">
                        <div class="service-bar"></div>
                        <span class="icon" href="#"><i class="fas fa-laptop-medical"></i></span>
                        <h3>Télémédecine et Téléradiologie</h3>
                        <p>Une plateforme de télémédecine pilotée par une équipe pluridisciplinaire</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>
<section id="notre-equipe" class="py-4">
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
