<?php
$opt             = get_option( 'zoomy_opt' );
$action_btn_link = function_exists( 'get_field' ) ? get_field( 'action_btn_link' ) : '';
$is_menu_btn     = function_exists( 'get_field' ) ? get_field( 'is_menu_btn' ) : '';
$is_menu_btn_opt = ! empty( $opt['is_menu_btn'] ) ? $opt['is_menu_btn'] : '';
$is_menu_btn     = $is_menu_btn ?? '1';
$is_sing_in_btn  = ! empty( $opt['is_sing_in_btn'] ) ? $opt['is_sing_in_btn'] : '';

if ( is_single() ) {
	$is_menu_btn = $is_menu_btn_opt;
}

// Button Title
$btn_title       = '';

if ( ! empty( $action_btn_link['title'] ) ) {
	$btn_title   = $action_btn_link['title'];
} else {
	$btn_title   = ! empty( $opt['menu_btn_label'] ) ? $opt['menu_btn_label'] : '';
}

// Button URL
$btn_url         = '#';
if ( ! empty( $action_btn_link['url'] ) ) {
	$btn_url     = $action_btn_link['url'];
} else {
	$btn_url     = ! empty( $opt['menu_btn_url'] ) ? $opt['menu_btn_url'] : '';
}

// Button Target
$btn_target = '';
if ( ! empty( $action_btn_link['target'] ) ) {
	$btn_target  = "target='{$action_btn_link['target']}'";
} else {
	$btn_target  = ! empty( $opt['menu_btn_target'] ) ? "target='{$opt['menu_btn_target']}'" : '';
}

$page_header_layout      = function_exists( 'get_field' ) ? get_field( 'header_type' ) : '';
$page_header_layout_opt  = ! empty( $opt['header_layout'] ) ? $opt['header_layout'] : '';
$page_header_layout_opts = $page_header_layout ?? $page_header_layout_opt;

?>
<div class="col-xl-3 col-lg-2 col-7">
    <div class="right-nav d-flex align-items-center justify-content-end">

		<?php
		if ( $is_menu_btn == '1' || $is_sing_in_btn ==  '1' ) : ?>
            <div class="right-btn mr-md-15 mr-xs-15">
                <ul class="d-flex align-items-center">

					<?php
					if ( $is_menu_btn == '1' && ! empty( $btn_title ) ) :
					    ?>
                        <li>
                            <a href="<?php echo esc_url( $btn_url ); ?>" <?php echo wp_kses_post( $btn_target ); ?> class="theme_btn free_btn">
                                <?php echo esc_html( $btn_title ); ?>
                            </a>
                        </li>
                        <?php
					endif;

					if ( $is_sing_in_btn == '1' ) :
                        ?>
                        <li>
                            <?php if ( is_user_logged_in() ) { ?>
                                <a href="<?php echo esc_attr( get_edit_profile_url() ); ?>" class="sign-in ml-20 signed">
                                    <?php
                                    if ( ( wp_get_current_user() instanceof WP_User ) ) {
                                        echo get_avatar( wp_get_current_user()->ID, 'full' );
                                    }
                                    ?>
                                </a>
                            <?php } else { ?>
                                <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" class="sign-in ml-20" title="<?php esc_attr_e( 'Login', 'zoomy' ); ?>">
                                    <img src="<?php echo ZOOMY_DIR_IMG ?>/user.svg" alt="<?php esc_attr_e( 'Avatar Icon', 'zoomy' ); ?>">
                                </a>
                            <?php } ?>
                        </li>
					    <?php
                    endif;
                    ?>

                </ul>
            </div>
		<?php
		endif;
		?>
        <div class="hamburger-menu d-md-inline-block d-lg-none text-right">
            <a href="javascript:void(0);">
                <i class="far fa-bars"></i>
            </a>
        </div>
    </div>
</div>