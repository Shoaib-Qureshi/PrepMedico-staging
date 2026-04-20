<?php

Redux::set_section('zoomy_opt', array(
    'title'     => esc_html__( '404 Error Settings', 'zoomy' ),
    'id'        => '404_0pt',
    'icon'      => 'dashicons dashicons-info',
    'fields'    => array(
        array(
            'title'     => esc_html__( 'Title Text', 'zoomy' ),
            'id'        => 'error_heading',
            'type'      => 'text',
            'default'   => esc_html__( "404", 'zoomy' ),
        ),

        array(
            'title'     => esc_html__( 'Subtitle', 'zoomy' ),
            'id'        => 'error_subtitle',
            'type'      => 'textarea',
            'default'   => esc_html__( "The page you were looking for doesn't exist", "zoomy" ),
        )

    )
));
