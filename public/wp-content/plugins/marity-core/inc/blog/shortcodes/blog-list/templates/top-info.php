<?php if ( isset( $enable_top_info ) && 'yes' === $enable_top_info ) {
    ?>
    <div class="qodef-m-top-info-subtitle">
        <?php if ( ! empty( $top_info_title ) ) { ?>
        <div class="qodef-m-subtitle">
            <div class="qodef-m-subtitle-inner">
                <h6 class="qodef-m-subtitle-text">
                    <?php echo esc_html( $top_info_subtitle ); ?>
                </h6>
            </div>
        </div>
        <?php } ?>
    </div>
    <div class="qodef-m-top-info">
        <?php if ( ! empty( $top_info_title ) ) { ?>
            <div class="qodef-m-title">
                <div class="qodef-m-title-inner">
                    <h2 class="qodef-m-title-text">
                        <?php echo esc_html( $top_info_title ); ?>
                    </h2>
                </div>
            </div>
        <?php } ?>

        <?php
        $button_params = array(
            'button_link'          => $top_info_more_link,
            'button_text'          => $top_info_more_text,
            'button_target'        => $top_info_more_target,
            'button_layout' => 'outlined',
            'custom_class'  => 'qodef-m-more-button',
        );

        if ( ! empty( $button_params ) && ! empty( $button_params['button_text'] ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) {
            echo MarityCore_Button_Shortcode::call_shortcode( $button_params );
        }
        ?>
    </div>
<?php } ?>
