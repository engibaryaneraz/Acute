<?php if ( ! empty( $button_params ) && ! empty( $button_params['button_text'] ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button">
        <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>
