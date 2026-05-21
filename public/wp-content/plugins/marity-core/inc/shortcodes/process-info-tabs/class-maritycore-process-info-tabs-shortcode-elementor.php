<?php

class MarityCore_Process_Info_Tabs_Shortcode_Elementor extends MarityCore_Elementor_Widget_Base {

	function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'marity_core_process_info_tabs' );

		parent::__construct( $data, $args );
	}
}

marity_core_register_new_elementor_widget( new MarityCore_Process_Info_Tabs_Shortcode_Elementor() );
