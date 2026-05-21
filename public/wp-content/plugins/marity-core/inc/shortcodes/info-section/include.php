<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/info-section/class-maritycore-info-section-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/info-section/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
