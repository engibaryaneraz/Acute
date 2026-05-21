<?php

if (!function_exists('marity_core_add_page_spinner_options')) {
    /**
     * Function that add general options for this module
     */
    function marity_core_add_page_spinner_options($page)
    {

        if ($page) {
            $page->add_field_element(
                array(
                    'field_type'    => 'yesno',
                    'name'          => 'qodef_enable_page_spinner',
                    'title'         => esc_html__('Enable Page Spinner', 'marity-core'),
                    'description'   => esc_html__('Enable Page Spinner Effect', 'marity-core'),
                    'default_value' => 'no',
                )
            );

            $spinner_section = $page->add_section_element(
                array(
                    'name'       => 'qodef_page_spinner_section',
                    'title'      => esc_html__('Page Spinner Section', 'marity-core'),
                    'dependency' => array(
                        'show' => array(
                            'qodef_enable_page_spinner' => array(
                                'values'        => 'yes',
                                'default_value' => 'no',
                            ),
                        ),
                    ),
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'select',
                    'name'          => 'qodef_page_spinner_type',
                    'title'         => esc_html__('Select Page Spinner Type', 'marity-core'),
                    'description'   => esc_html__('Choose a page spinner animation style', 'marity-core'),
                    'options'       => apply_filters('marity_core_filter_page_spinner_layout_options', array()),
                    'default_value' => apply_filters('marity_core_filter_page_spinner_default_layout_option', ''),
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'  => 'color',
                    'name'        => 'qodef_page_spinner_background_color',
                    'title'       => esc_html__('Spinner Background Color', 'marity-core'),
                    'description' => esc_html__('Choose the spinner background color', 'marity-core'),
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'  => 'color',
                    'name'        => 'qodef_page_spinner_color',
                    'title'       => esc_html__('Spinner Color', 'marity-core'),
                    'description' => esc_html__('Choose the spinner color', 'marity-core'),
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'color',
                    'name'          => 'qodef_page_spinner_blob_color_1',
                    'title'         => esc_html__('Spinner Blob Color 1', 'marity-core'),
                    'default_value' => '#96bec7',
                    'dependency'    => array(
                        'show' => array(
                            'qodef_page_spinner_type' => array(
                                'values'        => array('predefined'),
                                'default_value' => ''
                            )
                        )
                    )
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'color',
                    'name'          => 'qodef_page_spinner_blob_color_2',
                    'title'         => esc_html__('Spinner Blob Color 2', 'marity-core'),
                    'default_value' => '#dec9c9',
                    'dependency'    => array(
                        'show' => array(
                            'qodef_page_spinner_type' => array(
                                'values'        => array('predefined'),
                                'default_value' => ''
                            )
                        )
                    )
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'text',
                    'name'          => 'qodef_page_spinner_text',
                    'title'         => esc_html__('Spinner Text', 'marity-core'),
                    'description'   => esc_html__('Enter the spinner text', 'marity-core'),
                    'default_value' => 'marity',
                    'dependency'    => array(
                        'show' => array(
                            'qodef_page_spinner_type' => array(
                                'values'        => array('textual', 'predefined'),
                                'default_value' => ''
                            )
                        )
                    )
                )
            );

            $spinner_section->add_field_element(
                array(
                    'field_type'    => 'yesno',
                    'name'          => 'qodef_page_spinner_fade_out_animation',
                    'title'         => esc_html__('Enable Fade Out Animation', 'marity-core'),
                    'description'   => esc_html__('Enabling this option will turn on fade out animation when leaving page', 'marity-core'),
                    'default_value' => 'no',
                )
            );
        }
    }

    add_action('marity_core_action_after_general_options_map', 'marity_core_add_page_spinner_options');
}
