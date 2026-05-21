<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/banner/class-maritycore-banner-shortcode.php';

foreach ( glob( MARITY_CORE_INC_PATH . '/shortcodes/banner/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
