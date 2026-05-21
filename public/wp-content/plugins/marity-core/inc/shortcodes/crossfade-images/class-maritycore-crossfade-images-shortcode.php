<?php

if ( ! function_exists( 'marity_core_add_crossfade_images_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_crossfade_images_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Crossfade_Images_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_crossfade_images_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Crossfade_Images_Shortcode extends MarityCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'marity_core_filter_crossfade_images_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'marity_core_filter_crossfade_images_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/crossfade-images' );
			$this->set_base( 'marity_core_crossfade_images' );
			$this->set_name( esc_html__( 'Crossfade Images', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds crossfade images element', 'marity-core' ) );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'custom_class',
					'title'      => esc_html__( 'Custom Class', 'marity-core' ),
				)
			);

			$options_map = marity_core_get_variations_options_map( $this->get_layouts() );

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'layout',
					'title'         => esc_html__( 'Layout', 'marity-core' ),
					'options'       => $this->get_layouts(),
					'default_value' => $options_map['default_value'],
					'visibility'    => array( 'map_for_page_builder' => $options_map['visibility'] ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'image',
					'name'       => 'initial_image',
					'title'      => esc_html__( 'Initial Image', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type' => 'image',
                    'name'       => 'hover_image',
                    'title'      => esc_html__( 'Hover Image', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'link',
					'title'      => esc_html__( 'Custom Link', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Custom Link Target', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'title',
					'title'         => esc_html__( 'Title', 'marity-core' ),
					'default_value' => esc_html__( 'Title Text', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'title_tag',
					'title'         => esc_html__( 'Title Tag', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'title_tag' ),
					'default_value' => 'p',
					'group'         => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'title_color',
					'title'      => esc_html__( 'Title Color', 'marity-core' ),
					'group'      => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'title_margin_top',
					'title'      => esc_html__( 'Title Margin Top', 'marity-core' ),
					'group'      => esc_html__( 'Title Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'text',
					'name'          => 'supertitle',
					'title'         => esc_html__( 'Supertitle', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'supertitle_color',
					'title'      => esc_html__( 'Supertitle Color', 'marity-core' ),
					'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'supertitle_margin_top',
					'title'      => esc_html__( 'Supertitle Margin Top', 'marity-core' ),
					'group'      => esc_html__( 'Supertitle Style', 'marity-core' ),
				)
			);
			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_crossfade_images', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			$atts = $this->get_atts();

			if ( isset( $atts['image_action'] ) && 'open-popup' === $atts['image_action'] ) {
				wp_enqueue_style( 'magnific-popup' );
				wp_enqueue_script( 'jquery-magnific-popup' );
			}
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']    = $this->get_holder_classes( $atts );
			$atts['title_styles']      = $this->get_title_styles( $atts );
			$atts['supertitle_styles'] = $this->get_supertitle_styles( $atts );

			return marity_core_get_template_part( 'shortcodes/crossfade-images', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-crossfade-images';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';

			return implode( ' ', $holder_classes );
		}

		private function get_title_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['title_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['title_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['title_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['title_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['title_color'] ) ) {
				$styles[] = 'color: ' . $atts['title_color'];
			}

			return $styles;
		}

		private function get_supertitle_styles( $atts ) {
			$styles = array();

			if ( '' !== $atts['supertitle_margin_top'] ) {
				if ( qode_framework_string_ends_with_space_units( $atts['supertitle_margin_top'] ) ) {
					$styles[] = 'margin-top: ' . $atts['supertitle_margin_top'];
				} else {
					$styles[] = 'margin-top: ' . intval( $atts['supertitle_margin_top'] ) . 'px';
				}
			}

			if ( ! empty( $atts['supertitle_color'] ) ) {
				$styles[] = 'color: ' . $atts['supertitle_color'];
			}

			return $styles;
		}
	}
}
