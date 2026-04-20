<!-- slide-bar start -->
<aside class="slide-bar">
    <div class="close-mobile-menu d-flex justify-content-between align-items-center">
        <div class="mobile-logo">
            <?php Zoomy_helper()->hamburger_logo(); ?>
        </div>
        <a class="close-btn" href="javascript:void(0);"><i class="fas fa-times"></i></a>
    </div>
    <!-- side-mobile-menu start -->
    <nav class="side-mobile-menu">
	    <?php
	    if ( has_nav_menu( 'main_menu' ) ) {
		    wp_nav_menu( array(
			    'menu'           => '',
			    'theme_location' => 'main_menu',
			    'container'      => null,
			    'menu_class'     => "",
			    'menu_id'        => 'mobile-menu-active',
			    'walker'         => new Zoomy_Mobile_Nav_Walker(),
			    'depth'          => 3
		    ) );
	    }
	    ?>
    </nav>
    <!-- side-mobile-menu end -->
</aside>
<div class="body-overlay"></div>
<!-- slide-bar end -->