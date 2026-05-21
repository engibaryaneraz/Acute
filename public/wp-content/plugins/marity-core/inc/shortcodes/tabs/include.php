<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/tabs/class-maritycore-tab-shortcode.php';
include_once MARITY_CORE_SHORTCODES_PATH . '/tabs/class-maritycore-tab-child-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/tabs/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
