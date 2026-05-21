<?php

if ( ! function_exists( 'marity_core_add_separator_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function marity_core_add_separator_widget( $widgets ) {
		$widgets[] = 'MarityCore_Separator_Widget';

		return $widgets;
	}

	add_filter( 'marity_core_filter_register_widgets', 'marity_core_add_separator_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class MarityCore_Separator_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'marity_core_separator',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'marity_core_separator' );
				$this->set_name( esc_html__( 'Marity Separator', 'marity-core' ) );
				$this->set_description( esc_html__( 'Add a separator element into widget areas', 'marity-core' ) );
			}
		}

		public function render( $atts ) {
			echo MarityCore_Separator_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
