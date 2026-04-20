<?php

// Header Section
Redux::set_section( 'zoomy_opt', array(
	'title'            => esc_html__( 'Header', 'zoomy' ),
	'id'               => 'header_sec',
	'customizer_width' => '400px',
	'icon'             => 'dashicons dashicons-arrow-up-alt2',
	'fields'           => array(


		array(
			'title'    => esc_html__( 'Logo', 'zoomy' ),
			'id'       => 'logo_section',
			'type'     => 'section',
			'indent'   => true
		),

		array(
			'title'    => esc_html__( 'Upload Logo', 'zoomy' ),
			'subtitle' => esc_html__( 'Upload your logo here.', 'zoomy' ),
			'id'       => 'main_logo',
			'type'     => 'media',
			'url'      => false,
			'compiler' => true,
			'default'  => array(
				'url' => ZOOMY_DIR_IMG . '/header_logo_one.svg'
			)
		),

        array(
            'title'    => esc_html__( 'Upload Hamburger Logo', 'zoomy' ),
            'subtitle' => esc_html__( 'Upload your hamburger logo here.', 'zoomy' ),
            'id'       => 'hamburger_logo',
            'type'     => 'media',
            'url'      => false,
            'compiler' => true,
            'default'  => array(
                'url' => ZOOMY_DIR_IMG . '/hamburger_logo.svg'
            )
        ),

		array(
			'title'    => esc_html__( 'Logo dimensions', 'zoomy' ),
			'subtitle' => esc_html__( 'Set a custom height width for your upload logo.', 'zoomy' ),
			'id'       => 'logo_dimensions',
			'type'     => 'dimensions',
			'units'    => array( 'em', 'px', '%' ),
			'output'   => '.navbar-brand>img'
		),

		array(
			'title'          => esc_html__( 'Padding', 'zoomy' ),
			'subtitle'       => esc_html__( 'Padding around the logo. Input the padding as clockwise (Top Right Bottom Left)', 'zoomy' ),
			'id'             => 'logo_padding',
			'type'           => 'spacing',
			'output'         => array( '.header_area .navbar-brand' ),
			'mode'           => 'padding',
			'units'          => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
			'units_extended' => 'true',
		),

	)
) );

