<?php

include_once MARITY_CORE_CPT_PATH . '/team/shortcodes/team-list/class-maritycore-team-list-shortcode.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/team/shortcodes/team-list/variations/*/include.php' ) as $variation ) {
	include_once $variation;
}
