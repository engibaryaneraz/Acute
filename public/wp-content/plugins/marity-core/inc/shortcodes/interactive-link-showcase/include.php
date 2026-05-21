<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/interactive-link-showcase/class-maritycore-interactive-link-showcase-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/interactive-link-showcase/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
