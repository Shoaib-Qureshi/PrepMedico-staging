<?php
/**
 * Template part for displaying a message that posts cannot be found
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package zoomy
 */
?>

<section class="no-results not-found blog-sidebar">
    <div class="page-content">
		<?php
		if ( is_home() && current_user_can( 'publish_posts' ) ) {
			printf( wpautop( __( 'Ready to publish your first post? <a href="%1$s">Get started here</a>.', 'zoomy' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( admin_url( 'post-new.php' ) ) );
		} elseif ( is_search() ) {
			printf( wpautop( __( 'Sorry, nothing found. Please try again with different keywords.', 'zoomy' ), array( 'a' => array( 'href' => array() ) ) ), esc_url( admin_url( 'post-new.php' ) ) );
			?>
            <div class="widget widget_search">
				<?php echo get_search_form() ?>
            </div>
		<?php } ?>
    </div><!-- .page-content -->
</section><!-- .no-results -->