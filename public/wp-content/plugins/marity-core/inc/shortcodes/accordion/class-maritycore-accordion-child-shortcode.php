<?php

if ( ! function_exists( 'marity_core_add_accordion_child_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_accordion_child_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Accordion_Child_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_accordion_child_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Accordion_Child_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/accordion' );
			$this->set_base( 'marity_core_accordion_child' );
			$this->set_name( esc_html__( 'Accordion Child', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds accordion child to accordion holder', 'marity-core' ) );
			$this->set_is_child_shortcode( true );
			$this->set_parent_elements(
				array(
					'marity_core_accordion',
				)
			);
			$this->set_is_parent_shortcode( true );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'title',
					'title'      => esc_html__( 'Title', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'h6',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'marity-core' ),
					'default_value' => '',
					'visibility'    => array( 'map_for_page_builder' => false ),
				)
			);
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts            = $this->get_atts();
			$atts['content'] = $content;

			return marity_core_get_template_part( 'shortcodes/accordion', 'variations/' . $atts['layout'] . '/templates/child', '', $atts );
		}
	}
}
