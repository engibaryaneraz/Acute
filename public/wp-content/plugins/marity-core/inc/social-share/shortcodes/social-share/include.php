<?php

include_once MARITY_CORE_INC_PATH . '/social-share/shortcodes/social-share/class-maritycore-social-share-shortcode.php';

foreach ( glob( MARITY_CORE_INC_PATH . '/social-share/shortcodes/social-share/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
