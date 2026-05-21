<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/opportunities-list/class-maritycore-opportunities-list-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/opportunities-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
