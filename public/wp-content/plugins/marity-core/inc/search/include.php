<?php

include_once MARITY_CORE_INC_PATH . '/search/class-maritycore-search.php';
include_once MARITY_CORE_INC_PATH . '/search/helper.php';
include_once MARITY_CORE_INC_PATH . '/search/dashboard/admin/search-options.php';

foreach ( glob( MARITY_CORE_INC_PATH . '/search/layouts/*/include.php' ) as $layout ) {
	include_once $layout;
}
