<?php
$opt               = get_option( 'zoomy_opt' );
$is_post_meta      = isset( $opt['is_post_meta'] ) ? $opt['is_post_meta'] : '1';
$post_title_length = isset( $opt['post_title_length'] ) ? $opt['post_title_length'] : '';
$is_post_date      = isset( $opt['is_post_date'] ) ? $opt['is_post_date'] : '1';
$is_post_author    = isset( $opt['is_post_author'] ) ? $opt['is_post_author'] : '1';
$blog_column       = ! empty( $opt['blog_column'] ) ? $opt['blog_column'] : '4';
$d_none            = $is_post_meta == '1' ? 'd-sm-flex' : 'd-none';
$post_format       = get_post_format( get_the_ID() );
$no_img_30         = has_post_thumbnail() ? ' pt-0' : ' pt-20';
?>

<div class="col-lg-<?php echo esc_attr( $blog_column ); ?> col-md-6 post-wrapper">

    <div class="post-wrapper">
        <div <?php post_class( 'z-blogs mb-30' . $no_img_30 . '' ) ?>>

			<?php
			if ( is_sticky() ) {
				echo '<p class="sticky-label">' . esc_html__( 'Featured', 'zoomy' ) . '</p>';
			}
			if ( has_post_thumbnail() ) : ?>
                <div class="z-blogs__thumb mb-30">
                    <a href="<?php the_permalink(); ?>">
						<?php the_post_thumbnail( 'zoomy_420x320' ); ?>
                    </a>
                </div>
			<?php endif; ?>

            <div class="z-blogs__content">

				<?php if ( has_category() ) { ?>
                    <h5 class="mb-25">
						<?php the_category( ' . ' ); ?>
                    </h5>
				<?php }

				$title = get_the_title();
				if ( ! empty( $title ) ) { ?>
                    <h4 class="sub-title mb-15">
                        <a href="<?php the_permalink(); ?>" title="<?php esc_attr( the_title_attribute() ) ?>">
							<?php Zoomy_helper()->limit_latter( get_the_title(), $post_title_length, '' ); ?>
                        </a>
                    </h4>
				<?php } ?>

                <div class="z-blogs__meta justify-content-between pt-20 <?php echo esc_attr( $d_none ); ?>">
					<?php
					if ( $is_post_date == '1' ) {
						if ( $is_post_meta == '1' ) { ?>
                            <span>
                                <?php esc_html_e( 'Date : ', 'zoomy' );
								the_time( get_option( 'date_format' ) ); ?>
                            </span>
						<?php }
					}
					if ( $is_post_author == '1' ) {
						if ( $is_post_meta == '1' ) {
							$post_author_id = get_post_field( 'post_author', get_the_ID() );
							?>
                            <span>
                                <?php esc_html_e( 'By ', 'zoomy' ); ?>
                                <a href="<?php echo get_author_posts_url( $post_author_id ) ?>">
                                    <?php echo get_the_author_meta( 'display_name' ) ?>
                                </a>
                            </span>
						<?php }
					}
					?>
                </div>
            </div>
        </div>
    </div>

</div>