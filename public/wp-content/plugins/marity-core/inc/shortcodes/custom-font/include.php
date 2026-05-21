<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/custom-font/class-maritycore-custom-font-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/custom-font/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
