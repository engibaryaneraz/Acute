<?php

include_once MARITY_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-list/class-maritycore-product-list-shortcode.php';

foreach ( glob( MARITY_CORE_PLUGINS_PATH . '/woocommerce/shortcodes/product-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
