<?php

include_once MARITY_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-list/class-maritycore-testimonials-list-shortcode.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/testimonials/shortcodes/testimonials-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
