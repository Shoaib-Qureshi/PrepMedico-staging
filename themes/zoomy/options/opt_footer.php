<?php

// Footer settings
Redux::set_section( 'zoomy_opt', array(
	'title'  => esc_html__( 'Footer', 'zoomy' ),
	'id'     => 'zoomy_footer',
	'icon'   => 'dashicons dashicons-arrow-down-alt2',
	'fields' => array(

		array(
			'id'            => 'is_footer_columns_preset',
			'type'          => 'switch',
			'title'         => esc_html__( 'Preset Columns', 'zoomy' ),
			'subtitle'      => esc_html__( 'If you enable this switcher, the Footer Widget columns will set as padding-left (0 + 40px + 90px + 150px) on the demo of Zoomy.', 'zoomy' ),
			'on'            => esc_html__( 'Yes', 'zoomy' ),
			'off'           => esc_html__( 'No', 'zoomy' ),
			'default'       => true
		),

		array(
			'title'     => esc_html__('Footer Column', 'zoomy'),
			'id'        => 'footer_column',
			'type'      => 'select',
			'default'   => '3',
			'options'   => array(
				'6' => esc_html__('Two Column', 'zoomy'),
				'4' => esc_html__('Three Column', 'zoomy'),
				'3' => esc_html__('Four Column', 'zoomy'),
			),
			'required' => array(
				array(
					'is_footer_columns_preset', '=', ''
				),
			)
		),

		array(
			'title'          => esc_html__( 'Padding', 'zoomy' ),
			'subtitle'       => esc_html__( 'Padding around the footer columns (Top Right Bottom Left)', 'zoomy' ),
			'id'             => 'footer_column_padding',
			'type'           => 'spacing',
			'output'         => array( '.footer_area .f_widget' ),
			'mode'           => 'padding',
			'units'          => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
			'units_extended' => 'true',
			'required'       => array( 'footer_style', '=', 'normal' )
		)
	)
) );

// Footer settings
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Font colors', 'zoomy' ),
	'id'         => 'zoomy_footer_font_colors',
	'icon'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'title'  => esc_html__( 'Widget Title Color', 'zoomy' ),
			'id'     => 'widget_title_color',
			'type'   => 'color',
			'output' => array( '.widget_block.footer__widget .wp-block-group__inner-container > h2' )
		),
		array(
			'title'  => esc_html__( 'Normal Font color', 'zoomy' ),
			'id'     => 'footer_top_normal_font_color',
			'type'   => 'color_rgba',
			'output' => array( '.footer__widget a, .footer__widget ul li a, .footer__widget p' )
		),
		array(
			'title'  => esc_html__( 'Hover Font color', 'zoomy' ),
			'id'     => 'footer_top_hover_font_color',
			'type'   => 'color_rgba',
			'output' => array( '.footer__widget a:hover, .footer__widget ul li a:hover' )
		)
	)
) );

// Footer background
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Background', 'zoomy' ),
	'id'         => 'zoomy_footer_background',
	'icon'       => '',
	'subsection' => true,
	'fields'     => array(

		array(
			'title'  => esc_html__( 'Background Color', 'zoomy' ),
			'id'     => 'footer_top_bg_color',
			'type'   => 'color',
			'output' => array( '.footer-area' ),
			'mode'   => 'background'
		),

		array(
			'title'    => esc_html__( 'Bottom Background Color', 'zoomy' ),
			'subtitle' => esc_html__( 'Footer bottom background color', 'zoomy' ),
			'id'       => 'footer_btm_bg_color',
			'type'     => 'color',
			'output'   => array( '.copy-right-area' ),
			'mode'     => 'background'
		),
	)
) );

// Footer settings
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Footer Bottom', 'zoomy' ),
	'id'         => 'zoomy_footer_btm',
	'icon'       => '',
	'subsection' => true,
	'fields'     => array(
		array(
			'title'   => esc_html__( 'Copyright Text', 'zoomy' ),
			'id'      => 'copyright_txt',
			'type'    => 'editor',
			'default' => esc_html__( '© 2021 All Rights Reserved by Spider-Themes', 'zoomy' ),
			'args'    => array(
				'wpautop'       => true,
				'media_buttons' => false,
				'textarea_rows' => 10,
				'teeny'         => false,
				'quicktags'     => false,
			)
		)
	)
) );