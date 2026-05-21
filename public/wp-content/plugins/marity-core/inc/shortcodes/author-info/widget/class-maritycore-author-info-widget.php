<?php

if ( ! function_exists( 'marity_core_add_author_info_widget' ) ) {
	/**
	 * Function that add widget into widgets list for registration
	 *
	 * @param array $widgets
	 *
	 * @return array
	 */
	function marity_core_add_author_info_widget( $widgets ) {
		$widgets[] = 'MarityCore_Author_Info_Widget';

		return $widgets;
	}

	add_filter( 'marity_core_filter_register_widgets', 'marity_core_add_author_info_widget' );
}

if ( class_exists( 'QodeFrameworkWidget' ) ) {
	class MarityCore_Author_Info_Widget extends QodeFrameworkWidget {

		public function map_widget() {
			$widget_mapped = $this->import_shortcode_options(
				array(
					'shortcode_base' => 'marity_core_author_info',
				)
			);

			if ( $widget_mapped ) {
				$this->set_base( 'marity_core_author_info' );
				$this->set_name( esc_html__( 'Marity Author Info', 'marity-core' ) );
				$this->set_description( esc_html__( 'Add a author info element into widget areas', 'marity-core' ) );
			}
		}

		public function render( $atts ) {
			echo MarityCore_Author_Info_Shortcode::call_shortcode( $atts ); // XSS OK
		}
	}
}
