<?php

include_once MARITY_CORE_CPT_PATH . '/team/helper.php';

foreach ( glob( MARITY_CORE_CPT_PATH . '/team/dashboard/admin/*.php' ) as $module ) {
	include_once $module;
}

foreach ( glob( MARITY_CORE_CPT_PATH . '/team/dashboard/meta-box/*.php' ) as $module ) {
	include_once $module;
}
