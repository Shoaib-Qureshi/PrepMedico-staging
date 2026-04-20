<?php

// Navbar styling
/**
 * Main Menu styling
 */
Redux::set_section( 'zoomy_opt', array(
    'title'            => esc_html__( 'Menu', 'zoomy' ),
    'id'               => 'menu_opt',
    'icon'             => 'el el-lines',
    'fields'           => array(

        // Noraml menu settings section
        array(
            'id'        => 'normal_menu_start',
            'type'      => 'section',
            'title'     => esc_html__( 'Normal menu colors', 'zoomy' ),
            'subtitle'  => esc_html__( 'The following settings will only apply on the normal header mode..', 'zoomy' ),
            'indent'    => true
        ),

        array(
            'title'         => esc_html__( 'Item Color', 'zoomy' ),
            'subtitle'      => esc_html__( 'This is the menu item font color.', 'zoomy' ),
            'id'            => 'menu_normal_font_color',
            'type'          => 'color',
            'output'        => array (
                'color'      => '.navbar-nav .nav-item .nav-link',
            )
        ),

        array(
            'title'     => esc_html__( 'Item Hover Color', 'zoomy' ),
            'subtitle'  => esc_html__( 'Menu item\'s font color on hover stats.', 'zoomy' ),
            'id'        => 'menu_normal_hover_font_color',
            'output'    => array(
                'color'             => '.navbar-nav .nav-item:hover .nav-link',
            ),
            'type'      => 'color',
        ),

        array(
            'title'     => esc_html__( 'Item Active Color', 'zoomy' ),
            'subtitle'  => esc_html__( 'Menu item\'s font color on active stats.', 'zoomy' ),
            'id'        => 'menu_normal_item_active_color',
            'output'    => array(
                'color' => '.navbar-nav .nav-item.current-menu-item .nav-link, .navbar-nav .nav-item.current-menu-ancestor > a',
            ),
            'type'      => 'color',
        ),

        array(
            'id'     => 'normal_menu_end',
            'type'   => 'section',
            'indent' => false,
        ),

        // Dropdown menu settings section
        array(
            'id'        => 'dropdown_menu_start',
            'type'      => 'section',
            'title'     => esc_html__( 'Dropdown menu colors', 'zoomy' ),
            'subtitle'  => esc_html__( 'The following settings will only apply on the dropdown header mode..', 'zoomy' ),
            'indent'    => true
        ),

        array(
            'title'         => esc_html__( 'Menu Color', 'zoomy' ),
            'id'            => 'dropdown_menu_font_color',
            'output'        => array (
                'color'     => '.navbar .dropdown-menu .dropdown-item',
            ),
            'type'          => 'color',
        ),

        array(
            'title'     => esc_html__( 'Hover Color', 'zoomy' ),
            'id'        => 'dropdown_menu_hover_font_color',
            'output'    => array(
                'color' => '.navbar .dropdown-menu .nav-item:hover .dropdown-item',
            ),
            'type'      => 'color',
        ),

        array(
            'title'     => esc_html__( 'Active Color', 'zoomy' ),
            'id'        => 'dropdown_menu_active_font_color',
            'output'    => array(
                'color' => '.navbar .dropdown-menu .nav-item.current-menu-item .dropdown-item, .navbar-nav .dropdown-menu .nav-item.current-menu-ancestor > .dropdown-item',
            ),
            'type'      => 'color',
        ),

        array(
            'title'     => esc_html__( 'Background Color', 'zoomy' ),
            'id'        => 'dropdown_menu_bg_color',
            'output'    => array(
                'background-color' => '.navbar .dropdown-menu .dropdown-item:hover',
            ),
            'type'      => 'color'
        ),

        array(
            'id'     => 'dropdown_menu_end',
            'type'   => 'section',
            'indent' => false,
        ),

        // Menu item padding and margin options
        array(
            'title'     => esc_html__( 'Menu item padding', 'zoomy' ),
            'subtitle'  => esc_html__( 'Padding around menu item. Default is 37px 0px 37px 0px. You can reduce the top and bottom padding to make the menu bar height smaller.', 'zoomy' ),
            'id'        => 'menu_item_padding',
            'type'      => 'spacing',
            'output'    => array( '.menu > .nav-item > .nav-link' ),
            'mode'      => 'padding',
            'units'     => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
            'units_extended' => 'true',
        ),

        array(
            'title'     => esc_html__( 'Menu item margin', 'zoomy' ),
            'subtitle'  => esc_html__( 'Margin around menu item.', 'zoomy' ),
            'id'        => 'menu_item_margin',
            'type'      => 'spacing',
            'output'    => array( '.menu > .nav-item' ),
            'mode'      => 'margin',
            'units'     => array( 'em', 'px', '%' ),      // You can specify a unit value. Possible: px, em, %
            'units_extended' => 'true',
        )
    )
));