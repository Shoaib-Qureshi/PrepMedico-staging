<?php
/**
 * Template for displaying content of single course.
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */

defined( 'ABSPATH' ) || exit();
if ( post_password_required() ) {
	echo get_the_password_form();

	return;
}
get_header();
?>

    <div id="main-content" class="main-container course-single" role="main">
        <div class="container">
			<?php
			while ( have_posts() ) {
				the_post();
				learn_press_get_template_part( 'content-single', 'course' );
			}
			?>
        </div> <!-- .container -->
    </div> <!--#main-content -->

<?php
get_footer();