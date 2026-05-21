<?php

class MarityCore_Instagram_List_Shortcode_Elementor extends MarityCore_Elementor_Widget_Base {

	public function __construct( array $data = [], $args = null ) {
		$this->set_shortcode_slug( 'marity_core_instagram_list' );

		parent::__construct( $data, $args );
	}
}

if ( qode_framework_is_installed( 'instagram' ) ) {
	marity_core_register_new_elementor_widget( new MarityCore_Instagram_List_Shortcode_Elementor() );
}
