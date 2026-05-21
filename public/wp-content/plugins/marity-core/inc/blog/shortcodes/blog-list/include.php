<?php

include_once MARITY_CORE_INC_PATH . '/blog/shortcodes/blog-list/background-custom-fields.php';
include_once MARITY_CORE_INC_PATH . '/blog/shortcodes/blog-list/class-maritycore-blog-list-shortcode.php';

foreach ( glob( MARITY_CORE_INC_PATH . '/blog/shortcodes/blog-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
