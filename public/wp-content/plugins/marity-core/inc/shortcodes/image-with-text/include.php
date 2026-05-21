<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/image-with-text/class-maritycore-image-with-text-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/image-with-text/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
