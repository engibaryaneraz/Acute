<?php

include_once MARITY_CORE_CPT_PATH . '/masonry-gallery/shortcodes/masonry-gallery-list/class-maritycore-masonry-gallery-list-shortcode.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/masonry-gallery/shortcodes/masonry-gallery-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
