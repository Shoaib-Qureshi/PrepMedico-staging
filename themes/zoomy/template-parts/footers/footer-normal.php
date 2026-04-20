<?php
$opt                     = get_option( 'zoomy_opt' );
$copyright_text          = ! empty( $opt['copyright_txt'] ) ? $opt['copyright_txt'] : __( '© 2022 Spider-Themes. All rights reserved', 'zoomy' );
$right_content           = ! empty( $opt['right_content'] ) ? $opt['right_content'] : '';
$footer_visibility       = function_exists( 'get_field' ) ? get_field( 'footer_visibility' ) : '1';
$footer_background_color = function_exists( 'get_field' ) ? get_field( 'footer_background_color' ) : '';
$has_bg                  = ! empty( $footer_background_color ) ? 'has_bg_color ' : '';
$border_visibility       = function_exists( 'get_field' ) ? get_field( 'footer_border_visibility' ) : 'hr-border pt-110';
$border_visibility       = empty ( $border_visibility == '0' ) ? 'hr-border pt-110' : '';
$padding_top             = is_page() ? 'pt-110' : '';
$footer_visibility       = isset( $footer_visibility ) ? $footer_visibility : '1';
$is_preset_footer        = isset( $opt['is_footer_columns_preset'] ) ? $opt['is_footer_columns_preset'] : '';
$is_preset_footer        = ( $is_preset_footer == '1' ) ? 'preset_footer' : '';
$footer_spacing          = is_active_sidebar( 'footer_widgets' ) ? 'pt-100 footer-border-top' : '';
?>

<footer class="footer-area <?php echo esc_attr( $footer_spacing ); ?>">
	<?php if ( is_active_sidebar( 'footer_widgets' ) ) : ?>
        <div class="container">
            <div class="row mb-15 <?php echo esc_attr( $is_preset_footer ); ?>">
				<?php dynamic_sidebar( 'footer_widgets' ); ?>
            </div>
        </div>
	<?php endif; ?>
    <div class="copy-right-area border-bot pt-30 pb-30">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-12">
                    <div class="copyright text-center">
                        <h5> <?php echo wp_kses_post( $copyright_text ); ?> </h5>
                    </div>
                </div>
            </div>
        </div>
    </div>
</footer>