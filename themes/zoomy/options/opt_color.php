<?php

// Color option
Redux::set_section('zoomy_opt', array(
    'title'     => esc_html__( 'Color Scheme', 'zoomy' ),
    'id'        => 'color',
    'icon'      => 'dashicons dashicons-admin-appearance',
    'fields'    => array(
        array(
            'id'          => 'accent_solid_color_opt',
            'type'        => 'color',
            'title'       => esc_html__( 'Accent Color', 'zoomy' ),
            'output_variables' => true,
	        'default'       => '#ff723a'
        ),
        array(
            'id'          => 'secondary_color_opt',
            'type'        => 'color',
            'title'       => esc_html__( 'Secondary Color', 'zoomy' ),
            'subtitle'       => esc_html__( 'Normally used in Titles, Gradient Colors', 'zoomy' ),
            'output_variables' => true,
	        'default'       => '#050020'
        ),
        array(
            'id'          => 'paragraph_color_opt',
            'type'        => 'color',
            'title'       => esc_html__( 'Paragraph Color', 'zoomy' ),
            'subtitle'    => esc_html__( 'Normally used in meta content, paragraph, doc lists, subtitles, icon', 'zoomy' ),
            'output_variables' => true,
	        'default'       => 'rgba(0, 0, 0, 0.8)'
        ),
    )
));