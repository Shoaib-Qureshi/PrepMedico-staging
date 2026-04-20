<?php
/**
 * Register Google fonts.
 *
 * @return string Google fonts URL for the theme.
 */
function zoomy_fonts_url() {
	$fonts_url = '';
	$fonts     = array();
	$subsets   = '';

	if ( 'off' !== 'on' ) {
		$fonts[] = "Manrope:300,400,500,600,700,800";
	}

	$is_ssl = is_ssl() ? 'https' : 'http';

	if ( $fonts ) {
		$fonts_url = add_query_arg( array(
			'family' => urlencode( implode( '|', $fonts ) ),
			'subset' => urlencode( $subsets ),
		), "$is_ssl://fonts.googleapis.com/css" );
	}

	return $fonts_url;
}

/**
 * Enqueue site scripts and styles
 */
function zoomy_scripts() {
	$opt                            = get_option( 'zoomy_opt' );
	$is_back_to_top_btn_switcher    = isset( $opt['is_back_to_top_btn_switcher'] ) ? $opt['is_back_to_top_btn_switcher'] : '1';

	 /**
	 * Register and enqueue theme script files
	 *
	 * CSS
	 *
	 **/

	wp_enqueue_style( 'zoomy-google-fonts', zoomy_fonts_url(), array(), null );
	wp_enqueue_style( 'bootstrap', ZOOMY_DIR_CSS . '/bootstrap.min.css' );
	wp_register_style( 'magnific-popup', ZOOMY_DIR_CSS . '/magnific-popup.css' );
	wp_enqueue_style( 'zoomy-all', ZOOMY_DIR_CSS . '/all.min.css' );
	wp_enqueue_style( 'flaticon', ZOOMY_DIR_CSS . '/flaticon.css' );
	wp_enqueue_style( 'zoomy-font', ZOOMY_DIR_CSS . '/font.css' );
	//DROPDOWN MENU
	wp_enqueue_style( 'metisMenu', ZOOMY_DIR_CSS . '/metisMenu.css' );
	wp_register_style( 'nice-select', ZOOMY_DIR_CSS . '/nice-select.css' );
	wp_enqueue_style( 'zoomy-spacing', ZOOMY_DIR_CSS . '/spacing.css' );
	wp_enqueue_style( 'zoomy-main', ZOOMY_DIR_CSS . '/main.css' );
	wp_enqueue_style( 'zoomy-responsive', ZOOMY_DIR_CSS . '/responsive.css' );
	wp_enqueue_style( 'zoomy-wpd', ZOOMY_DIR_CSS . '/wpd-style.css' );
	wp_enqueue_style( 'zoomy-custom', ZOOMY_DIR_CSS . '/wp-custom.css' );
	wp_enqueue_style( 'zoomy-root', get_stylesheet_uri() );

	$css_output = array(
		'banner_bg'       => array(
			'background-color' => 'section.page-title-area'
		),
		'footer_pt__px'              => array(
			'padding-top' => '.footer-area'
		),
		'footer_pr__px'              => array(
			'padding-right' => '.footer-area'
		),
		'footer_pb__px'              => array(
			'padding-bottom' => '.footer-area'
		),
		'footer_pl__px'              => array(
			'padding-left' => '.footer-area'
		),

		// Footer background color
		'footer_background_color'    => array(
			'background-color' => '.footer-area'
		),

		/**
		 * Action Button Color
		 */
		'btn_border_radius'          => array(
			'border-radius' => '.right-nav .theme_btn'
		),
		'btn_font_size'          => array(
			'font-size' => '.right-nav .theme_btn'
		),
		'btn_text_color'             => array(
			'color' => '.right-nav .theme_btn'
		),
		'btn_border_color'           => array(
			'border-color' => '.right-nav .theme_btn'
		),
		'btn_background_color'       => array(
			'background' => '.right-nav .theme_btn'
		),
		'hover_btn_background_color' => array(
			'background-color' => '.right-nav .theme_btn:hover'
		),
		'hover_btn_text_color'       => array(
			'color' => '.right-nav .theme_btn:hover'
		),
		'hover_btn_border_color'     => array(
			'border-color' => '.right-nav .theme_btn:hover'
		),
		
		/**
		 * Action Button Dimenstions
		 */

		'btn_padding_left__px'                  => array(
			'padding-left'  => '.right-nav .theme_btn'
		),
		'btn_padding_right__px'                  => array(
			'padding-right'  => '.right-nav .theme_btn'
		),
		'btn_padding_top__px'                  => array(
			'padding-top'  => '.right-nav .theme_btn'
		),
		'btn_padding_bottom__px'                  => array(
			'padding-bottom'  => '.right-nav .theme_btn'
		),

		/**
		 * Page Settings
		 */
		'page_padding_top__px'       => array(
			'padding-top' => '.page_wrapper'
		),
		'page_padding_right__px'     => array(
			'padding-right' => '.page_wrapper'
		),
		'page_padding_bottom__px'    => array(
			'padding-bottom' => '.page_wrapper'
		),
		'page_padding_left__px'      => array(
			'padding-left' => '.page_wrapper'
		)
	);

	Zoomy_helper()->meta_css_render( 'zoomy-wpd', $css_output );

	/**
	 * Register and enqueue theme script files
	 */
	/**
	 * JavaScripts
	 */

	wp_register_script( 'zoomy-preloader', ZOOMY_DIR_JS.'/pre-loader.js', array( 'jquery' ), '1.0', true );
	wp_register_script( 'share-scripts', ZOOMY_DIR_JS.'/share-scripts.js', array( 'jquery' ), '1.0', true );
	wp_register_script( 'ajax-chimp', ZOOMY_DIR_JS.'/ajax-chimp.js', array( 'jquery' ), '1.0', true );
	wp_enqueue_script( 'modernizers', ZOOMY_DIR_JS . '/modernizr-3.5.0.min.js', array( 'jquery' ), true, true );
	wp_enqueue_script( 'popper', ZOOMY_DIR_JS . '/popper.min.js', array( 'jquery' ), true, true );
	wp_enqueue_script( 'bootstrap', ZOOMY_DIR_JS . '/bootstrap.min.js', array( 'jquery' ), true, true );
	wp_enqueue_script( 'waypoints', ZOOMY_DIR_JS . '/waypoints.min.js', array( 'jquery' ), true, true );
	wp_enqueue_script( 'wow', ZOOMY_DIR_JS . '/wow.min.js', array( 'jquery' ), true, true );
	wp_register_script( 'nice-select', ZOOMY_DIR_JS . '/jquery.nice-select.js', array( 'jquery' ), true, true );
	wp_register_script( 'easypiechart', ZOOMY_DIR_JS . '/jquery.easypiechart.js', array( 'jquery' ), true, true );
	wp_register_script( 'counterup', ZOOMY_DIR_JS . '/jquery.counterup.min.js', array( 'jquery' ), true, true );

	if ( $is_back_to_top_btn_switcher == '1' ) {
		wp_enqueue_script( 'scrollUp', ZOOMY_DIR_JS . '/jquery.scrollUp.min.js', array( 'jquery' ), true, true );
	}

	wp_enqueue_script( 'metisMenu', ZOOMY_DIR_JS . '/metisMenu.min.js', array( 'jquery' ), true, true );
	wp_register_script( 'magnific-popup', ZOOMY_DIR_JS . '/jquery.magnific-popup.min.js', array( 'jquery' ), true, true );
	wp_enqueue_script( 'zoomy-plugins', ZOOMY_DIR_JS . '/plugins.js', array( 'jquery' ), '1.0.0', true );
	wp_enqueue_script( 'zoomy-main', ZOOMY_DIR_JS . '/main.js', array( 'jquery' ), '1.0.0', true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}

add_action( 'wp_enqueue_scripts', 'zoomy_scripts' );

function wpdocs_mytheme_block_styles() {
	wp_enqueue_style( 'zoomy-google-fonts', zoomy_fonts_url(), array(), null );
	wp_enqueue_style( 'zoomy-font', ZOOMY_DIR_CSS . '/font.css' );
}
add_action( 'enqueue_block_assets', 'wpdocs_mytheme_block_styles' );