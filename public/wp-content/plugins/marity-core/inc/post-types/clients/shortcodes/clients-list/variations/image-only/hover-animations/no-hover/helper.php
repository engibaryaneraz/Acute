<?php

if ( ! function_exists( 'marity_core_filter_clients_list_image_only_no_hover' ) ) {
    /**
     * Function that add variation layout for this module
     *
     * @param array $variations
     *
     * @return array
     */
    function marity_core_filter_clients_list_image_only_no_hover( $variations ) {
        $variations['no-hover'] = esc_html__( 'No Hover', 'marity-core' );

        return $variations;
    }

    add_filter( 'marity_core_filter_clients_list_image_only_animation_options', 'marity_core_filter_clients_list_image_only_no_hover' );
}