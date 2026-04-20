<?php
/**
 * Template part for displaying posts
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package docly
 */

$opt               = get_option( 'zoomy_opt' );
$post_title_length = isset( $opt['post_title_length'] ) ? $opt['post_title_length'] : '';
$allowed_html      = array(
	'a'      => array(
		'href'  => array(),
		'title' => array()
	),
	'h4'     => array(
		'class' => array(),
	),
	'br'     => array(),
	'em'     => array(),
	'strong' => array(),
	'iframe' => array(
		'src' => array(),
	)
);
$post_author_id    = get_post_field( 'post_author', get_the_ID() );
?>
<div class="post-format-bquote mb-30">
	<?php $title = get_the_title();
	if ( ! empty( $title ) ) : ?>
        <h4 class="sub-title blockquote-heading mb-15">
            <a href="<?php the_permalink(); ?>" title="<?php esc_attr( the_title_attribute() ) ?>">
				<?php Zoomy_helper()->limit_latter( get_the_title(), $post_title_length, '' ); ?>
            </a>
        </h4>
	<?php endif; ?>
    <a href="<?php echo get_author_posts_url( $post_author_id ) ?>" class="author">
		<?php echo get_the_author_meta( 'display_name' ) ?>
    </a>
</div>