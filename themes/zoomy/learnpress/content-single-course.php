<?php
/**
 * Template for displaying content of archive courses page.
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
// Course Scripts
wp_enqueue_style( 'magnific-popup' );
wp_enqueue_script( 'magnific-popup' );
wp_enqueue_script( 'share-scripts' );
// LP functions
$course     = LP_Global::course();
$sections   = $course->get_sections();
$instructor = $course->get_instructor();
// User Meta
$id          = $instructor->get_id();
$bio         = $instructor->get_description();
$socials     = $instructor->get_profile_socials( $instructor->get_id() );
$designation = get_user_meta( $instructor->get_id(), 'designation', true );
// Course Meta
$preview_video      = function_exists( 'get_field' ) ? get_field( 'course_video_url' ) : '';
$course_creator     = function_exists( 'get_field' ) ? get_field( 'course_creator' ) : '';
$course_language    = function_exists( 'get_field' ) ? get_field( 'course_language' ) : '';
$is_course_feature  = function_exists( 'get_field' ) ? get_field( 'is_course_features' ) : '';
$content_col        = ! empty( $is_course_feature == 'yes' ) ? '8' : '12';
$feature_heading    = function_exists( 'get_field' ) ? get_field( 'feature_heading' ) : '';
$feature_desc       = function_exists( 'get_field' ) ? get_field( 'feature_desc' ) : '';
$extra_features     = function_exists( 'get_field' ) ? get_field( 'additional_features' ) : '';
$add_features       = function_exists( 'get_field' ) ? get_field( 'add_features' ) : '';
$feature_title      = function_exists( 'get_field' ) ? get_field( 'feature_title' ) : '';
$features_thumbnail = function_exists( 'get_field' ) ? get_field( 'features_thumbnail' ) : '';
// Sidebar visibility
$blog_column = is_active_sidebar( 'course-sidebar' ) ? '8' : '12';
$lesson_count = $course->count_items();
$cont_col_m      = ! empty( $lesson_count) ? '7' : '12';
$lesson_active      = ! empty( $lesson_count) ? 'z-lesson-active' : 'z-lesson-deactive';
?>

<section <?php post_class( 'course-details-area pt-100 pb-65 pt-md-100 pb-md-70 pt-xs-100 pb-xs-70' ); ?>>
    <div class="row">
        <div class="col-xxl-8 col-xl-<?php echo esc_attr($cont_col_m); ?>">
            <div class="courses-details-wrapper mb-30">
                <h1 class="courses-title mb-3"> <?php the_title(); ?> </h1>
                <h5>
					<?php
					echo esc_html( $designation );
					echo esc_html__( ' By', 'zoomy' ) . ' ';
					echo wp_kses_post( $course->get_instructor_html() );
					?>
                </h5>
				<?php if ( has_post_thumbnail() ) { ?>
                    <div class="course-details-img-wrap mb-30">
						<?php the_post_thumbnail( 'full' ); ?>
                    </div>
				<?php } ?>
                <div class="courses-tag-btn">
					<?php
					if ( class_exists( 'LP_Addon_Wishlist' ) ) {
						if ( is_user_logged_in() ) { ?>
                            <a href="javascript:void(0)" class="wishlist-button-wrapper">
								<?php LP_Addon_Wishlist::instance()->wishlist_button( get_the_ID() ); ?>
                            </a>
						<?php } else { ?>
                            <a href="<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>" title="<?php echo esc_attr__( 'Login to review', 'zoomy' ) ?>">
								<?php echo esc_html__( 'Add to wishlist', 'zoomy' ); ?>
                            </a>
						<?php }
					} ?>
                    <a href="javascript:void(0)" class="share-button"> <?php echo esc_html__( 'Share', 'zoomy' ); ?> </a>


                    <div class="learn-area learn-area-no-lesson <?php echo esc_attr($lesson_active); ?>">

                        <ul class="cart-list-tag justify-content-end d-flex align-items-center mb-50">
                            <li>
                                <div class="price-list">
                                    <h5>
                                        <span> <?php echo wp_kses_post( $course->get_origin_price_html() ); ?> </span>
                                        <b class="sub-title"> <?php echo wp_kses_post( $course->get_price_html() ); ?> </b>
                                    </h5>
                                </div>
                            </li>
                            <li>
                                <div class="cart-btn">
					                <?php
					                do_action( 'learn-press/before-course-buttons' );
					                do_action( 'learn-press/course-buttons' );
					                ?>
                                </div>
                            </li>
			                <?php if ( ! empty ( $preview_video ) ) : ?>
                                <li>
                                    <div class="video-wrapper courses-cart-video">
                                        <a href="<?php echo esc_url( $preview_video ); ?>" class="popup-video course-intro-video-popup"> <i class="fas fa-play"></i> </a>
                                    </div>
                                </li>
			                <?php endif; ?>
                        </ul>


                    </div>


                </div>
                <div class="windows-share-content">
                    <span class="windows-share-permalink"> <?php echo esc_url( get_permalink( get_the_ID() ) ); ?> </span>
                    <span class="windows-share-title"> <?php echo esc_html( get_the_title( get_the_ID() ) ); ?> </span>
                </div>
            </div>
        </div>

        <div class="col-xxl-4 col-xl-5 <?php echo esc_attr( $lesson_active ); ?>">
            <div class="learn-area mb-30">

                <ul class="cart-list-tag justify-content-end d-flex align-items-center mb-50">
                    <li>
                        <div class="price-list">
                            <h5>
                                <span> <?php echo wp_kses_post( $course->get_origin_price_html() ); ?> </span>
                                <b class="sub-title"> <?php echo wp_kses_post( $course->get_price_html() ); ?> </b>
                            </h5>
                        </div>
                    </li>
                    <li>
                        <div class="cart-btn">
							<?php
							do_action( 'learn-press/before-course-buttons' );
							do_action( 'learn-press/course-buttons' );
							?>
                        </div>
                    </li>
					<?php if ( ! empty ( $preview_video ) ) : ?>
                        <li>
                            <div class="video-wrapper courses-cart-video">
                                <a href="<?php echo esc_url( $preview_video ); ?>" class="popup-video course-intro-video-popup"> <i class="fas fa-play"></i> </a>
                            </div>
                        </li>
					<?php endif; ?>
                </ul>

                <?php
                if ( ! empty ( $lesson_count ) ) :
                ?>
                <div class="learn-box">
                    <h5>
						<?php
                        echo esc_html( $lesson_count );
                        echo esc_html__( ' Lessons', 'zoomy' );
                        echo "( " . esc_html( get_post_meta( get_the_id(), '_lp_duration', true ) ) . " )";
						?>
                    </h5>

					<?php
                    if ( ! empty ( $lesson_count ) ) { ?>
                        <ul class="learn-list">
							<?php
							if ( ! empty ( $sections ) ) {
								foreach ( $sections as $section ) {
									$lessons = $section->get_items(); ?>
                                    <li> <span class="d-block mb-4 fw-bold"> <?php echo esc_html( $section->get_title() ); ?> </span> </li>
									<?php
									$sl = 0;
									foreach ( $lessons as $lesson ) {
										$sl ++; ?>
                                        <li>
                                            <a href="<?php echo esc_url( $lesson->get_permalink() ); ?>">
                                                <span class="play-video"> <i class="fal fa-lock-alt"></i> </span>
												<?php echo mb_strimwidth( $sl . '. ' . $lesson->get_title(), 0, 525, '...' ); ?>
                                                <span class="time float-end">
                                                    <?php echo get_post_meta( $lesson->get_id(), '_lp_duration', true ); ?>
                                                </span>
                                            </a>
                                        </li>
									<?php }
								}
							}
							?>
                        </ul>
                        <?php
                    }
                    ?>

                </div>
                <?php endif; ?>
            </div>
        </div>

    </div>

    <div class="row">
        <div class="col-xl-<?php echo esc_attr( $content_col ); ?> col-lg-7">
            <div class="project-details mt-45 mb-80">

				<?php echo wpautop( get_the_content( get_the_ID() ) ); ?>

                <ul class="seller-rating d-md-inline-flex align-items-center mt-20 mb-10">
					<?php
					$is_featured = get_post_meta( get_the_ID(), '_lp_featured', true );

					if ( ! empty( $is_featured == 'yes' ) ) {
						$featured_text = get_post_meta( get_the_ID(), '_lp_featured_review', true ); ?>
                        <li>
                            <a href="javascript:void(0)" class="theme_btn mb-10">
								<?php echo ! empty( $featured_text ) ? wp_kses_post( $featured_text ) : esc_html__( 'Featured', 'zoomy' ); ?>
                            </a>
                        </li>
					<?php }

					if ( function_exists( 'learn_press_get_course_rate' ) )  :
						echo "<li>";
						$course_rating = learn_press_get_course_rate( get_the_ID(), false );
						$avg_rating    = $course_rating['rated'];
						$reviewer      = $course_rating['total'];
						$percent       = ( ! isset( $course_rating['rated'] ) ) ? 0 : min( 100, ( round( $course_rating['rated'] * 2 ) / 2 ) * 20 );
						$title         = sprintf( __( '%s out of 5 stars', 'zoomy' ), round( $course_rating['rated'], 2 ) );
						?>
                        <div class="review-stars-rated" title="<?php echo esc_attr( $title ); ?>">
							<?php for ( $i = 1; $i <= 5; $i ++ ) {
								$p = ( $i * 20 );
								$r = max( $p <= $percent ? 100 : ( $percent - ( $i - 1 ) * 20 ) * 5, 0 );
								?>
                                <div class="review-star theme_review_star_wrapper">
                                    <i class="far">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                        </svg>
                                    </i>
                                    <i class="fas" style="width:<?php echo esc_attr( $r ); ?>%;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-star-fill" viewBox="0 0 16 16">
                                            <path d="M3.612 15.443c-.386.198-.824-.149-.746-.592l.83-4.73L.173 6.765c-.329-.314-.158-.888.283-.95l4.898-.696L7.538.792c.197-.39.73-.39.927 0l2.184 4.327 4.898.696c.441.062.612.636.283.95l-3.523 3.356.83 4.73c.078.443-.36.79-.746.592L8 13.187l-4.389 2.256z"/>
                                        </svg>
                                    </i>
                                </div>
							<?php } ?>

                            <div class="review_count_wrap course-single-review-meta">
								<?php echo esc_html( $avg_rating ); ?>
                                (<?php echo esc_html( $reviewer ); ?>)
								<?php
								if ( is_user_logged_in() ) { ?>
                                    <button class="write-a-review"> <i class="far fa-edit"></i> </button>
								<?php } else { ?>
                                    <button class="login-to-write-review" onclick="window.location.href='<?php echo esc_url( wp_login_url( get_permalink() ) ); ?>'" title="<?php echo esc_attr__( 'Login to review', 'zoomy' ) ?>">
                                        <i class="far fa-edit"></i>
                                    </button>
								<?php }
								get_template_part( 'learnpress/course-review' );
								?>
                            </div>
                        </div>
						<?php echo "</li>";
					endif; ?>

                    <li>
                        <h5 class="mb-10">
							<?php
							echo esc_html__( 'Enrolled ', 'zoomy' );
							echo esc_html( $course->get_users_enrolled() );
							?>
                        </h5>
                    </li>
                </ul>

                <div class="date-lang">
                    <span>
                        <b> <?php echo esc_html__( 'Date', 'zoomy' ); ?> : </b>
                        <?php the_time( get_option( 'date_format' ) ); ?>
                    </span>

                    <span>
                        <b> <?php echo esc_html__( 'Language', 'zoomy' ); ?> : </b>
                        <?php echo ! empty ( $course_language ) ? wp_kses_post( $course_language ) : esc_html__( 'English', 'zoomy' ); ?>
                    </span>
                </div>
            </div>

            <div class="meet-our-teacher">
                <h2 class="courses-title mb-30"> <?php echo esc_html__( 'Meet Your Teacher', 'zoomy' ) ?> </h2>
                <div class="teachers-content mb-25">
                    <div class="teacher_01"> <?php echo wp_kses_post( $instructor->get_profile_picture() ); ?> </div>
                    <div class="teachers-content__text">
                        <h5> <?php echo wp_kses_post( $course->get_instructor_html() ); ?> </h5>
						<?php echo wpautop( $designation ); ?>
                    </div>
                </div>
				<?php if ( ! empty( $bio ) ) { ?>
                    <div class="meet-our-teacher-bio">
						<?php echo wpautop( $bio ) ?>
                    </div>
				<?php } ?>
            </div>

			<?php if ( ! empty ( get_the_terms( get_the_ID(), 'course_tag' ) ) ) { ?>
                <div class="skill-area">
                    <h2 class="courses-title mt-65 mb-35"> <?php echo esc_html__( 'Related Skills', 'zoomy' ) ?> </h2>
                    <div class="courses-tag-btn">
						<?php
						$course_tag = get_the_terms( get_the_ID(), 'course_tag' );
						foreach ( $course_tag as $tag ) {
							echo "<a href='" . get_term_link( $tag ) . "'>" . $tag->name . "</a>" . ' ';
						}
						?>
                    </div>
                </div>
			<?php } ?>

        </div>

		<?php if ( ! empty ( $is_course_feature == 'yes' ) ) { ?>
            <div class="col-xl-4 col-lg-5">
                <div class="courses-ingredients">
					<?php if ( ! empty( $feature_heading ) ) { ?>
                        <h5 class="corses-title mb-25"> <?php echo esc_html( $feature_heading ); ?> </h5>
					<?php }
					echo wpautop( $feature_desc );
					if ( ! empty( $add_features ) ) { ?>
                        <ul class="courses-item mt-25">
							<?php foreach ( $add_features as $feature ) { ?>
                                <li>
									<?php echo wp_get_attachment_image( $feature['features_thumbnail']['id'] ); ?>
									<?php echo esc_html( $feature['feature_title'] ); ?>
                                </li>
							<?php } ?>
                        </ul>
					<?php } ?>
                </div>
            </div>
		<?php } ?>

    </div>
</section>
<!--course-details-area end-->

<!--related course-->
<?php get_template_part( 'learnpress/single/related-course' ); ?>
<!--related course end-->