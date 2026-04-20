<?php
/**
 * Custom comment walker for this theme.
 *
 * @package WordPress
 * @subpackage Twenty_Twenty
 * @since 1.0.0
 */

if ( ! class_exists( 'Zoomy_Walker_Comment' ) ) {
	/**
	 * CUSTOM COMMENT WALKER
	 * A custom walker for comments, based on the walker in Twenty Nineteen.
	 */
	class Zoomy_Walker_Comment extends Walker_Comment {

		/**
		 * Outputs a comment in the HTML5 format.
		 *
		 * @param WP_Comment $comment Comment to display.
		 * @param int $depth Depth of the current comment.
		 * @param array $args An array of arguments.
		 *
		 * @see https://developer.wordpress.org/reference/functions/get_avatar/
		 * @see https://developer.wordpress.org/reference/functions/get_comment_reply_link/
		 * @see https://developer.wordpress.org/reference/functions/get_edit_comment_link/
		 *
		 * @see wp_list_comments()
		 * @see https://developer.wordpress.org/reference/functions/get_comment_author_url/
		 * @see https://developer.wordpress.org/reference/functions/get_comment_author/
		 */
		protected function html5_comment( $comment, $depth, $args ) {
			$arrow_icon = is_rtl() ? 'arrow_left' : 'arrow_right';
			?>

            <<?php echo ( 'div' === $args['style'] ) ? 'div' : 'li'; ?> id="comment-<?php comment_ID(); ?>" <?php comment_class( $this->has_children ? 'has_children' : '', $comment ); ?>>

            <div class="single-comments">

	            <?php if ( get_avatar( $comment ) ) { ?>
                    <div class="comments__author">
			            <?php echo get_avatar( $comment, 50, null, null, array( 'class' => '' ) ); ?>
                    </div>
	            <?php } ?>
                <div class="comments__text">
                    <h4 class="sub-title mb-10">
                        <?php comment_author(); ?>
                        <span class="float-end date-text"> <?php comment_date( get_option( 'date_format' ) ); ?> </span>
                    </h4>
	                <?php comment_text();

	                comment_reply_link( array_merge( $args, array(
				                'reply_text' => esc_html__( 'Reply', 'zoomy' ),
				                'depth'      => $depth,
				                'before'     => '',
				                'after'      => '',
				                'max_depth'  => $args['max_depth']
			                )
		                )
	                );
	                ?>
                </div>
            </div>

			<?php
		}
	}
}