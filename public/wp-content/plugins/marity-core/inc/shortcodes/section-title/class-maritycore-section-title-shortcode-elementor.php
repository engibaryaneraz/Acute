<?php

class MarityCore_Section_Title_Shortcode_Elementor extends MarityCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'marity_core_section_title' );

		parent::__construct( $data, $args );
	}
}

marity_core_register_new_elementor_widget( new MarityCore_Section_Title_Shortcode_Elementor() );
