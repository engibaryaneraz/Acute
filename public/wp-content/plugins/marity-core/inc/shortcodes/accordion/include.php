<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/accordion/class-maritycore-accordion-shortcode.php';
include_once MARITY_CORE_SHORTCODES_PATH . '/accordion/class-maritycore-accordion-child-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/accordion/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
