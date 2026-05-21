<?php

if ( ! function_exists( 'marity_core_add_page_sidebar_meta_box' ) ) {
	/**
	 * Function that add general meta box options for this module
	 *
	 * @param object $page
	 */
	function marity_core_add_page_sidebar_meta_box( $page ) {

		if ( $page ) {

			$sidebar_tab = $page->add_tab_element(
				array(
					'name'        => 'tab-sidebar',
					'icon'        => 'fa fa-cog',
					'title'       => esc_html__( 'Sidebar Settings', 'marity-core' ),
					'description' => esc_html__( 'Sidebar layout settings', 'marity-core' ),
				)
			);

			$sidebar_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_sidebar_layout',
					'title'       => esc_html__( 'Sidebar Layout', 'marity-core' ),
					'description' => esc_html__( 'Choose a sidebar layout', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'sidebar_layouts' ),
				)
			);

            $sidebar_tab->add_field_element(
                array(
                    'field_type'  => 'select',
                    'name'        => 'qodef_sidebar_border',
                    'title'       => esc_html__( 'Sidebar Border', 'marity-core' ),
                    'description' => esc_html__( 'Choose sidebar border', 'marity-core' ),
                    'options'     => array(
                        ''       => esc_html__( 'Default', 'marity-core' ),
                        'left'   => esc_html__( 'Left', 'marity-core' ),
                        'right'  => esc_html__( 'Right', 'marity-core' ),
                    ),
                )
            );

			$custom_sidebars = marity_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$sidebar_tab->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef_page_custom_sidebar',
						'title'       => esc_html__( 'Custom Sidebar', 'marity-core' ),
						'description' => esc_html__( 'Choose a custom sidebar', 'marity-core' ),
						'options'     => $custom_sidebars,
					)
				);
			}

			$sidebar_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_page_sidebar_grid_gutter',
					'title'       => esc_html__( 'Set Grid Gutter', 'marity-core' ),
					'description' => esc_html__( 'Choose grid gutter size to set space between content and sidebar', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'items_space' ),
				)
			);

			// Hook to include additional options after module options
			do_action( 'marity_core_action_after_page_sidebar_meta_box_map', $sidebar_tab );
		}
	}

	add_action( 'marity_core_action_after_general_meta_box_map', 'marity_core_add_page_sidebar_meta_box' );
}

if ( ! function_exists( 'marity_core_add_general_page_sidebar_meta_box_callback' ) ) {
	/**
	 * Function that set current meta box callback as general callback functions
	 *
	 * @param array $callbacks
	 *
	 * @return array
	 */
	function marity_core_add_general_page_sidebar_meta_box_callback( $callbacks ) {
		$callbacks['page-sidebar'] = 'marity_core_add_page_sidebar_meta_box';

		return $callbacks;
	}

	add_filter( 'marity_core_filter_general_meta_box_callbacks', 'marity_core_add_general_page_sidebar_meta_box_callback' );
}
