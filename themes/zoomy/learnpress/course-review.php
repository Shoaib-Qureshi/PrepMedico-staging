<?php
$user    = LP_Profile::instance()->get_user();
$course  = LP_Global::course();
$user    = LP_Profile::instance()->get_user();
$id      = $user->get_id();
$bio     = $user->get_description();
$socials = $user->get_profile_socials( $user->get_id() );
?>

<div class="course-review-wrapper" id="course-review">
    <div class="review-overlay"></div>
    <div class="review-form review-form-wrap" id="review-form">
        <div class="form-overlay-review"></div>
        <form class="comments-form review-form-wrapper">
            <h3> <?php _e( 'Write a review', 'zoomy' ); ?> </h3>
            <ul class="review-fields">
				<?php do_action( 'learn_press_before_review_fields' ); ?>
                <li>
                    <label> <?php _e( 'Title', 'zoomy' ); ?> <span class="required">*</span></label>
                    <input type="text" name="review_title"/>
                </li>
                <li>
                    <label> <?php _e( 'Content', 'zoomy' ); ?> <span class="required">*</span></label>
                    <textarea name="review_content"></textarea>
                </li>
                <li>
                    <label> <?php _e( 'Rating', 'zoomy' ); ?> <span class="required">*</span></label>
                    <ul class="review-stars">
						<?php for ( $i = 1; $i <= 5; $i ++ ) { ?>
                            <li class="review-title" title="<?php echo esc_attr( $i ); ?>">
                                <span class="dashicons dashicons-star-empty"></span>
                            </li>
						<?php } ?>
                    </ul>
                </li>
				<?php do_action( 'learn_press_after_review_fields' ); ?>

                <li class="review-actions">
                    <button type="button" class="submit-review theme_btn" data-id="<?php the_ID(); ?>"> <?php _e( 'Submit Review', 'zoomy' ); ?> </button>
                    <span class="ajaxload"></span>
                    <button type="button" class="close theme_btn"> <?php _e( 'Cancel', 'zoomy' ); ?> </button>
                    <span class="error"></span>
					<?php wp_nonce_field( 'learn_press_course_review_' . get_the_ID(), 'review-nonce' ); ?>
                    <input type="hidden" name="rating" value="0">
                    <input type="hidden" name="lp-ajax" value="add_review">
                    <input type="hidden" name="comment_post_ID" value="<?php echo get_the_ID(); ?>">
                </li>

            </ul>
        </form>
    </div>
</div>