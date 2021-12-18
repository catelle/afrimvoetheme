<?php
/**
 * UnderStrap Theme Customizer
 *
 * @package UnderStrap
 */

// Exit if accessed directly.
defined( 'ABSPATH' ) || exit;

/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
if ( ! function_exists( 'understrap_customize_register' ) ) {
	/**
	 * Register basic customizer support.
	 *
	 * @param object $wp_customize Customizer reference.
	 */
	function understrap_customize_register( $wp_customize ) {
		$wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
		$wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
		$wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';
	}
}
add_action( 'customize_register', 'understrap_customize_register' );

if ( ! function_exists( 'understrap_theme_customize_register' ) ) {
	/**
	 * Register individual settings through customizer's API.
	 *
	 * @param WP_Customize_Manager $wp_customize Customizer reference.
	 */
	function understrap_theme_customize_register( $wp_customize ) {

		// Theme layout settings.
		$wp_customize->add_section(
			'understrap_theme_layout_options',
			array(
				'title'       => __( 'Theme Layout Settings', 'understrap' ),
				'capability'  => 'edit_theme_options',
				'description' => __( 'Container width and sidebar defaults', 'understrap' ),
				'priority'    => apply_filters( 'understrap_theme_layout_options_priority', 160 ),
			)
		);

		/**
		 * Select sanitization function
		 *
		 * @param string               $input   Slug to sanitize.
		 * @param WP_Customize_Setting $setting Setting instance.
		 * @return string Sanitized slug if it is a valid choice; otherwise, the setting default.
		 */
		function understrap_theme_slug_sanitize_select( $input, $setting ) {

			// Ensure input is a slug (lowercase alphanumeric characters, dashes and underscores are allowed only).
			$input = sanitize_key( $input );

			// Get the list of possible select options.
			$choices = $setting->manager->get_control( $setting->id )->choices;

			// If the input is a valid key, return it; otherwise, return the default.
			return ( array_key_exists( $input, $choices ) ? $input : $setting->default );

		}

		$wp_customize->add_setting(
			'understrap_container_type',
			array(
				'default'           => 'container',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'understrap_theme_slug_sanitize_select',
				'capability'        => 'edit_theme_options',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Control(
				$wp_customize,
				'understrap_container_type',
				array(
					'label'       => __( 'Container Width', 'understrap' ),
					'description' => __( 'Choose between Bootstrap\'s container and container-fluid', 'understrap' ),
					'section'     => 'understrap_theme_layout_options',
					'settings'    => 'understrap_container_type',
					'type'        => 'select',
					'choices'     => array(
						'container'       => __( 'Fixed width container', 'understrap' ),
						'container-fluid' => __( 'Full width container', 'understrap' ),
					),
					'priority'    => apply_filters( 'understrap_container_type_priority', 10 ),
				)
			)
		);

		$wp_customize->add_setting(
			'understrap_sidebar_position',
			array(
				'default'           => 'right',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
				'capability'        => 'edit_theme_options',
			)
		);

		$wp_customize->add_control(
			new WP_Customize_Control(
				$wp_customize,
				'understrap_sidebar_position',
				array(
					'label'             => __( 'Sidebar Positioning', 'understrap' ),
					'description'       => __(
						'Set sidebar\'s default position. Can either be: right, left, both or none. Note: this can be overridden on individual pages.',
						'understrap'
					),
					'section'           => 'understrap_theme_layout_options',
					'settings'          => 'understrap_sidebar_position',
					'type'              => 'select',
					'sanitize_callback' => 'understrap_theme_slug_sanitize_select',
					'choices'           => array(
						'right' => __( 'Right sidebar', 'understrap' ),
						'left'  => __( 'Left sidebar', 'understrap' ),
						'both'  => __( 'Left & Right sidebars', 'understrap' ),
						'none'  => __( 'No sidebar', 'understrap' ),
					),
					'priority'          => apply_filters( 'understrap_sidebar_position_priority', 20 ),
				)
			)
		);
		//facebook page
		$wp_customize->add_setting(
			'header_facebook_link',
			array(
				'default' => '#',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'header_facebook_link',
			array(
				'label'     => __( 'Lien page facebook', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//linkedin page
		$wp_customize->add_setting(
			'header_linkedin_link',
			array(
				'default' => '#',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'header_linkedin_link',
			array(
				'label'     => __( 'Lien page linkedin', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//instagram page
		$wp_customize->add_setting(
			'header_instagram_link',
			array(
				'default' => '#',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'header_instagram_link',
			array(
				'label'     => __( 'Lien page instagram', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//whatsapp number
		$wp_customize->add_setting(
			'header_whatsapp_number',
			array(
				'default' => '+237699270106',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'header_whatsapp_number',
			array(
				'label'     => __( 'Numéro whatsapp', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//second number
		$wp_customize->add_setting(
			'header_second_number',
			array(
				'default' => '+237675029458',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'header_second_number',
			array(
				'label'     => __( 'Seconde numéro', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//location
		$wp_customize->add_setting(
			'header_location',
			array(
				'default' => 'Batos, Yaoundé, BP:12809',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'header_location',
			array(
				'label'     => __( 'Localisation', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//email
		$wp_customize->add_setting(
			'header_email',
			array(
				'default' => 'contact@alphafinance.cm',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'header_email',
			array(
				'label'     => __( 'Email du site', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//btn text
		$wp_customize->add_setting(
			'header_btn_text',
			array(
				'default' => 'Devenir membre fondateur',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'header_btn_text',
			array(
				'label'     => __( 'Le texte du bouton', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);
		//btn link
		$wp_customize->add_setting(
			'header_btn_link',
			array(
				'default' => '#',
				'sanitize_callback' => 'esc_url_raw',
			)
		);
		$wp_customize->add_control(
			'header_btn_link',
			array(
				'label'     => __( 'Le lien du bouton', 'understrap' ),
				'section'   => 'title_tagline',
				'type'      => 'text',
				'priority'  => 20
			)
		);

		//------------Panel front static page settings-------------
		$wp_customize->add_panel( 'home_page', array(
			'title' => __( 'Home page' ),
			'description' => __( 'Cette partie permet de configurer la page d\'accueil du site' ), // Include html tags such as <p>.
			'priority' => 160, // Mixed with top-level-section hierarchy.
		  ) );	
		//Section welcom part
		$wp_customize->add_section( 'understrap_home_welcom', array(
			'title' => __( 'Welcom section settings' ),
			'description' => __( 'Cette partie permet de configurer la section bienvenue' ),
			'panel' => 'home_page', // Not typically needed.
			'capability' => 'edit_theme_options',
			'theme_supports' => '', // Rarely needed.
		  ) );	
		//setting for title
		$wp_customize->add_setting(
			'welcom_section_title',
			array(
				'default' => 'Bienvenue à Alpha Finance!',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'welcom_section_title',
			array(
				'label'     => __( 'Le title de la section bienvenue', 'understrap' ),
				'section'   => 'understrap_home_welcom',
				'type'      => 'text',
				'priority'  => 10
			)
		);
		//setting for image
		$wp_customize->add_setting('welcom_section_image', array(
			'transport'         => 'refresh',
			'height'         => 325,
		));
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'welcom_section_image_control', array(
			'label'             => __('Image de la section bienvenue', 'understrap'),
			'section'           => 'understrap_home_welcom',
			'settings'          => 'welcom_section_image', 
			'priority'  		=> 20   
		)));
		//setting for sub title
		$wp_customize->add_setting(
			'welcom_section_sub_title',
			array(
				'default' => 'Bienvenue sur le site de Alpha Finance!',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'welcom_section_sub_title',
			array(
				'label'     => __( 'Le sous-title de la section bienvenue', 'understrap' ),
				'section'   => 'understrap_home_welcom',
				'type'      => 'text',
				'priority'  => 30
			)
		);
		//setting for content
		$wp_customize->add_setting( 'welcom_section_content',
			array(
				'default' => '',
				'transport' => 'refresh',
				'sanitize_callback' => 'sanitize_text_field'
			)
		);
		$wp_customize->add_control( 'welcom_section_content',
			array(
			'label' => __( 'Le contenu' ),
			'description' => esc_html__( 'Contenu de la section welcom' ),
			'section' => 'understrap_home_welcom',
			'priority' => 40, // Optional. Order priority to load the control. Default: 10
			'type' => 'textarea',
			'capability' => 'edit_theme_options', // Optional. Default: 'edit_theme_options'
			'input_attrs' => array( // Optional.
				'class' => 'my-custom-class',
				'style' => 'border: 1px solid #999',
				'placeholder' => __( 'Enter content...' ),
			),
			)
		);
		//Section team part
		$wp_customize->add_section( 'understrap_home_team', array(
			'title' => __( 'Team section settings' ),
			'description' => __( 'Cette partie permet de configurer la section notre équipe' ),
			'panel' => 'home_page', // Not typically needed.
			'capability' => 'edit_theme_options',
			'theme_supports' => '', // Rarely needed.
		  ) );	
		//setting for title
		$wp_customize->add_setting(
			'team_section_title',
			array(
				'default' => 'Notre équipe',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'team_section_title',
			array(
				'label'     => __( 'Le title de la section notre équipe', 'understrap' ),
				'section'   => 'understrap_home_team',
				'type'      => 'text',
				'priority'  => 10
			)
		);
		//setting for image
		$wp_customize->add_setting('team_section_image', array(
			'transport'         => 'refresh',
			'height'         => 325,
		));
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'team_section_image_control', array(
			'label'             => __('Image de la section notre équipe', 'understrap'),
			'section'           => 'understrap_home_team',
			'settings'          => 'team_section_image', 
			'priority'  		=> 20   
		)));
		
		//Section team part
		$wp_customize->add_section( 'understrap_home_newsletter', array(
			'title' => __( 'NewsLetter section settings' ),
			'description' => __( 'Cette partie permet de configurer la section newsletter' ),
			'panel' => 'home_page', // Not typically needed.
			'capability' => 'edit_theme_options',
			'theme_supports' => '', // Rarely needed.
		  ) );	
		//setting for title
		$wp_customize->add_setting(
			'newsletter_section_title',
			array(
				'default' => 'Abonnez-vous au information de ALPHA FINANCE COOP en introduisant votre email dans le champ ci-dessous, puis cliquez sur "s\'abonner"',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'newsletter_section_title',
			array(
				'label'     => __( 'Le title de la section newsletter', 'understrap' ),
				'section'   => 'understrap_home_newsletter',
				'type'      => 'text',
				'priority'  => 10
			)
		);
		
		//Section services part
		$wp_customize->add_section( 'understrap_home_service', array(
			'title' => __( 'Services section settings' ),
			'description' => __( 'Cette partie permet de configurer la section services' ),
			'panel' => 'home_page', // Not typically needed.
			'capability' => 'edit_theme_options',
			'theme_supports' => '', // Rarely needed.
		  ) );	
		//setting for title
		$wp_customize->add_setting(
			'service_section_title',
			array(
				'default' => 'Nos produits & services',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'service_section_title',
			array(
				'label'     => __( 'Le title de la section service', 'understrap' ),
				'section'   => 'understrap_home_service',
				'type'      => 'text',
				'priority'  => 10
			)
		);
		//setting for shortcode
		$wp_customize->add_setting(
			'service_section_shortcode',
			array(
				'default' => 'SSW id=66',
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			'service_section_shortcode',
			array(
				'label'     => __( 'Le code court du contenu de la section service', 'understrap' ),
				'section'   => 'understrap_home_service',
				'type'      => 'text',
				'priority'  => 10
			)
		);
		/*$wp_customize->add_setting(
			'understrap_slider',
			array(
				'default'           => 'right',
				'type'              => 'theme_mod',
				'sanitize_callback' => 'sanitize_text_field',
				'capability'        => 'edit_theme_options',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Control(
				$wp_customize,
				'understrap_slider',
				array(
					'label'             => __( 'Sidebar Positioning', 'understrap' ),
					'description'       => __(
						'Set sidebar\'s default position. Can either be: right, left, both or none. Note: this can be overridden on individual pages.',
						'understrap'
					),
					'section'           => 'understrap_slider',
					'settings'          => 'understrap_slider',
					'type'              => 'select',
					'sanitize_callback' => 'understrap_theme_slug_sanitize_select',
					'choices'           => array(
						'right' => __( 'Right sidebar', 'understrap' ),
						'left'  => __( 'Left sidebar', 'understrap' ),
						'both'  => __( 'Left & Right sidebars', 'understrap' ),
						'none'  => __( 'No sidebar', 'understrap' ),
					),
					'priority'          => apply_filters( 'understrap_slider_priority', 120 ),
				)
			)
		);*/
	}
} // End of if function_exists( 'understrap_theme_customize_register' ).
add_action( 'customize_register', 'understrap_theme_customize_register' );

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
if ( ! function_exists( 'understrap_customize_preview_js' ) ) {
	/**
	 * Setup JS integration for live previewing.
	 */
	function understrap_customize_preview_js() {
		wp_enqueue_script(
			'understrap_customizer',
			get_template_directory_uri() . '/js/customizer.js',
			array( 'customize-preview' ),
			'20130508',
			true
		);
	}
}
add_action( 'customize_preview_init', 'understrap_customize_preview_js' );
