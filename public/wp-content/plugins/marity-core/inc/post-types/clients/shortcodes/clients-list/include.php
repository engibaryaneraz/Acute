<?php

include_once MARITY_CORE_CPT_PATH . '/clients/shortcodes/clients-list/class-maritycore-clients-list-shortcode.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/clients/shortcodes/clients-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
