<?php
// Theme settings options
$opt                  = get_option( 'zoomy_opt' );
$is_menu_btn          = function_exists( 'get_field' ) ? get_field( 'is_menu_btn' ) : '';
$is_menu_btn_opt      = ! empty( $opt['is_menu_btn'] ) ? $opt['is_menu_btn'] : '';
$is_menu_btn          = isset( $is_menu_btn ) ? $is_menu_btn : $is_menu_btn_opt;
$header_border_bottom = function_exists( 'get_field' ) ? get_field( 'header_border_bottom' ) : 'theme-menu-one';
$header_divider_wrap  = ! empty( $header_border_bottom == '1' ) ? 'theme-menu-one' : 'divider-line-hidden';
$header_divider       = ! is_page() ? 'theme-menu-one' : $header_divider_wrap;
$active_menu          = ! empty( $is_menu_btn == '1' ) ? 'justify-content-center' : 'justify-content-end sm-none-content';
$is_sing_in_btn       = ! empty( $opt['is_sing_in_btn'] ) ? $opt['is_sing_in_btn'] : '';
$menu_column          = ! empty( $is_menu_btn == '1' || $is_sing_in_btn == '1' ) ? 'col-xl-7 col-lg-8' : 'col-xl-10 col-lg-10';
$is_sticky_header     = ! empty( $opt['is_sticky_header'] ) ? $opt['is_sticky_header'] : '';
$is_sticky_class      = $is_sticky_header == '1' ? ' main-header-area' : '';

$title_bar_wrap       = function_exists( 'get_field' ) ? get_field( 'title_bar' ) : '1';
$title_bar            = isset( $title_bar_wrap ) ? $title_bar_wrap : '1';
$header_type_wrap     = function_exists( 'get_field' ) ? get_field( 'header_type' ) : 'Default';
$header_type          = isset( $header_type_wrap ) ? $header_type_wrap : '1';
$title_bar_class      = $title_bar == '1' ? 'header-title-bar-wrap ' : '';
$header_types         = $header_type == 'Default' ? ' main-head-three' : '';
?>
<header>
    <div id="<?php echo esc_attr( $header_divider ); ?>" class="<?php echo esc_attr( $title_bar_class . $is_sticky_class ); ?>">
        <div class="container z-header-menu-wrap">
            <div class="row align-items-center">
                <div class="col-xl-2 col-lg-2 col-5">
                    <div class="logo">
						<?php Zoomy_helper()->logo(); ?>
                    </div>
                </div>
                <div class="<?php echo esc_attr( $menu_column ); ?> d-none d-lg-block">
                    <nav class="main-menu navbar navbar-expand-lg <?php echo esc_attr( $active_menu ); ?>">
                        <div class="nav-container">
                            <div class="collapse navbar-collapse" id="navbarSupportedContent">
								<?php
								if ( has_nav_menu( 'main_menu' ) ) {
									wp_nav_menu( array(
										'menu'           => '',
										'theme_location' => 'main_menu',
										'container'      => null,
										'menu_class'     => "navbar-nav",
										'walker'         => new Zoomy_Nav_Walker(),
										'depth'          => 3
									) );
								}
								?>
                            </div>
                        </div>
                    </nav>
                </div>
				<?php get_template_part( 'template-parts/header-elements/action-button' ); ?>
            </div>
        </div>
    </div> <!-- /.theme-main-menu -->
</header>