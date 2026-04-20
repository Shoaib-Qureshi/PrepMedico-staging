<?php

Redux::set_section('zoomy_opt', array(
	'title'     => esc_html__( 'General', 'zoomy' ),
	'id'        => 'general_settings',
	'icon'      => 'dashicons dashicons-admin-generic',
	'fields'    => array(

		array(
			'id'        => 'is_preloader',
			'type'      => 'switch',
			'title'     => esc_html__( 'Pre-loader', 'zoomy' ),
			'on'        => esc_html__( 'Enable', 'zoomy' ),
			'off'       => esc_html__( 'Disable', 'zoomy' ),
			'default'   => false,
		),

		array(
			'title'     => esc_html__( 'Back to Top', 'zoomy' ),
			'id'        => 'is_back_to_top',
			'type'      => 'section',
			'indent'    => true
		),

		array(
			'title'     => esc_html__( 'Back to Top Button', 'zoomy' ),
			'subtitle'  => esc_html__( 'Show/hide back to top button globally settings', 'zoomy' ),
			'id'        => 'is_back_to_top_btn_switcher',
			'type'      => 'switch',
			'on'        => esc_html__( 'Show', 'zoomy' ),
			'off'       => esc_html__( 'Hide', 'zoomy' ),
			'default'   => '1',
		),

		/**
		 * Button Normal Colors
		 */
		array(
			'id' => 'normal_color_start',
			'type' => 'section',
			'title' => esc_html__( 'Normal Color', 'zoomy' ),
			'indent' => true,
			'required' => array( 'is_back_to_top_btn_switcher', '=', 1 )
		),
		array(
			'title'     => esc_html__( 'Icon Color', 'zoomy' ),
			'id'        => 'back_to_top_btn_icon_color',
			'type'      => 'color',
			'output'    => array(
				'color' => '#scrollUp i'
			),
		),
		array(
			'title'     => esc_html__( 'Background Color', 'zoomy' ),
			'id'        => 'back_to_top_btn_bg_color',
			'type'      => 'color_rgba',
			'output'    => array(
				'background-color' => '#scrollUp'
			),
		),
		array(
			'id' => 'normal_color_end',
			'type' => 'section',
			'indent' => true
		),

		/**
		 * Button Hover Colors
		 */
		array(
			'id' => 'hover_color_start',
			'type' => 'section',
			'title'     => esc_html__( 'Hover Color', 'zoomy' ),
			'indent' => true,
			'required' => array( 'is_back_to_top_btn_switcher', '=', 1 )
		),
		array(
			'title'     => esc_html__( 'Icon Color', 'zoomy' ),
			'id'        => 'back_to_top_btn_icon_hover_color',
			'type'      => 'color',
			'output'    => array(
				'color' => '#scrollUp:hover i'
			),
		),
		array(
			'title'     => esc_html__( 'Background Color', 'zoomy' ),
			'id'        => 'back_to_top_btn_bg_hover_color',
			'type'      => 'color_rgba',
			'output'    => array(
				'background-color' => '#scrollUp:hover'
			),
		),
		array(
			'id' => 'hover_color_end',
			'type' => 'section',
			'indent' => true
		),

	)
));
