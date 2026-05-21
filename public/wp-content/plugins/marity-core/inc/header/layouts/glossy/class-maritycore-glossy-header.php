<?php

class MarityCore_Glossy_Header extends MarityCore_Header {
	private static $instance;

	public function __construct() {
		$this->set_layout( 'glossy' );
        $this->set_search_layout( 'standard' );
		$this->default_header_height = 110;

		parent::__construct();
	}

	/**
	 * @return MarityCore_Glossy_Header
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}
}
