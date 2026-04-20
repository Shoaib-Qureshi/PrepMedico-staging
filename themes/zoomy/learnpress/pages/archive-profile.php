<?php
/**
 * Template for displaying content of single course with curriculum and
 * item's content inside it
 *
 * @author  ThimPress
 * @package LearnPress/Templates
 * @version 4.0.0
 */

wp_enqueue_script( 'easypiechart' );
wp_enqueue_script( 'counterup' );
$profile         = LP_Profile::instance();
$user            = $profile->get_user();
$custom_img      = $user->get_upload_profile_src( 'full' );
$gravatar_img    = $user->get_profile_picture( 'gravatar', 'full' );
$user_id         = $user->get_id();
$cover_photo     = get_the_author_meta( 'cover_photo', $user_id );
$avatar_url      = get_avatar_url( $user_id, [ 'size' => '2555' ] );
$bg_img          = ! empty ( $cover_photo ) ? wp_get_attachment_image_url( $cover_photo, 'full' ) : $avatar_url;
$role            = get_the_author_meta( 'designation', $user_id );
$designation     = ! empty( $role ) ? $role : __( 'Instructor', 'zoomy' );
$phone           = get_the_author_meta( 'phone', $user_id );
$social_facebook = get_the_author_meta( 'facebook', $user_id );
$social_twitter  = get_the_author_meta( 'twitter', $user_id );
$social_linkedin = get_the_author_meta( 'linkedin', $user_id );
$social_youtube  = get_the_author_meta( 'youtube', $user_id );
?>
<section <?php post_class( 'instructor-details-area pt-130 pb-80 pt-md-95 pb-md-60 pt-xs-95 pb-xs-60' ); ?>>
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="instructor-profile-img mb-30" style="background-image: url(<?php echo esc_url( $bg_img ) ?>);"></div>
            </div>
            <div class="col-xl-6 col-lg-12">
                <div class="instructor-profile">
                    <h2><?php esc_html_e( 'Instructor Profile', 'zoomy' ); ?></h2>
                    <ul class="profile-list mb-50">
                        <li>
							<?php esc_html_e( 'Name : ', 'zoomy' ); ?>
                            <span> <?php echo esc_html( $user->get_display_name() ); ?> </span>
                        </li>
						<?php
						if ( ! empty( $phone ) ) :
							?>
                            <li>
								<?php esc_html_e( 'Mobile Num: ', 'zoomy' ); ?>
                                <span> <?php echo esc_html( $phone ); ?> </span>
                            </li>
						<?php
						endif;

						if ( ! empty( $designation ) ) :
							?>
                            <li>
								<?php esc_html_e( 'Role : ', 'zoomy' ); ?>
                                <span> <?php echo esc_html( $designation ); ?> </span>
                            </li>
						<?php
						endif;
						?>
                        <li>
							<?php esc_html_e( 'Email : ', 'zoomy' ); ?>
                            <span> <?php echo strtolower( get_the_author_meta( 'email', $user_id ) ); ?> </span>
                        </li>
						<?php
						if ( ! empty( get_the_author_meta( 'url', $user_id ) ) ) :
							?>
                            <li>
								<?php esc_html_e( 'Website : ', 'zoomy' ); ?>
                                <span>
                                    <a href="<?php echo get_the_author_meta( 'url', $user_id ); ?>">
                                        <?php echo get_the_author_meta( 'url', $user_id ); ?>
                                    </a>
                                </span>
                            </li>
						<?php
						endif;
						?>
                        <li>
                            <div class="social-media">
								<?php
								if ( ! empty( $social_facebook ) ) :
									?>
                                    <a href="<?php echo esc_url( $social_facebook ); ?>"><i class="fab fa-facebook-f"></i></a>
								<?php
								endif;
								if ( $social_twitter ) :
									?>
                                    <a href="<?php echo esc_url( $social_twitter ); ?>"><i class="fab fa-twitter"></i></a>
								<?php endif;
								if ( $social_linkedin ) :
									?>
                                    <a href="<?php echo esc_url( $social_linkedin ); ?>"><i class="fab fa-linkedin-in"></i></a>
								<?php endif;
								if ( $social_youtube ) :
									?>
                                    <a href="<?php echo esc_url( $social_youtube ); ?>"><i class="fab fa-youtube"></i></a>
								<?php endif;
								?>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="col-xl-6 col-lg-12">
                <div class="instructor-profile">
                    <h2><?php esc_html_e( 'Courses Info', 'zoomy' ); ?></h2>
                    <div class="star-icon mb-20">
						<?php
						$rating     = get_the_author_meta( 'user_rating', $user_id );
						$get_rating = ! empty( $rating ) ? $rating : '0';
						$percent    = ( ! isset ( $get_rating ) ) ? 0 : min( 100, ( round( $get_rating * 2 ) / 2 ) * 20 );
						?>
                        <div class="review-stars-rated" title="<?php echo esc_attr( $get_rating ); ?>">
							<?php for ( $i = 1; $i <= 5; $i ++ ) {
								$p = ( $i * 20 );
								$r = max( $p <= $percent ? 100 : ( $percent - ( $i - 1 ) * 20 ) * 5, 0 );
								?>
                                <div class="review-star review_star_profile_wrap">
                                    <i class="far fa-star"></i>
                                    <i class="fas" style="width:<?php echo esc_attr( $r ); ?>%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                        </svg>
                                    </i>
                                </div>
							<?php } ?>
                        </div>
                    </div>
					<?php echo wpautop( get_the_author_meta( 'description', $user_id ) ); ?>
                    <h5 class="total-stu pt-30">
                        <span>
                            <img src="<?php echo ZOOMY_DIR_IMG ?>/avatar-outline-badged-2.svg" alt="<?php esc_attr_e( ' Courses', 'zoomy' ); ?>">
                            <?php
                            $enrolled = get_the_author_meta( 'enrolled_students', $user_id );
                            echo ! empty( $enrolled ) ? $enrolled : esc_html__( 'No', 'zoomy' );
                            esc_html_e( ' Students', 'zoomy' );
                            ?>
                        </span>
                        <span class="float-sm-end">
                            <img src="<?php echo ZOOMY_DIR_IMG ?>/course.svg" alt="<?php esc_attr_e( ' Courses', 'zoomy' ); ?>">
                            <?php
                            echo count_user_posts( $user_id, 'lp_course' );
                            esc_html_e( '+ Courses', 'zoomy' );
                            ?>
                        </span>
                    </h5>

                </div>
            </div>

			<?php
			$args = array(
				'post_type'      => 'lp_course',
				'post_status'    => 'publish',
				'author'         => $user_id,
				'posts_per_page' => - 1
			);
			$q    = new WP_Query( $args );
			if ( $q->have_posts() ) :
				?>
                <h2 class="profile-author-course-heading">
					<?php esc_html_e( 'Courses', 'zoomy' ); ?>
                </h2>
				<?php
				while ( $q->have_posts() ) : $q->the_post();
					$course   = learn_press_get_course();
					$category = get_the_terms( get_the_ID(), 'course_category' );
					$cat_name = '';
					$slug     = '';
					if ( is_array( $category ) ) {
						foreach ( $category as $terms ) {
							$cat_name .= '<span><a href="' . get_term_link( $terms ) . '">' . esc_attr( $terms->name ) . '</a></span> ';
							$slug     .= $terms->slug . '  ';
						}
					}
					?>
                    <div class="col-lg-4 col-md-6">
                        <div class="z-gallery mb-30">

                            <div class="z-gallery__thumb mb-20">
                                <a href="<?php the_permalink(); ?>">
									<?php the_post_thumbnail( 'full', [ 'class' => 'img-fluid' ] ); ?>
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
											<?php for ( $i = 1; $i <= 5; $i ++ ) {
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
											<?php } ?>

                                        </div>
									<?php
									endif;
								endif;
								?>
                            </div>

                            <div class="z-gallery__content">
                                <div class="course__tag mb-15">
									<?php
									echo wp_kses_post( $cat_name );

									$user_id      = get_the_author_meta( 'ID' );
									$user_profile = get_user_by( 'id', $user_id );
									if ( function_exists( 'learn_press_user_profile_link' ) ) {
										$user_profile_url = esc_url( learn_press_user_profile_link( $user_profile->ID ) );
									} else {
										$user_profile_url = get_author_posts_url( $user_profile->ID );
									}
									if ( is_null( LP()->settings->get( 'learn_press_profile_page_id' ) ) ) {
										$user_profile_url = get_author_posts_url( $user_profile->ID );
									}
									?>
                                    <a class="f-right profile-instructor-avatar" href="<?php echo esc_url( $user_profile_url ); ?>">
										<?php echo wp_kses_post( $course->get_instructor()->get_profile_picture( '', 'zoomy_50x50', false ) ); ?>
                                    </a>
                                </div>
                                <h4 class="sub-title mb-20">
                                    <a href="<?php the_permalink(); ?>"> <?php the_title(); ?> </a>
                                </h4>
                                <div class="course__meta">
									<span>
										<img class="icon" src="<?php echo SC_IMAGES ?>/time.svg" alt="<?php esc_attr_e( 'Time Icon', 'zoomy' ); ?>">
										<?php echo esc_html( $course->count_items() );
										echo esc_html__( ' Class', 'zoomy' ); ?>
									</span>

                                    <span>
										<img class="icon" src="<?php echo SC_IMAGES ?>/bar-chart.svg" alt="<?php esc_attr_e( 'Bar chart Icon', 'zoomy' ); ?>">
										 <?php echo learn_press_get_post_level( get_the_ID() ); ?>
									</span>

                                    <span>
										<img class="icon" src="<?php echo SC_IMAGES ?>/user.svg" alt="<?php esc_attr_e( 'User Icon', 'zoomy' ); ?>">
										<?php echo esc_html($course->get_users_enrolled()); ?>+
									</span>

                                    <span> <?php echo esc_html($course->get_price_html()); ?> </span>
                                </div>

                            </div>
                        </div>
                    </div>

				<?php
				endwhile;
			endif;
			wp_reset_query(); ?>

        </div>
    </div>
</section>