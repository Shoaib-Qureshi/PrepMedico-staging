<?php
defined( 'ABSPATH' ) || exit();
$course = LP_Global::course();
?>

<div class="col-lg-4">
    <div class="z-gallery mb-30">
        <div class="z-gallery__thumb mb-20 archive_course_loop_wrapper">
            <a href="<?php the_permalink(); ?>">
				<?php the_post_thumbnail( 'zoomy_400x244', [ 'class' => 'img-fluid' ] ); ?>
            </a>

			<?php
			if ( function_exists( 'learn_press_get_course_rate' ) )  :
				$course_rating = learn_press_get_course_rate( get_the_ID(), false );
				$avg_rating = $course_rating['rated'];
				$reviewer = $course_rating['total'];
				$percent = ( ! isset( $course_rating['rated'] ) ) ? 0 : min( 100, ( round( $course_rating['rated'] * 2 ) / 2 ) * 20 );
				$title = sprintf( __( '%s out of 5 stars', 'zoomy' ), round( $course_rating['rated'], 2 ) );
				if ( $reviewer >= 0.1 ) : ?>
                    <div class="review-stars-rated course_review_wrap" title="<?php echo esc_attr( $title ); ?>">
						<?php
                        for ( $i = 1; $i <= 5; $i ++ ) {
							$p = ( $i * 20 );
							$r = max( $p <= $percent ? 100 : ( $percent - ( $i - 1 ) * 20 ) * 5, 0 );
							?>
                            <div class="review-star theme_review_star_wrapper">
                                <i class="far fa-star"></i>
                                <i class="fas" style="width:<?php echo esc_attr( $r ); ?>%;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                        <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                    </svg>
                                </i>
                            </div>
						    <?php
                        }
                        ?>

                    </div>
				    <?php
                endif;
            endif;
            ?>

        </div>
        <div class="z-gallery__content">
            <div class="course__tag mb-15">
				<?php echo wp_kses_post( course_cageory_by_id( get_the_id() ) ); ?>
                <a class="f-right grid-instructor-avatar" href="<?php the_permalink(); ?>">
					<?php echo wp_kses_post( $course->get_instructor()->get_profile_picture( 'zoomy_400x244' ) ); ?>
                </a>
            </div>
            <h4 class="sub-title mb-20">
                <a href="<?php the_permalink(); ?>"> <?php the_title(); ?> </a>
            </h4>
            <div class="course__meta">
                <span>
                    <img class="icon" src="<?php echo SC_IMAGES ?>/time.svg" alt="<?php esc_attr_e( 'Time Icon', 'zoomy' ); ?>">
                    <?php
                    echo esc_html( $course->count_items() );
                    echo esc_html__( ' Class', 'zoomy' );
                    ?>
                </span>
                <span>
                    <img class="icon" src="<?php echo SC_IMAGES ?>/bar-chart.svg" alt="<?php esc_attr_e( 'Chart Icon', 'zoomy' ); ?>">
                    <?php echo wp_kses_post( learn_press_get_post_level( get_the_ID() ) ); ?>
                </span>
                <span>
                    <img class="icon" src="<?php echo SC_IMAGES ?>/user.svg" alt="<?php esc_attr_e( 'User Icon', 'zoomy' ); ?>">
                    <?php
                    echo wp_kses_post( $course->get_users_enrolled() );
                    echo esc_html__( '+', 'zoomy' );
                    ?>
                </span>
                <span>
                    <?php echo wp_kses_post( $course->get_price_html() ); ?>
                </span>
            </div>
        </div>
    </div>
</div>