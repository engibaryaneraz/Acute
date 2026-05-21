<?php

if ( ! function_exists( 'marity_core_add_portfolio_archive_sidebar_options' ) ) {
	/**
	 * Function that add sidebar options for portfolio archive module
	 */
	function marity_core_add_portfolio_archive_sidebar_options( $tab ) {

		if ( $tab ) {
			$tab->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_portfolio_archive_sidebar_layout',
					'title'         => esc_html__( 'Sidebar Layout', 'marity-core' ),
					'description'   => esc_html__( 'Choose default sidebar layout for portfolio archives', 'marity-core' ),
					'default_value' => 'no-sidebar',
					'options'       => marity_core_get_select_type_options_pool( 'sidebar_layouts', false ),
				)
			);

			$custom_sidebars = marity_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$tab->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef_portfolio_archive_custom_sidebar',
						'title'       => esc_html__( 'Custom Sidebar', 'marity-core' ),
						'description' => esc_html__( 'Choose a custom sidebar to display on portfolio archives', 'marity-core' ),
						'options'     => $custom_sidebars,
					)
				);
			}

			$tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_portfolio_archive_sidebar_grid_gutter',
					'title'       => esc_html__( 'Set Grid Gutter', 'marity-core' ),
					'description' => esc_html__( 'Choose grid gutter size to set space between content and sidebar', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'items_space' ),
				)
			);
		}
	}

	add_action( 'marity_core_action_after_portfolio_options_archive', 'marity_core_add_portfolio_archive_sidebar_options' );
}

if ( ! function_exists( 'marity_core_add_portfolio_single_sidebar_options' ) ) {
	/**
	 * Function that add sidebar options for portfolio single module
	 */
	function marity_core_add_portfolio_single_sidebar_options( $tab ) {

		if ( $tab ) {
			$tab->add_field_element(
				array(
					'field_type'    => 'select',
					'name'          => 'qodef_portfolio_single_sidebar_layout',
					'title'         => esc_html__( 'Sidebar Layout', 'marity-core' ),
					'description'   => esc_html__( 'Choose default sidebar layout for portfolio singles', 'marity-core' ),
					'default_value' => 'no-sidebar',
					'options'       => marity_core_get_select_type_options_pool( 'sidebar_layouts', false ),
				)
			);

			$custom_sidebars = marity_core_get_custom_sidebars();
			if ( ! empty( $custom_sidebars ) && count( $custom_sidebars ) > 1 ) {
				$tab->add_field_element(
					array(
						'field_type'  => 'select',
						'name'        => 'qodef_portfolio_single_custom_sidebar',
						'title'       => esc_html__( 'Custom Sidebar', 'marity-core' ),
						'description' => esc_html__( 'Choose a custom sidebar to display on portfolio singles', 'marity-core' ),
						'options'     => $custom_sidebars,
					)
				);
			}

			$tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_portfolio_single_sidebar_grid_gutter',
					'title'       => esc_html__( 'Set Grid Gutter', 'marity-core' ),
					'description' => esc_html__( 'Choose grid gutter size to set space between content and sidebar', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'items_space' ),
				)
			);
		}
	}

	add_action( 'marity_core_action_after_portfolio_options_single', 'marity_core_add_portfolio_single_sidebar_options' );
}
