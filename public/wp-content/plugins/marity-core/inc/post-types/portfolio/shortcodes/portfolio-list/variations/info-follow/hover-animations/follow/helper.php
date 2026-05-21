<?php

if ( ! function_exists( 'marity_core_filter_portfolio_list_info_follow' ) ) {
	/**
	 * Function that add variation layout for this module
	 *
	 * @param array $variations
	 *
	 * @return array
	 */
	function marity_core_filter_portfolio_list_info_follow( $variations ) {
		$variations['follow'] = esc_html__( 'Follow', 'marity-core' );

		return $variations;
	}

	add_filter( 'marity_core_filter_portfolio_list_info_follow_animation_options', 'marity_core_filter_portfolio_list_info_follow' );
}
