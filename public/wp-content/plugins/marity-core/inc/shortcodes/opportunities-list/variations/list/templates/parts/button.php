<?php
$button_params['button_link'] = $item['item_link'];
$button_params['button_target'] = $item['item_link_target'];
$button_params['button_text'] = $item['item_link_text'];
$button_params['button_layout'] = 'textual';


if ( ! empty( $button_params ) && ! empty( $button_params['button_text'] ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
    <div class="qodef-m-button">
        <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
    </div>
<?php } ?>
