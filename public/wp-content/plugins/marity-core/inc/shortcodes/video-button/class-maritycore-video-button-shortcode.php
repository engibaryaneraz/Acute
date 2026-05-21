<?php

if ( ! function_exists( 'marity_core_add_video_button_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_video_button_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Video_Button_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_video_button_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Video_Button_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/video-button' );
			$this->set_base( 'marity_core_video_button' );
			$this->set_name( esc_html__( 'Video Button', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds video button element', 'marity-core' ) );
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
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'video_link',
					'title'      => esc_html__( 'Video Link', 'marity-core' ),
				)
			);
			$this->set_option(
				array(
					'field_type'  => 'image',
					'name'        => 'video_image',
					'title'       => esc_html__( 'Image', 'marity-core' ),
					'description' => esc_html__( 'Select image from media library', 'marity-core' ),
				)
			);
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'video_image_min_height',
                    'title'       => esc_html__( 'Minimal Image Height (px or %)', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'select',
                    'name'       => 'button_position',
                    'title'      => esc_html__( 'Button Position', 'marity-core' ),
                    'options'    => array(
                        ''          => esc_html__( 'Default', 'marity-core' ),
                        'in-corner' => esc_html__( 'In Corner', 'marity-core' ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'text',
                    'name'          => 'button_text',
                    'title'         => esc_html__( 'Button Text', 'marity-core' ),
                    'default_value' => esc_html__( 'Play Video', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'textarea',
                    'name'          => 'text',
                    'title'         => esc_html__( 'Text', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'color',
                    'name'       => 'text_color',
                    'title'      => esc_html__( 'Text Color', 'marity-core' ),
                    'group'      => esc_html__( 'Text Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'line_break_positions',
                    'title'       => esc_html__( 'Positions of Line Break', 'marity-core' ),
                    'description' => esc_html__( 'Enter the positions of the words after which you would like to create a line break. Separate the positions with commas (e.g. if you would like the first, third, and fourth word to have a line break, you would enter "1,3,4")', 'marity-core' ),
                    'group'       => esc_html__( 'Text Style', 'marity-core' ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'disable_title_break_words',
                    'title'         => esc_html__( 'Disable Text Line Break', 'marity-core' ),
                    'description'   => esc_html__( 'Enabling this option will disable text line breaks for screen size 1024 and lower', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'no_yes', false ),
                    'default_value' => 'no',
                    'group'         => esc_html__( 'Text Style', 'marity-core' ),
                )
            );
			$this->set_option(
				array(
					'field_type' => 'color',
					'name'       => 'play_button_color',
					'title'      => esc_html__( 'Play Button Color', 'marity-core' ),
					'group'      => esc_html__( 'Button Style', 'marity-core' ),
				)
			);
		}

		public static function call_shortcode( $params ) {
			$html = qode_framework_call_shortcode( 'marity_core_video_button', $params );
			$html = str_replace( "\n", '', $html );

			return $html;
		}

		public function load_assets() {
			wp_enqueue_style( 'magnific-popup' );
			wp_enqueue_script( 'jquery-magnific-popup' );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['holder_classes']     = $this->get_holder_classes( $atts );
            $atts['text']               = $this->get_modified_text( $atts );
            $atts['text_styles']        = $this->get_text_styles( $atts );
            $atts['image_styles']       = $this->get_image_styles( $atts );
			$atts['play_button_styles'] = $this->get_play_button_styles( $atts );

			return marity_core_get_template_part( 'shortcodes/video-button', 'templates/video-button', '', $atts );
		}

		private function get_holder_classes( $atts ) {
			$holder_classes = $this->init_holder_classes();

			$holder_classes[] = 'qodef-video-button';
			$holder_classes[] = ! empty( $atts['video_image'] ) ? 'qodef--has-img' : '';
            $holder_classes[] = ! empty( $atts['button_position'] ) ? 'qodef-btn-position--' . $atts['button_position'] : '';
            $holder_classes[] = 'yes' === $atts['disable_title_break_words'] ? 'qodef-title-break--disabled' : '';

			return implode( ' ', $holder_classes );
		}

        private function get_modified_text( $atts ) {
            $title = $atts['text'];

            if ( ! empty( $title ) && ! empty( $atts['line_break_positions'] ) ) {
                $split_title          = explode( ' ', $title );
                $line_break_positions = explode( ',', str_replace( ' ', '', $atts['line_break_positions'] ) );

                foreach ( $line_break_positions as $position ) {
                    $position = intval( $position );
                    if ( isset( $split_title[ $position - 1 ] ) && ! empty( $split_title[ $position - 1 ] ) ) {
                        $split_title[ $position - 1 ] = $split_title[ $position - 1 ] . '<br />';
                    }
                }

                $title = implode( ' ', $split_title );
            }

            return $title;
        }

        private function get_image_styles( $atts ) {
            $styles = array();

            if ( '' !== $atts['video_image_min_height'] ) {
                if ( qode_framework_string_ends_with_space_units( $atts['video_image_min_height'] ) ) {
                    $styles[] = 'min-height: ' . $atts['video_image_min_height'];
                } else {
                    $styles[] = 'min-height: ' . intval( $atts['video_image_min_height'] ) . 'px';
                }

                $styles[] = 'object-fit: cover';
            }

            if ( count( $styles ) ) {
                return 'style=' . implode( '; ', $styles );
            }

            return '';
        }

		private function get_play_button_styles( $atts ) {
			$styles = array();

			if ( ! empty( $atts['play_button_color'] ) ) {
				$styles[] = 'color: ' . $atts['play_button_color'];
			}

			return implode( ';', $styles );
		}

        private function get_text_styles( $atts ) {
            $styles = array();

            if ( ! empty( $atts['text_color'] ) ) {
                $styles[] = 'color: ' . $atts['text_color'];
            }

            return implode( ';', $styles );
        }
	}
}