/**
 * Action button
 */
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Action Button', 'zoomy' ),
	'id'         => 'menu_action_btn_opt',
	'subsection' => true,
	'icon'       => '',
	'fields'     => array(

		array(
			'title'   => esc_html__( 'Sign In', 'zoomy' ),
			'id'      => 'is_sing_in_btn',
			'type'    => 'switch',
			'on'      => esc_html__( 'Show', 'zoomy' ),
			'off'     => esc_html__( 'Hide', 'zoomy' ),
			'default' => true
		),

		array(
			'title'   => esc_html__( 'Button Visibility', 'zoomy' ),
			'id'      => 'is_menu_btn',
			'type'    => 'switch',
			'on'      => esc_html__( 'Show', 'zoomy' ),
			'off'     => esc_html__( 'Hide', 'zoomy' ),
			'default' => true
		),

		array(
			'title'    => esc_html__( 'Button label', 'zoomy' ),
			'subtitle' => esc_html__( 'Leave the button label field empty to hide the menu action button.', 'zoomy' ),
			'id'       => 'menu_btn_label',
			'type'     => 'text',
			'default'  => esc_html__( 'Get Started', 'zoomy' ),
			'required' => array( 'is_menu_btn', '=', '1' )
		),

		array(
			'title'    => esc_html__( 'Button URL', 'zoomy' ),
			'id'       => 'menu_btn_url',
			'type'     => 'text',
			'default'  => '#',
			'required' => array( 'is_menu_btn', '=', '1' )
		),

		array(
			'title'    => esc_html__( 'Button URL Target', 'zoomy' ),
			'id'       => 'menu_btn_target',
			'type'     => 'select',
			'options'  => array(
				'_blank' => esc_html__( 'Blank (Open in new tab)', 'zoomy' ),
				'_self'  => esc_html__( 'Self (Open in the same tab)', 'zoomy' ),
			),
			'default'  => '_self',
			'required' => array( 'is_menu_btn', '=', '1' )
		),

		array(
			'title'          => esc_html__( 'Button padding', 'zoomy' ),
			'subtitle'       => esc_html__( 'Padding around the menu action button.', 'zoomy' ),
			'id'             => 'menu_btn_padding',
			'type'           => 'spacing',
			'output'         => array( '.right-nav .theme_btn' ),
			'mode'           => 'padding',
			'units'          => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
			'units_extended' => 'true',
			'required'       => array( 'is_menu_btn', '=', '1' )
		),

		/**
		 * Button colors
		 * Style will apply on the Non sticky mode and sticky mode of the header
		 */
		array(
			'title'    => esc_html__( 'Button Colors', 'zoomy' ),
			'subtitle' => esc_html__( 'Button style attributes on normal (non sticky) mode.', 'zoomy' ),
			'id'       => 'button_colors',
			'type'     => 'section',
			'indent'   => true,
			'required' => array( 'is_menu_btn', '=', '1' ),
		),

		array(
			'title'  => esc_html__( 'Font color', 'zoomy' ),
			'id'     => 'menu_btn_font_color',
			'type'   => 'color',
			'output' => array( '.right-nav .theme_btn' ),
		),

		array(
			'title'  => esc_html__( 'Border Color', 'zoomy' ),
			'id'     => 'menu_btn_border_color',
			'type'   => 'color',
			'mode'   => 'border-color',
			'output' => array( '.right-nav .theme_btn' ),
		),

		array(
			'title'  => esc_html__( 'Background Color', 'zoomy' ),
			'id'     => 'menu_btn_bg_color',
			'type'   => 'color',
			'mode'   => 'background',
			'output' => array( '.right-nav .theme_btn' ),
		),

		// Button color on hover stats
		array(
			'title'    => esc_html__( 'Hover Font Color', 'zoomy' ),
			'subtitle' => esc_html__( 'Font color on hover stats.', 'zoomy' ),
			'id'       => 'menu_btn_hover_font_color',
			'type'     => 'color',
			'output'   => array( '.right-nav .theme_btn:hover' ),
		),
		array(
			'title'  => esc_html__( 'Hover Border Color', 'zoomy' ),
			'id'     => 'menu_btn_hover_border_color',
			'type'   => 'color',
			'mode'   => 'border-color',
			'output' => array( '.right-nav .theme_btn:hover' ),
		),
		array(
			'title'    => esc_html__( 'Hover background color', 'zoomy' ),
			'subtitle' => esc_html__( 'Background color on hover stats.', 'zoomy' ),
			'id'       => 'menu_btn_hover_bg_color',
			'type'     => 'color',
			'output'   => array(
				'background'   => '.right-nav .theme_btn:hover',
				'border-color' => '.right-nav .theme_btn:hover'
			),
		),

		array(
			'id'     => 'button_colors-end',
			'type'   => 'section',
			'indent' => false,
		),

		array(
			'id'     => 'button_colors-sticky-end',
			'type'   => 'section',
			'indent' => false,
		)
	)
) );

/**
 * Title-bar banner
 */
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Title Bar', 'zoomy' ),
	'id'         => 'title_bar_opt',
	'subsection' => true,
	'icon'       => '',
	'fields'     => array(
		array(
			'title'          => esc_html__( 'Title-bar padding', 'zoomy' ),
			'subtitle'       => esc_html__( 'Padding around the Title-bar.', 'zoomy' ),
			'id'             => 'title_bar_padding',
			'type'           => 'spacing',
			'output'         => array( '.page-title-area' ),
			'mode'           => 'padding',
			'units'          => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
			'units_extended' => 'true',
		)
	)
) );

/**
 * Sticky Header
 */
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Sticky Header', 'zoomy' ),
	'id'         => 'sticky_header_mode',
	'subsection' => true,
	'icon'       => '',
	'fields'     => array(
		array(
			'title'   => esc_html__( 'Sticky Header', 'zoomy' ),
			'id'      => 'is_sticky_header',
			'type'    => 'switch',
			'on'      => esc_html__( 'Enable', 'zoomy' ),
			'off'     => esc_html__( 'Disable', 'zoomy' ),
			'default' => true
		),
	)
) );