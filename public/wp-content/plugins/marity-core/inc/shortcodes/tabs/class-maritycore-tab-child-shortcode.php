<?php

if ( ! function_exists( 'marity_core_add_tabs_child_shortcode' ) ) {
	/**
	 * Function that add shortcode into shortcodes list for registration
	 *
	 * @param array $shortcodes
	 *
	 * @return array
	 */
	function marity_core_add_tabs_child_shortcode( $shortcodes ) {
		$shortcodes[] = 'MarityCore_Tabs_Child_Shortcode';

		return $shortcodes;
	}

	add_filter( 'marity_core_filter_register_shortcodes', 'marity_core_add_tabs_child_shortcode' );
}

if ( class_exists( 'MarityCore_Shortcode' ) ) {
	class MarityCore_Tabs_Child_Shortcode extends MarityCore_Shortcode {

		public function map_shortcode() {
			$this->set_shortcode_path( MARITY_CORE_SHORTCODES_URL_PATH . '/tabs' );
			$this->set_base( 'marity_core_tabs_child' );
			$this->set_name( esc_html__( 'Tabs Child', 'marity-core' ) );
			$this->set_description( esc_html__( 'Shortcode that adds tab child to tabs holder', 'marity-core' ) );
			$this->set_is_child_shortcode( true );
			$this->set_parent_elements(
				array(
					'marity_core_tabs',
				)
			);
			$this->set_is_parent_shortcode( true );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'content_layout',
                    'title'         => esc_html__( 'Content Layout', 'marity-core' ),
                    'options'       => array(
                        ''       => esc_html__( 'Default', 'marity-core' ),
                        'career' => esc_html__( 'Career', 'marity-core' ),
                    ),
                    'default_value' => '',
                )
            );
			$this->set_option(
				array(
					'field_type' => 'text',
					'name'       => 'tab_title',
					'title'      => esc_html__( 'Title', 'marity-core' ),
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
            $this->set_option(
                array(
                    'field_type'  => 'text',
                    'name'        => 'tab_image_one',
                    'title'       => esc_html__( 'Image One URL', 'marity-core' ),
                    'description' => esc_html__( 'Provide image source link ( url path to image )', 'marity-core' ),
                    'dependency'  => array(
                        'hide' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_image_two',
                    'title'      => esc_html__( 'Image Two URL', 'marity-core' ),
                    'description' => esc_html__( 'Provide image source link ( url path to image )', 'marity-core' ),
                    'dependency'  => array(
                        'hide' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_button_text',
                    'title'      => esc_html__( 'Button Text', 'marity-core' ),
                    'dependency'  => array(
                        'hide' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_button_link',
                    'title'      => esc_html__( 'Button Link', 'marity-core' ),
                    'dependency'  => array(
                        'hide' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type'    => 'select',
                    'name'          => 'tab_button_target',
                    'title'         => esc_html__( 'Button Target', 'marity-core' ),
                    'options'       => marity_core_get_select_type_options_pool( 'link_target' ),
                    'default_value' => '_self',
                    'dependency'  => array(
                        'hide' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_1_title',
                    'title'      => esc_html__( 'Set 1 Title', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_1_position_1',
                    'title'      => esc_html__( 'Set 1 Position 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_1_button_link_1',
                    'title'      => esc_html__( 'Set 1 Button Link 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_1_position_2',
                    'title'      => esc_html__( 'Set 1 Position 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_1_button_link_2',
                    'title'      => esc_html__( 'Set 1 Button Link 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_1_position_3',
                    'title'      => esc_html__( 'Set 1 Position 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_1_button_link_3',
                    'title'      => esc_html__( 'Set 1 Button Link 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_1_position_4',
                    'title'      => esc_html__( 'Set 1 Position 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_1_button_link_4',
                    'title'      => esc_html__( 'Set 1 Button Link 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_2_title',
                    'title'      => esc_html__( 'Set 2 Title', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_2_position_1',
                    'title'      => esc_html__( 'Set 2 Position 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_2_button_link_1',
                    'title'      => esc_html__( 'Set 2 Button Link 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_2_position_2',
                    'title'      => esc_html__( 'Set 2 Position 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_2_button_link_2',
                    'title'      => esc_html__( 'Set 2 Button Link 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_2_position_3',
                    'title'      => esc_html__( 'Set 2 Position 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_2_button_link_3',
                    'title'      => esc_html__( 'Set 2 Button Link 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_2_position_4',
                    'title'      => esc_html__( 'Set 2 Position 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_2_button_link_4',
                    'title'      => esc_html__( 'Set 2 Button Link 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_3_title',
                    'title'      => esc_html__( 'Set 3 Title', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_3_position_1',
                    'title'      => esc_html__( 'Set 3 Position 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_3_button_link_1',
                    'title'      => esc_html__( 'Set 3 Button Link 1', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_3_position_2',
                    'title'      => esc_html__( 'Set 3 Position 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_3_button_link_2',
                    'title'      => esc_html__( 'Set 3 Button Link 2', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_3_position_3',
                    'title'      => esc_html__( 'Set 3 Position 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_3_button_link_3',
                    'title'      => esc_html__( 'Set 3 Button Link 3', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'textarea',
                    'name'       => 'tab_set_3_position_4',
                    'title'      => esc_html__( 'Set 3 Position 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
            $this->set_option(
                array(
                    'field_type' => 'text',
                    'name'       => 'tab_set_3_button_link_4',
                    'title'      => esc_html__( 'Set 3 Button Link 4', 'marity-core' ),
                    'dependency'  => array(
                        'show' => array(
                            'content_layout' => array(
                                'values'        => 'career',
                                'default_value' => '',
                            ),
                        ),
                    ),
                )
            );
		}

		public function render( $options, $content = null ) {
			parent::render( $options );
			$atts = $this->get_atts();

			$atts['tab_title'] = $atts['tab_title'] . '-' . rand( 0, 1000 );
			$atts['content']   = $content;

			if ( ! empty( $atts['content_layout'] ) && 'career' === $atts['content_layout'] ) {
                return marity_core_get_template_part( 'shortcodes/tabs', 'variations/' . $atts['layout'] . '/templates/child-career', '', $atts );
            } else {
                return marity_core_get_template_part( 'shortcodes/tabs', 'variations/' . $atts['layout'] . '/templates/child', '', $atts );
            }
		}
	}
}
