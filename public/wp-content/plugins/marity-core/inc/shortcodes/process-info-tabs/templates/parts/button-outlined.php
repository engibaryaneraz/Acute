<?php

$button_params = array(
    'button_layout' => 'outlined',
    'button_text'   => $button_text,
    'button_link'   => $button_link,
    'button_target' => $button_link_target,
    'size'          => 'small',
);

if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button">
        <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>