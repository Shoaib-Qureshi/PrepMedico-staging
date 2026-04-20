<?php
// Theme settings options
$opt = get_option( 'zoomy_opt' );

/**
 * Show post excerpt by default
 *
 * @param $user_login
 * @param $user
 */
function zoomy_show_post_excerpt( $user_login, $user ) {
	$unchecked = get_user_meta( $user->ID, 'metaboxhidden_post', true );
	$key       = is_array( $unchecked ) ? array_search( 'postexcerpt', $unchecked ) : false;
	if ( false !== $key ) {
		array_splice( $unchecked, $key, 1 );
		update_user_meta( $user->ID, 'metaboxhidden_post', $unchecked );
	}
}
add_action( 'wp_login', 'zoomy_show_post_excerpt', 10, 2 );

// filter to replace class on reply link
add_filter( 'comment_reply_link', function ( $class ) {
	$class = str_replace( "class='comment-reply-link", "class='reply mt-10", $class );

	return $class;
} );

/**
 * Add a pingback url auto-discovery header for singularly identifiable articles.
 */
function zoomy_pingback_header() {
	if ( is_singular() && pings_open() ) {
		echo '<link rel="pingback" href="', esc_url( get_bloginfo( 'pingback_url' ) ), '">';
	}
}

add_action( 'wp_head', 'zoomy_pingback_header' );

// Move the comment field to bottom
add_filter( 'comment_form_fields', function ( $fields ) {
	$comment_field = $fields['comment'];
	unset( $fields['comment'] );
	$fields['comment'] = $comment_field;

	return $fields;
} );

// Remove WordPress admin bar default CSS
add_action( 'get_header', function () {
	remove_action( 'wp_head', '_admin_bar_bump_cb' );
} );


// Elementor post type support
function zoomy_add_cpt_support() {

	//if exists, assign to $cpt_support var
	$cpt_support = get_option( 'elementor_cpt_support' );

	//check if option DOESN'T exist in db
	if ( ! $cpt_support ) {
		$cpt_support = [ 'page', 'post', 'lp_course' ]; //create array of our default supported post types
		update_option( 'elementor_cpt_support', $cpt_support ); //write it to the database
	} //if it DOES exist, but header is NOT defined
	elseif ( ! in_array( 'lp_course', $cpt_support ) ) {
		$cpt_support[] = 'lp_course'; //append to array
		update_option( 'elementor_cpt_support', $cpt_support ); //update database
	}

	//otherwise do nothing, portfolio already exists in elementor_cpt_support option
}

add_action( 'after_switch_theme', 'zoomy_add_cpt_support' );

// Color Picker Issue solution
if ( is_admin() ) {
	add_action( 'wp_default_scripts', 'zoomy_default_custom_scripts' );
	function zoomy_default_custom_scripts( $scripts ) {
		$scripts->add( 'wp-color-picker', "/wp-admin/js/color-picker.js", array( 'iris' ), false, 1 );
		did_action( 'init' ) && $scripts->localize(
			'wp-color-picker',
			'wpColorPickerL10n',
			array(
				'clear'            => esc_html__( 'Clear', 'zoomy' ),
				'clearAriaLabel'   => esc_html__( 'Clear color', 'zoomy' ),
				'defaultString'    => esc_html__( 'Default', 'zoomy' ),
				'defaultAriaLabel' => esc_html__( 'Select default color', 'zoomy' ),
				'pick'             => esc_html__( 'Select Color', 'zoomy' ),
				'defaultLabel'     => esc_html__( 'Color value', 'zoomy' ),
			)
		);
	}
}

// Wrap up the Categories count in span tag /
add_filter( 'wp_list_categories', function ( $links ) {
	$links = str_replace( '</a> (', '<span>(', $links );
	$links = str_replace( ')', ')</span> </a>', $links );

	return $links;
} );

// Wrap up the archive count in span tag /
add_filter( 'get_archives_link', function ( $links ) {
	$links = str_replace( '</a>&nbsp;(', '<span>(', $links );
	$links = str_replace( ')', ')</span> </a>', $links );

	return $links;
} );

// Override Learn-press template /
add_filter( 'learn-press/override-templates', function(){ return true; } );