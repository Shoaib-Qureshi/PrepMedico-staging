<?php
Redux::set_section( 'zoomy_opt', array(
	'title' => esc_html__( 'Blog', 'zoomy' ),
	'id'    => 'blog_page',
	'icon'  => 'dashicons dashicons-admin-post',
) );

/**
 * Blog archive settings
 */
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Blog archive', 'zoomy' ),
	'id'         => 'blog_meta_opt',
	'icon'       => '',
	'subsection' => true,
	'fields'     => array(

		array(
			'title'   => esc_html__( 'Page title', 'zoomy' ),
			'id'      => 'blog_title',
			'type'    => 'text',
			'default' => esc_html__( 'News', 'zoomy' )
		),

		array(
			'title'    => esc_html__( 'Blog Layout', 'zoomy' ),
			'subtitle' => esc_html__( 'The Blog layout will also apply on the blog category and tag pages.', 'zoomy' ),
			'id'       => 'blog_layout',
			'type'     => 'image_select',
			'options'  => array(
				'list' => array(
					'alt' => esc_html__( 'Standard Layout', 'zoomy' ),
					'img' => ZOOMY_DIR_IMG . '/layouts/standard.jpg'
				),
				'grid' => array(
					'alt' => esc_html__( 'Grid Layout', 'zoomy' ),
					'img' => ZOOMY_DIR_IMG . '/layouts/grid.jpg'
				)
			),
			'default'  => 'list'
		),
		array(
			'title'    => esc_html__( 'Column', 'zoomy' ),
			'id'       => 'blog_column',
			'type'     => 'select',
			'options'  => [
				'6' => esc_html__( 'Two', 'zoomy' ),
				'4' => esc_html__( 'Three', 'zoomy' ),
				'3' => esc_html__( 'Four', 'zoomy' ),
			],
			'default'  => '6',
			'required' => array(
				array( 'blog_layout', '=', array( 'grid' ) ),
			)
		),

		array(
			'title'         => esc_html__( 'Post title length', 'zoomy' ),
			'subtitle'      => esc_html__( 'Blog post title length in character', 'zoomy' ),
			'id'            => 'post_title_length',
			'type'          => 'slider',
			'default'       => 50,
			"min"           => 1,
			"step"          => 1,
			"max"           => 500,
			'display_value' => 'text',
		),

		array(
			'title'         => esc_html__( 'Post word excerpt', 'zoomy' ),
			'subtitle'      => esc_html__( 'If post excerpt empty, the excerpt content will take from the post content. Define here how much word you want to show along with the each posts in the blog page.', 'zoomy' ),
			'id'            => 'blog_excerpt',
			'type'          => 'slider',
			'default'       => 75,
			"min"           => 1,
			"step"          => 1,
			"max"           => 500,
			'display_value' => 'text',
			'required'      => array(
				array( 'blog_layout', '=', array( 'list' ) ),
			)
		),

		array(
			'title'    => esc_html__( 'Post meta', 'zoomy' ),
			'subtitle' => esc_html__( 'Show/hide post meta on blog archive page', 'zoomy' ),
			'id'       => 'is_post_meta',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
		),
		array(
			'title'    => esc_html__( 'Post date', 'zoomy' ),
			'id'       => 'is_post_date',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_post_meta', '=', 1 )
		),
		array(
			'title'    => esc_html__( 'Post category', 'zoomy' ),
			'id'       => 'is_post_cat',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_post_meta', '=', 1 )
		),
		array(
			'title'    => esc_html__( 'Author', 'zoomy' ),
			'id'       => 'is_post_author',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_post_meta', '=', 1 )
		),
	)
) );

/**
 * Post single
 */
Redux::set_section( 'zoomy_opt', array(
	'title'      => esc_html__( 'Blog single', 'zoomy' ),
	'id'         => 'blog_single_opt',
	'icon'       => '',
	'subsection' => true,
	'fields'     => array(

		array(
			'title'    => esc_html__( 'Post meta', 'zoomy' ),
			'subtitle' => esc_html__( 'Show/hide post meta on blog single page', 'zoomy' ),
			'id'       => 'is_single_post_meta',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
		),

		array(
			'title'    => esc_html__( 'Post Author', 'zoomy' ),
			'id'       => 'is_single_author',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_single_post_meta', '=', 1 )
		),

		array(
			'title'    => esc_html__( 'Post Date', 'zoomy' ),
			'id'       => 'is_single_post_date',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_single_post_meta', '=', 1 )
		),

		array(
			'title'    => esc_html__( 'Reading Time', 'zoomy' ),
			'id'       => 'is_single_post_reading_time',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_single_post_meta', '=', 1 )
		),

		array(
			'title'    => esc_html__( 'Comment Count', 'zoomy' ),
			'id'       => 'is_single_comment_meta',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_single_post_meta', '=', 1 )
		),

		array(
			'title'    => esc_html__( 'Social Share', 'zoomy' ),
			'id'       => 'is_social_share',
			'type'     => 'switch',
			'on'       => esc_html__( 'Show', 'zoomy' ),
			'off'      => esc_html__( 'Hide', 'zoomy' ),
			'default'  => '1',
			'required' => array( 'is_single_post_meta', '=', 1 )
		)

	)
) );
