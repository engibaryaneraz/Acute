<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/counter/class-maritycore-counter-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/counter/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
