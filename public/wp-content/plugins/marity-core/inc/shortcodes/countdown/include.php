<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/countdown/class-maritycore-countdown-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/countdown/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
