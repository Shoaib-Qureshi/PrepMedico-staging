<?php
/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @see http://tgmpluginactivation.com/configuration/ for detailed documentation.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1
 * @author     Thomas Griffin, Gary Jones, Juliette Reinders Folmer
 * @copyright  Copyright (c) 2011, Thomas Griffin
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */

/**
 * Include the TGM_Plugin_Activation class.
 */
require get_template_directory() . '/inc/tgm/class-tgm-plugin-activation.php';

add_action( 'tgmpa_register', 'zoomy_register_required_plugins' );
/**
 * Register the required plugins for this theme.
 *
 * This function is hooked into tgmpa_init, which is fired within the
 * TGM_Plugin_Activation class constructor.
 */
function zoomy_register_required_plugins(): void
{
	/*
	 * Array of plugin arrays. Required keys are name and slug.
	 * If the source is NOT from the .org repo, then source is also required.
	 */
	$plugins = array(

        array(
            'name'          => esc_html__( 'Advanced Custom Fields-pro', 'zoomy' ), // The plugin name.
            'slug'          => 'advanced-custom-fields-pro', // The plugin slug (typically the folder name).
            'source'        => 'https://wordpress-theme.spider-themes.net/3rd-plugins/advanced-custom-fields-pro.zip', // The plugin source.
            'required'      => true, // If false, the plugin is only 'recommended' instead of required.
        ),

        array(
            'name'          => esc_html__( 'Elementor', 'zoomy' ),
            'slug'          => 'elementor',
            'required'      => true,
        ),

        array(
            'name'          => esc_html__( 'Spider Elements', 'zoomy' ),
            'slug'          => 'spider-elements',
            'required'      => true,
        ),

        array(
            'name'          => esc_html__( 'Pro Elements', 'zoomy' ),
            'slug'          => 'pro-elements', // The plugin slug (typically the folder name).
            'source'        => 'https://github.com/proelements/proelements/releases/download/v3.15.1/pro-elements.zip', // The plugin source.
            'required'      => false, // If false, the plugin is only 'recommended' instead of required.
            'description'   => esc_html__( 'Free WordPress plugin that enables PRO features in the Elementor page builder. If you have Elementor Pro, no need to install this plugin.', 'docy' ),
        ),

        array(
            'name'          => esc_html__( 'Zoomy Core', 'zoomy' ), // The plugin name.
            'slug'          => 'zoomy-core', // The plugin slug (typically the folder name).
            'source'        => get_template_directory().'/inc/tgm/zoomy-core.zip', // The plugin source.
            'required'      => true, // If false, the plugin is only 'recommended' instead of required.
            'version'       => '1.0.5'
        ),

		array(
			'name'          => esc_html__( 'Redux Framework', 'zoomy' ),
			'slug'          => 'redux-framework',
			'required'      => true,
		),

		array(
			'name'          => esc_html__( 'LearnPress', 'zoomy' ),
			'slug'          => 'learnpress',
			'required'      => true,
		),

		array(
			'name'          => esc_html__( 'LearnPress - Course Review', 'zoomy' ),
			'slug'          => 'learnpress-course-review',
			'required'      => true,
		),

		array(
			'name'          => esc_html__( 'LearnPress - Course Wishlist', 'zoomy' ),
			'slug'          => 'learnpress-wishlist',
			'required'      => true,
		),

        array(
            'name'          => esc_html__( 'Contact Form 7', 'zoomy' ),
            'slug'          => 'contact-form-7',
            'required'      => false,
        ),

        array(
            'name'          => esc_html__( 'One Click Demo Import', 'zoomy' ),
            'slug'          => 'one-click-demo-import',
            'required'      => false,
        )
	);

	/*
	 * Array of configuration settings. Amend each line as needed.
	 *
	 * TGMPA will start providing localized text strings soon. If you already have translations of our standard
	 * strings available, please help us make TGMPA even better by giving us access to these translations or by
	 * sending in a pull-request with .po file(s) with the translations.
	 *
	 * Only uncomment the strings in the config array if you want to customize the strings.
	 */
	$config = array(
		'id'           => 'tgmpa',                 // Unique ID for hashing notices for multiple instances of TGMPA.
		'default_path' => '',                      // Default absolute path to bundled plugins.
		'menu'         => 'tgmpa-install-plugins', // Menu slug.
		'parent_slug'  => 'themes.php',            // Parent menu slug.
		'capability'   => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
		'has_notices'  => true,                    // Show admin notices or not.
		'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
		'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
		'is_automatic' => false,                   // Automatically activate plugins after installation or not.
		'message'      => '',                      // Message to output right before the plugins table.
	);

	tgmpa( $plugins, $config );
}