<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/icon-with-text/class-maritycore-icon-with-text-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/icon-with-text/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
