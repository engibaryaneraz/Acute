<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/crossfade-images/class-maritycore-crossfade-images-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/crossfade-images/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
