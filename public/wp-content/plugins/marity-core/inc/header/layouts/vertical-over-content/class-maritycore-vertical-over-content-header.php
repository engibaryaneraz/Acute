<?php

class MarityCore_Vertical_Over_Content_Header extends MarityCore_Header {
	private static $instance;

	public function __construct() {
		$this->set_layout( 'vertical-over-content' );
		$this->set_overriding_whole_header( true );

        $this->set_search_layout( 'standard' );
        $this->default_header_height = 112;

		parent::__construct();
	}

	/**
	 * @return MarityCore_Vertical_Over_Content_Header
	 */
	public static function get_instance() {
		if ( is_null( self::$instance ) ) {
			self::$instance = new self();
		}

		return self::$instance;
	}

	public function enqueue_additional_assets() {
		wp_enqueue_style( 'perfect-scrollbar', MARITY_CORE_URL_PATH . 'assets/plugins/perfect-scrollbar/perfect-scrollbar.css', array() );
		wp_enqueue_script( 'perfect-scrollbar', MARITY_CORE_URL_PATH . 'assets/plugins/perfect-scrollbar/perfect-scrollbar.jquery.min.js', array( 'jquery' ), false, true );
	}

	public function set_nav_menu_header_selector( $selector ) {
		return '.qodef-header--vertical-over-content .qodef-header-vertical-over-content-navigation';
	}

	public function set_nav_menu_narrow_header_selector( $selector ) {
		return '';
	}
}
