<?php

class MarityCore_Interactive_Link_Showcase_Shortcode_Elementor extends MarityCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'marity_core_interactive_link_showcase' );

		parent::__construct( $data, $args );
	}
}

marity_core_register_new_elementor_widget( new MarityCore_Interactive_Link_Showcase_Shortcode_Elementor() );
