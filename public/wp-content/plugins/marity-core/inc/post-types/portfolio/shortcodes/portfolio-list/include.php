<?php

include_once MARITY_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/helper.php';
include_once MARITY_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/class-maritycore-portfolio-list-shortcode.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/portfolio/shortcodes/portfolio-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
