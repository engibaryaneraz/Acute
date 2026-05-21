<?php if ( isset( $enable_top_info ) && 'yes' === $enable_top_info ) { ?>
    <div class="qodef-top-info-holder" <?php qode_framework_inline_style( $top_info_styles ); ?>>
        <div class="qodef-e-supertitle-holder">
            <?php if ( ! empty( $top_info_supertitle ) ) { ?>
                <h6 class="qodef-e-supertitle"><?php echo esc_html( $top_info_supertitle ); ?></h6>
            <?php } ?>
        </div>
        <span class="qodef-navigation-line"></span>
        <div class="qodef-e-title-holder">
            <?php if ( ! empty( $top_info_title ) ) { ?>
                <h2 itemprop="name" class="qodef-e-title entry-title"><?php echo esc_html( $top_info_title ); ?></h2>
            <?php } ?>
            <?php if ( ! empty( $behavior ) && ( 'slider' === $behavior || 'indent-slider' === $behavior ) ) { ?>
                <div class="qodef-navigation-holder">
                    <?php marity_core_template_part( 'content', 'templates/swiper-nav', '', $params ); ?>
                </div>
            <?php } elseif ( ! empty( $behavior ) && 'slider' !== $behavior ) {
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
            } ?>
        </div>
    </div>
<?php } ?>
