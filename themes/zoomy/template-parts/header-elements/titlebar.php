<?php
// Theme settings options
$opt                    = get_option( 'zoomy_opt' );
$title_bar_wrap         = function_exists( 'get_field' ) ? get_field( 'title_bar' ) : '1';
$title_bar              = isset( $title_bar_wrap ) ? $title_bar_wrap : '1';
$course_title_bar       = '';
$is_sticky_header     = ! empty( $opt['is_sticky_header'] ) ? $opt['is_sticky_header'] : '';
$is_sticky_class      = $is_sticky_header == '1' ? 'mt-98' : '';
if ( ! is_page() && ! is_singular( 'lp_course' ) || is_home() ) {
	$title_bar          = '';
}
if ( is_singular( 'lp_course' ) ) {
	$title_bar          = ! empty ( $opt['course_title_visibility'] ) ? $opt['course_title_visibility'] : '';
	$course_title_bar   = 'course-title-area';
}

if ( $title_bar == '1' ) : ?>
    <!--page-title-area start-->
    <section class="<?php echo esc_attr($is_sticky_class); ?> page-title-area d-flex align-items-end <?php echo esc_attr( $course_title_bar ); ?>">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-12">
                    <div class="page-title-wrapper mb-50">
                        <h1 class="page-title mb-15">
							<?php Zoomy_helper()->banner_title(); ?>
                        </h1>
                        <div class="breadcrumb-list">
							<?php zoomy_breadcrumbs(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--page-title-area end-->
<?php endif;