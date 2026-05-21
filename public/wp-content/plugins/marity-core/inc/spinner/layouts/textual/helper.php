<?php

if ( ! function_exists( 'marity_core_add_textual_spinner_layout_option' ) ) {
    /**
     * Function that set new value into page spinner layout options map
     *
     * @param array $layouts - module layouts
     *
     * @return array
     */
    function marity_core_add_textual_spinner_layout_option( $layouts ) {
        $layouts['textual'] = esc_html__( 'Textual', 'marity-core' );

        return $layouts;
    }

    add_filter( 'marity_core_filter_page_spinner_layout_options', 'marity_core_add_textual_spinner_layout_option' );
}
