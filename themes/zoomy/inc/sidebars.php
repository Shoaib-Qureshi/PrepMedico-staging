<?php
// Register Widget areas
add_action( 'widgets_init', function () {
	// Theme Settings
	$opt = get_option( 'zoomy_opt' );
	$is_preset_footer        = isset( $opt['is_footer_columns_preset'] ) ? $opt['is_footer_columns_preset'] : '';
	$footer_column = ! empty( $opt['footer_column'] ) ? $opt['footer_column'] : '3';
	$is_preset_footer        = ( $is_preset_footer == '1' ) ? '3' : $footer_column;

	// Right Sidebar
	register_sidebar( array(
		'name'          => esc_html__( 'Primary Sidebar', 'zoomy' ),
		'description'   => esc_html__( 'Place widgets in sidebar widgets area.', 'zoomy' ),
		'id'            => 'sidebar_widgets',
		'before_widget' => '<div id="%1$s" class="widget mb-50 %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="sub-title pb-20 mb-25 pt-25">',
		'after_title'   => '</h4>'
	) );

	// Footer Sidebar
	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widgets', 'zoomy' ),
		'description'   => esc_html__( 'Add widgets here for Footer widgets area', 'zoomy' ),
		'id'            => 'footer_widgets',
		'before_widget' => '<div id="%1$s" class="col-xl-' . $is_preset_footer . ' col-lg-4 col-md-6  wow fadeInUp2 animated">
                            <div class="footer__widget mb-30 %2$s">',
		'after_widget'  => '</div></div>',
		'before_title'  => '<h6 class="widget-title mb-35">',
		'after_title'   => '</h6>'
	) );
} );
