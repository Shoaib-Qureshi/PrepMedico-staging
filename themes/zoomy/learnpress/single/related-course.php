<?php
$related_course = zoomy_related_posts_by_tags();
if ( ! is_array( $related_course ) ) {
	return;
}
?>

<section class="feature-course pb-130 pt-md-95 pb-md-80 pt-xs-0 pb-xs-80">
    <h2 class="courses-title mb-35"> <?php echo esc_html__( 'Related Courses', 'zoomy' ); ?> </h2>
    <div class="row">
		<?php
		if ( ! empty( $related_course ) ) {
			foreach ( $related_course as $item ):
				$category = '';
				$category = get_the_terms( $item->ID, 'course_category' );
				$course = LP_Course::get_course( $item->ID );
				$sections = $course->get_sections();
				$currency = learn_press_get_currency_symbol();
				?>
                <div class="col-lg-4 col-md-6">
                    <div class="z-gallery mb-30">
                        <div class="z-gallery__thumb mb-20">

                            <a href="<?php echo esc_url( get_the_permalink( $item->ID ) ); ?>">
								<?php
								$course_image_url = wp_get_attachment_image_src( get_post_thumbnail_id( $item->ID ) );
								echo ! empty( $course_image_url[0] ) ? get_the_post_thumbnail( $item->ID, 'zoomy_400x244', [ 'class' => 'img-fluid' ] ) : '';
								?>
                            </a>

							<?php
							if ( function_exists( 'learn_press_get_course_rate' ) )  :
								$course_rating = learn_press_get_course_rate( $item->ID, false );
								$avg_rating = $course_rating['rated'];
								$reviewer = $course_rating['total'];
								$percent = ( ! isset( $course_rating['rated'] ) ) ? 0 : min( 100, ( round( $course_rating['rated'] * 2 ) / 2 ) * 20 );
								$title = sprintf( __( '%s out of 5 stars', 'zoomy' ), round( $course_rating['rated'], 2 ) );
								if ( $reviewer >= 0.1 ) : ?>
                                <div class="review-stars-rated course_review_wrap" title="<?php echo esc_attr( $title ); ?>">
									<?php for ( $i = 1; $i <= 5; $i ++ ) {
										$p = ( $i * 20 );
										$r = max( $p <= $percent ? 100 : ( $percent - ( $i - 1 ) * 20 ) * 5, 0 ); ?>
                                        <div class="review-star theme_review_star_wrapper">
                                            <i class="far fa-star"></i>
                                            <i class="fas" style="width:<?php echo esc_attr($r); ?>%;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                                    <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                                </svg>
                                            </i>
                                        </div>
									<?php } ?>

                                </div>
							        <?php
                                endif;
							endif; ?>

                        </div>
                        <div class="z-gallery__content">
                            <div class="course__tag mb-15">

								<?php
								if ( is_array( $category ) ) {
									foreach ( $category as $type ) {
										echo '<span><a href="' . get_term_link( $type ) . '">' . esc_attr( $type->name ) . '</a></span>' . ' ';
									}
								}

								$author_id    = get_post( $item->ID )->post_author;
								$user_id      = get_the_author_meta( $author_id );
								$user_profile = get_user_by( 'id', $author_id );

								if ( function_exists( 'learn_press_user_profile_link' ) ) {
									$user_profile_url = esc_url( learn_press_user_profile_link( $user_profile->ID ) );
								} else {
									$user_profile_url = get_author_posts_url( $user_profile->ID );
								}
								if ( is_null( LP()->settings->get( 'learn_press_profile_page_id' ) ) ) {
									$user_profile_url = get_author_posts_url( $user_profile->ID );
								}
								?>
                                <a class="f-right related-user-profile-wrap" href="<?php echo esc_url( $user_profile_url ); ?>">
									<?php echo wp_kses_post( $course->get_instructor()->get_profile_picture() ); ?>
                                </a>

                            </div>

                            <h4 class="sub-title mb-20">
                                <a href="<?php echo esc_url( get_the_permalink( $item->ID ) ); ?>">
									<?php echo esc_html( get_the_title( $item->ID ) ); ?>
                                </a>
                            </h4>

                            <div class="course__meta">
                                <span>
                                    <img class="icon" src="<?php echo ZOOMY_DIR_IMG ?>/time.svg" alt="<?php echo esc_attr__( 'Clock Icon', 'zoomy' ); ?>">
                                    <?php echo esc_html( $course->count_items() ); ?> Class
                                </span>

                                <span>
                                    <img class="icon" src="<?php echo ZOOMY_DIR_IMG ?>/bar-chart.svg" alt="<?php echo esc_attr__( 'Chart Icon', 'zoomy' ); ?>">
                                    <?php echo learn_press_get_post_level( $item->ID ); ?>
                                </span>

                                <span>
                                    <img class="icon" src="<?php echo ZOOMY_DIR_IMG ?>/user.svg" alt="<?php echo esc_attr__( 'User Icon', 'zoomy' ); ?>">
                                    <?php echo esc_html( $course->get_users_enrolled() ); ?>+
                                </span>

                                <span>
                                    <?php echo esc_html( $course->get_price_html() ); ?>
                                </span>

                            </div>
                        </div>
                    </div>
                </div>

			<?php endforeach;
		} else {
			echo "<p class='ms-1'>" . esc_html( 'No courses found!' ) . "</p>";
		} ?>

    </div>
</section>