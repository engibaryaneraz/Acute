<?php

if ( ! function_exists( 'marity_core_add_button_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function marity_core_add_button_widget( $widgets ) {
		$widgets[] = 'MarityCore_Button_Widget';

		return $widgets;
	}

	add_filter( 'marity_core_filter_register_widgets', 'marity_core_add_button_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class MarityCore_Button_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'marity_core_button',
				)
			);
			if ( $widget_mapped ) {
				$this->set_base( 'marity_core_button' );
				$this->set_name( esc_html__( 'Marity Button', 'marity-core' ) );
				$this->set_description( esc_html__( 'Add a button element into widget areas', 'marity-core' ) );
			}
		}

		public function render( $atts ) {
			echo MarityCore_Button_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
