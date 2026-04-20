<?php
$opt                = get_option( 'zoomy_opt' );
$is_post_meta       = isset( $opt['is_post_meta'] ) ? $opt['is_post_meta'] : '1';
$post_title_length  = isset( $opt['post_title_length'] ) ? $opt['post_title_length'] : '';
$is_post_date       = isset( $opt['is_post_date'] ) ? $opt['is_post_date'] : '1';
$is_post_author     = isset( $opt['is_post_author'] ) ? $opt['is_post_author'] : '1';
$blog_column        = ! empty( $opt['blog_column'] ) ? $opt['blog_column'] : '4';
$post_format_space  = has_post_thumbnail() ? 'pt-0' : 'post-format-spacing';
$thumb_size         = is_active_sidebar( 'sidebar_widgets' ) ? 'zoomy_840x640' : 'full';
$search_top_spacing = is_search() ? 'pt-35' : '';
$blog_excerpt       = isset( $opt['blog_excerpt'] ) ? $opt['blog_excerpt'] : '';
$d_none             = $is_post_meta == '1' ? 'd-sm-flex' : 'd-none';
?>
<div class="z-blogs z-blogs-3 mb-30 wow fadeInUp2 animated post-wrapper <?php echo esc_attr( $search_top_spacing ); ?>" data-wow-delay='.1s'>
    <div <?php post_class( 'post-format post-grid ' . $post_format_space . '' ); ?> >
		<?php
		if ( is_sticky() ) {
			echo '<p class="sticky-label">' . esc_html__( 'Featured', 'zoomy' ) . '</p>';
		}
		if ( ! is_search() ) { ?>
            <div class="z-blogs__thumb mb-25">
                <a href="<?php the_permalink(); ?>"> <?php the_post_thumbnail( $thumb_size ); ?> </a>
            </div>
		<?php } ?>

        <div class="z-blogs__content">

			<?php if ( has_category() ) : ?>
                <div class="blog__tags mb-20">
                    <div class="category-wrap-ct blog-grid-category-limit"> <?php the_category( ' ' ); ?> </div>
                </div>
			<?php endif;

			$title = get_the_title();
			if ( ! empty( $title ) ) : ?>
                <h4 class="sub-title mb-15">
                    <a href="<?php the_permalink(); ?>" title="<?php esc_attr( the_title_attribute() ) ?>">
						<?php Zoomy_helper()->limit_latter( get_the_title(), $post_title_length, '' ); ?>
                    </a>
                </h4>
			<?php endif; ?>

            <p class="mb-20 z-blog-excerpt">
				<?php
				Zoomy_helper()->limit_latter( get_the_excerpt(), $blog_excerpt, '' );

				if ( empty( $title ) ) { ?>
                    <a href="<?php the_permalink(); ?>" title="<?php esc_attr( the_title_attribute() ) ?>">
						<?php echo esc_html__( 'Read More', 'zoomy' ); ?>
                    </a>
				<?php } ?>
            </p>

            <div class="z-blogs__meta d-flex justify-content-between mb-10">
                <span class="z-blogs-date">
                    <img class="mr-5" src="<?php echo ZOOMY_DIR_IMG ?>/date-line.svg" alt="<?php echo esc_attr__( 'Date Icon', 'zoomy' ); ?>">
                    <?php the_time( get_option( 'date_format' ) ); ?>
                </span>
                <span class="z-blogs-meta">
                    <img class="mr-5" src="<?php echo ZOOMY_DIR_IMG ?>/box-comment-detail.svg" alt="<?php echo esc_attr__( 'Comment Icon', 'zoomy' ); ?>">
                    <?php comments_popup_link( __( 'No Comment', 'zoomy' ), __( '1 Comment', 'zoomy' ), __( '% Comments', 'zoomy' )); ?>
                </span>
            </div>
        </div>
    </div>
</div>