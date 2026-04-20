<?php
/**
 * Template for displaying content of archive courses page.
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */
get_header();
$opt               = get_option( 'zoomy_opt' );
$title_bar         = ! empty ( $opt['course_title_visibility'] ) ? $opt['course_title_visibility'] : '';
$course_page_title = isset( $opt['course_title'] ) ? $opt['course_title'] : '';

if ( $title_bar == '1' ) { ?>
    <!--page-title-area start-->
    <section class="mt-98 page-title-area d-flex align-items-end course-title-area">
        <div class="container">
            <div class="row align-items-end">
                <div class="col-lg-12">
                    <div class="page-title-wrapper mb-50">
                        <h1 class="page-title mb-25">
							<?php echo esc_html( $course_page_title ); ?>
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
<?php } ?>

    <div <?php post_class( 'page_wrapper' ); ?>>
        <div class="container">
			<?php get_template_part( 'learnpress/content-archive-course' ); ?>
        </div>
    </div>

<?php get_footer();