<div id="qodef-fullscreen-area">
    <?php if ( $fullscreen_menu_in_grid ) { ?>
    <div class="qodef-content-grid">
        <?php } else { ?>
        <div class="qodef-content-full-width">
    <?php } ?>

		<div id="qodef-fullscreen-area-inner">
			<?php if ( has_nav_menu( 'fullscreen-menu-navigation' ) ) { ?>
                <div class="qodef-fullscreen-menu-gradient-holder qodef-bottom">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1050.598" height="1022.75" viewBox="0 0 1050.598 1022.75"><g opacity=".5" fill="currentColor"><path opacity=".5" d="M418.18 336.389c148.112 0 268.18 120.068 268.18 268.18s-120.068 268.18-268.18 268.18S150 752.681 150 604.569s120.068-268.18 268.18-268.18Z"/><path opacity=".5" d="M696.91730419 353.67930419c29.6461589 29.6461589 21.79585942 85.56274895-17.53412686 124.89273522s-95.2451621 47.18028577-124.89202812 17.53341975-21.79585942-85.56274895 17.53341975-124.89202812 95.24657632-47.18028576 124.89273523-17.53412685Z"/></g></svg>
                </div>
                <div class="qodef-fullscreen-menu-gradient-holder qodef-right">
                    <svg xmlns="http://www.w3.org/2000/svg" width="1050.598" height="1022.75" viewBox="0 0 1050.598 1022.75"><g opacity=".5" fill="currentColor"><path opacity=".5" d="M418.18 336.389c148.112 0 268.18 120.068 268.18 268.18s-120.068 268.18-268.18 268.18S150 752.681 150 604.569s120.068-268.18 268.18-268.18Z"/><path opacity=".5" d="M696.91730419 353.67930419c29.6461589 29.6461589 21.79585942 85.56274895-17.53412686 124.89273522s-95.2451621 47.18028577-124.89202812 17.53341975-21.79585942-85.56274895 17.53341975-124.89202812 95.24657632-47.18028576 124.89273523-17.53412685Z"/></g></svg>
                </div>
				<nav class="qodef-fullscreen-menu" role="navigation" aria-label="<?php esc_attr_e( 'Full Screen Menu', 'marity-core' ); ?>">
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'fullscreen-menu-navigation',
							'container'      => '',
                            'link_before'    => '<span class="qodef-menu-item-text"><span>',
							'link_after'     => '</span></span>',
							'walker'         => new MarityCoreRootMainMenuWalker(),
						)
					);
					?>
				</nav>
			<?php } ?>
            <?php
            // include widget area two
            marity_core_get_header_widget_area( 'two' );
            ?>
		</div>

    <?php if ( $fullscreen_menu_in_grid ) { ?>
    </div>
    <?php } else { ?>
    </div>
    <?php } ?>
</div>
