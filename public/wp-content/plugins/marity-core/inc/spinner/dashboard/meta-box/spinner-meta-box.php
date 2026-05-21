<?php

if ( ! function_exists( 'marity_core_add_page_spinner_meta_box' ) ) {
	/**
	 * Function that add general options for this module
	 */
	function marity_core_add_page_spinner_meta_box( $general_tab ) {

		if ( $general_tab ) {
			$general_tab->add_field_element(
				array(
					'field_type'  => 'select',
					'name'        => 'qodef_enable_page_spinner',
					'title'       => esc_html__( 'Enable Page Spinner', 'marity-core' ),
					'description' => esc_html__( 'Enable Page Spinner Effect', 'marity-core' ),
					'options'     => marity_core_get_select_type_options_pool( 'yes_no' ),
				)
			);
		}
	}

	add_action( 'marity_core_action_after_general_page_meta_box_map', 'marity_core_add_page_spinner_meta_box', 9 );
}
