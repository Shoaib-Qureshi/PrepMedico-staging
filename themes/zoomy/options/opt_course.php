<?php

// COURSE Settings
Redux::set_section('zoomy_opt', array(
	'title'     => esc_html__( 'Course', 'zoomy' ),
	'id'        => 'course_page',
	'icon'      => 'dashicons dashicons-lightbulb',
	'fields'    => array(
		array(
			'title'     => esc_html__( 'Title Bar', 'zoomy' ),
			'id'        => 'course_title_visibility',
			'type'      => 'switch',
			'on'        => esc_html__( 'Show', 'zoomy' ),
			'off'       => esc_html__( 'Hide', 'zoomy' ),
			'default'   => '1',
		),

		array(
			'title'     => esc_html__( 'Course Archive', 'zoomy' ),
			'subtitle'     => esc_html__( 'If you do not want this field, leave the blank.', 'zoomy' ),
			'id'        => 'course_title',
			'type'      => 'text',
			'default'   => esc_html__( 'All Courses', 'zoomy' ),
			'required' => array (
				array ( 'course_title_visibility', '=', '1' ),
			)
		),

		array(
			'title'     => esc_html__( 'Single Course', 'zoomy' ),
			'subtitle'     => esc_html__( 'If you do not want this field, leave the blank.', 'zoomy' ),
			'id'        => 'course_single_title',
			'type'      => 'text',
			'default'   => esc_html__( 'Course Details', 'zoomy' ),
			'required' => array (
				array ( 'course_title_visibility', '=', '1' ),
			)
		),

		array(
			'id'       => 'course_banner',
			'type'     => 'background',
			'title'    => __('Banner Background', 'zoomy'),
			'subtitle' => __('Insert course banner background', 'zoomy'),
			'desc'     => __('Image priority first then color', 'zoomy'),
			'default'  => array(
				'background-color' => '#FBF2ED',
			),
			'required' => array (
				array ( 'course_title_visibility', '=', '1' ),
			)
		),

		array(
			'id'    => 'course_result_page',
			'type'  => 'select',
			'title' => __( 'Course Result Page', 'zoomy' ),
			'data'  => 'page'
		)

	)
));