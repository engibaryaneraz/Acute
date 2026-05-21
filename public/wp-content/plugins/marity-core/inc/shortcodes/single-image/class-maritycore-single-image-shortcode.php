<?php

if ( ! function_exists( 'marity_core_add_single_image_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param $shortcodes array
	 *
	 * @return array
	 */
	function marity_core_add_single_image_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Single_Image_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_single_image_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Single_Image_Shortcode extends MarityCore_Shortcode {

		public function __construct() {
			$this->set_layouts( apply_filters( 'marity_core_filter_single_image_layouts', array() ) );
			$this->set_extra_options( apply_filters( 'marity_core_filter_single_image_extra_options', array() ) );

			parent::__construct();
		}

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/single-image' );
			$this->set_base( 'marity_core_single_image' );
			$this->set_name( esc_html__( 'Single Image', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds image element', 'marity-core' ) );
			$this->set_scripts(
				array(
					'jquery-magnific-popup' => array(
						'registered' => true,
					),
				)
			);
			$this->set_necessary_styles(
				array(
					'magnific-popup' => array(
						'registered' => true,
					),
				)
			);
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
					'name'       => 'image',
					'title'      => esc_html__( 'Image', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'retina_scaling',
					'title'         => esc_html__( 'Enable Retina Scaling', 'marity-core' ),
					'description'   => esc_html__( 'Image uploaded should be two times the height.', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'yes_no' ),
					'default_value' => '',
				)
			);
            $this->set_option(
                array(
                    'field_type'  => 'select',
                    'name'        => 'image_alignment',
                    'title'       => esc_html__( 'Image Alignment', 'marity-core' ),
                    'description' => esc_html__( 'Choose image alignment (default is left).', 'marity-core' ),
                    'options'     => array(
                        ''       => esc_html__( 'Default', 'marity-core' ),
                        'center' => esc_html__( 'Center', 'marity-core' ),
                        'right'  => esc_html__( 'Right', 'marity-core' ),
                    ),
                )
            );
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'images_proportion',
					'default_value' => 'full',
					'title'         => esc_html__( 'Image Proportions', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'list_image_dimension', false ),
					'dependency'    => array(
						'hide' => array(
							'retina_scaling' => array(
								'values'        => 'yes',
								'default_value' => '',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'custom_image_width',
					'title'       => esc_html__( 'Custom Image Width', 'marity-core' ),
					'description' => esc_html__( 'Enter image width in px', 'marity-core' ),
					'dependency'  => array(
						'show' => array(
							'images_proportion' => array(
								'values'        => 'custom',
								'default_value' => 'full',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'text',
					'name'        => 'custom_image_height',
					'title'       => esc_html__( 'Custom Image Height', 'marity-core' ),
					'description' => esc_html__( 'Enter image height in px', 'marity-core' ),
					'dependency'  => array(
						'show' => array(
							'images_proportion' => array(
								'values'        => 'custom',
								'default_value' => 'full',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'select',
					'name'       => 'image_action',
					'title'      => esc_html__( 'Image Action', 'marity-core' ),
					'options'    => array(
						''            => esc_html__( 'No Action', 'marity-core' ),
						'open-popup'  => esc_html__( 'Open Popup', 'marity-core' ),
						'custom-link' => esc_html__( 'Custom Link', 'marity-core' ),
					),
				)
			);
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'link',
					'title'      => esc_html__( 'Custom Link', 'marity-core' ),
					'dependency' => array(
						'show' => array(
							'image_action' => array(
								'values'        => array( 'custom-link' ),
								'default_value' => '',
							),
						),
					),
				)
			);
			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'target',
					'title'         => esc_html__( 'Custom Link Target', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
					'default_value' => '_self',
					'dependency'    => array(
						'show' => array(
							'image_action' => array(
								'values'        => 'custom-link',
								'default_value' => '',
							),
						),
					),
				)
			);

			$this->set_option(
				array(
					'field_type'    => 'select',
					'name'          => 'parallax_item',
					'title'         => esc_html__( 'Enable Parallax Item', 'marity-core' ),
					'options'       => marity_core_get_select_type_options_pool( 'yes_no' ),
					'default_value' => '',
				)
			);

            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'morph_mask',
                    'title'         => esc_html__( 'Enable Morph Mask', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', 'false' ),
                    'default_value' => '',
                )
            );

            $this->set_option(
                array (
                    'field_type'  => 'select',
                    'name'        => 'morph_shape',
                    'title'       => esc_html__( 'Morph Shape', 'marity-core' ),
                    'description' => esc_html__( 'Choose Shape for Morph Mask', 'marity-core' ),
                    'options'     => array(
                        'type-1' => esc_html__( 'Type 1', 'marity-core' ),
                        'type-2' => esc_html__( 'Type 2', 'marity-core' ),
                        'type-3' => esc_html__( 'Type 3', 'marity-core' ),
                    ),
                    'default_value' => 'type-1',
                    'dependency'    => array(
                        'show' => array(
                            'morph_mask' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );

            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'morph_shape_scale_x',
                    'title'      => esc_html__( 'Morph Shape Scale X', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'morph_mask' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );

            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'morph_shape_position_x',
                    'title'      => esc_html__( 'Morph Shape Position X in %', 'marity-core' ),
                    'dependency'    => array(
                        'show' => array(
                            'morph_mask' => array(
                                'values'        => 'yes',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );

			$this->map_extra_options();
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_single_image', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {

			if ( isset( $atts['image_action'] ) && 'open-popup' === $atts['image_action'] ) {
				wp_enqueue_style( 'magnific-popup' );
				wp_enqueue_script( 'jquery-magnific-popup' );
			}
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes'] = $this->get_holder_classes( $atts );
            $atts['morph_classes'] = $this->get_morph_holder_classes($atts);
            $atts['morph_shape'] = $this->generate_morph_shape($atts);
            $atts['morph_shape_styles'] = $this->get_morph_holder_styles($atts);

			return marity_core_get_template_part( 'shortcodes/single-image', 'variations/' . $atts['layout'] . '/templates/' . $atts['layout'], '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-single-image';
			$holder_classes[] = ! empty( $atts['layout'] ) ? 'qodef-layout--' . $atts['layout'] : '';
			$holder_classes[] = ! empty( $atts['image_alignment'] ) ? 'qodef-image-align--' . $atts['image_alignment'] : '';
			$holder_classes[] = ! empty( $atts['parallax_item'] ) && ( 'yes' === $atts['parallax_item'] ) ? 'qodef-parallax-item' : '';
            $holder_classes[] = ( 'yes' ===  $atts['morph_mask'] ) ? 'qodef--morph-mask': '';
			$holder_classes[] = ( 'yes' === $atts['retina_scaling'] ) ? 'qodef--retina' : '';

			return implode( ' ', $holder_classes );
		}

        public function generate_morph_shape($atts) {
            $shape_type = $atts['morph_shape'];

            if ( ! empty( $shape_type ) ) {
                switch ( $shape_type ) {
                    case 'type-1':
                        return marity_core_get_svg_icon('clip-morph-shape-1');
                        break;
                    case 'type-2':
                        return marity_core_get_svg_icon('clip-morph-shape-2');
                        break;
                    case 'type-3':
                        return marity_core_get_svg_icon('clip-morph-shape-3');
                        break;
                }
            } else {
                $shape_type = '';
            }

            return $shape_type;
        }

        public function get_morph_holder_classes($atts) {
            $holder_classes = array();

            $holder_classes[] = 'qodef-svg-morph-holder';

            $shape_type = $atts['morph_shape'];

            if ( ! empty( $shape_type ) ) {
                switch ( $shape_type ) {
                    case 'type-1':
                        $holder_classes[] = 'qodef-type-1';
                        break;
                    case 'type-2':
                        $holder_classes[] = 'qodef-type-2';
                        break;
                    case 'type-3':
                        $holder_classes[] = 'qodef-type-3';
                        break;
                }
            }

            return implode( ' ', $holder_classes );
        }

        public function get_morph_holder_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['morph_shape_position_x'] ) {
                $styles[] = '--qodef--morph-shape-position-x: ' . floatval( $atts['morph_shape_position_x'] ) . '%';
            }

            if ( '' !== $atts['morph_shape_scale_x'] ) {
                $styles[] = '--qodef--morph-shape-scale-x: ' . floatval( $atts['morph_shape_scale_x'] );
            }

            return $styles;
        }
	}
}
