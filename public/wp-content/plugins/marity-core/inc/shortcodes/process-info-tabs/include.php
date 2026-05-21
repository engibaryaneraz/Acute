<?php

include_once MARITY_CORE_SHORTCODES_PATH . '/process-info-tabs/class-maritycore-process-info-tabs-shortcode.php';

foreach ( glob( MARITY_CORE_SHORTCODES_PATH . '/process-info-tabs/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
