<?php
/**
 * Template for displaying main user profile page.
 *
 * @author   ThimPress
 * @package  Learnpress/Templates
 * @version  4.0.0
 */

defined( 'ABSPATH' ) || exit();

if ( ! isset( $profile ) ) {
	return;
}
?>

<div id="learn-press-profile" <?php $profile->main_class(); ?>>
	<?php
    if ( $profile->is_public() ) :
		get_template_part( 'learnpress/pages/archive-profile' );
	else : ?>
        <div class="lp-content-area pt-100 pb-100">
			<?php esc_html_e( 'This user does not public their profile.', 'zoomy' ); ?>
        </div>
	    <?php
    endif;
    ?>
</div>