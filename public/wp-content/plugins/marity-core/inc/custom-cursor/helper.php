<?php

if ( ! function_exists( 'marity_core_load_custom_cursor' ) ) {
	/**
	 * Loads Custom Cursor HTML
	 */
	function marity_core_load_custom_cursor() {

		marity_core_template_part( 'custom-cursor', 'templates/custom-cursor', '');
	}

	add_action( 'marity_action_before_wrapper_close_tag', 'marity_core_load_custom_cursor' );
}
