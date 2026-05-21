<?php

include_once MARITY_CORE_CPT_PATH . '/clients/helper.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/clients/dashboard/meta-box/*.php' ) as $module ) {
	include_once $module;
}
