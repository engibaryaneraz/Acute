<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/button/class-maritycore-button-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/button/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
