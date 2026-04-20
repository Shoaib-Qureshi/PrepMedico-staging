<?php

$opt          = get_option( 'zoomy_opt' );
$is_post_meta = isset( $opt['is_post_meta'] ) ? $opt['is_post_meta'] : '1';
$is_post_cat  = isset( $opt['is_post_cat'] ) ? $opt['is_post_cat'] : '1';

if ( $is_post_cat == '1' && has_category() ) {
	if ( $is_post_meta == '1' ) { ?>
        <h5>
            <a href="<?php Zoomy_helper()->first_category_link(); ?>">
				<?php Zoomy_helper()->first_category(); ?>
            </a>
        </h5>
	<?php }
}