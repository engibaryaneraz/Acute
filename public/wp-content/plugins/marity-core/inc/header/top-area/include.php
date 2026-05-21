<?php

include_once MARITY_CORE_INC_PATH . '/header/top-area/class-maritycore-top-area.php';
include_once MARITY_CORE_INC_PATH . '/header/top-area/helper.php';

foreach ( glob( MARITY_CORE_INC_PATH . '/header/top-area/dashboard/*/*.php' ) as $dashboard ) {
	include_once $dashboard;
}
