<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/info-location/class-maritycore-info-location-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/info-location/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
