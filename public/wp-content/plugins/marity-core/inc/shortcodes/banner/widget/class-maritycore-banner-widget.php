<?php

if ( ! function_exists( 'marity_core_add_banner_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function marity_core_add_banner_widget( $widgets ) {
		$widgets[] = 'MarityCore_Banner_Widget';

		return $widgets;
	}

	add_filter( 'marity_core_filter_register_widgets', 'marity_core_add_banner_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class MarityCore_Banner_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'marity_core_banner',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'marity_core_banner' );
				$this->set_name( esc_html__( 'Marity Banner', 'marity-core' ) );
				$this->set_description( esc_html__( 'Add a banner element into widget areas', 'marity-core' ) );
			}
		}

		public function render( $atts ) {
			echo MarityCore_Banner_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
