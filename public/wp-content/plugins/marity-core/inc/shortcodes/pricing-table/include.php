<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/pricing-table/class-maritycore-pricing-table-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/pricing-table/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
