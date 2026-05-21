<?php
$button_params = array(
    'button_layout' => 'textual',
    'button_text'   => $button_text,
    'button_link'   => $button_link,
    'button_target' => $button_target,
);

if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button" <?php qode_framework_inline_style( $button_styles ); ?>>
        <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>