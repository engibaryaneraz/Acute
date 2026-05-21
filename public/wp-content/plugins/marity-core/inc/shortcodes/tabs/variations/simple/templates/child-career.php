<?php
    $tab_classes = 'qodef-tabs-content qodef-tab-career';
?>

<div class="<?php echo esc_attr( $tab_classes ); ?>" id="qodef-tab-<?php echo sanitize_title( $tab_title ); ?>">
    <?php if ( ! empty( $content ) ) : ?>
        <div class="qodef-tabs-content-inner">
            <?php echo do_shortcode( $content ); ?>
        </div>
    <?php endif; ?>

    <?php if ( ! empty( $tab_set_1_title ) ) { ?>
        <div class="qodef-location-set">
            <h3 class="qodef-m-title qodef-location">
                <?php echo marity_core_get_svg_icon( 'location-dot' ); ?>
                <span class="qodef-m-title-text"><?php echo esc_html( $tab_set_1_title ); ?></span>
            </h3>
            <div class="qodef-location-set-inner">
                <?php if ( ! empty( $tab_set_1_position_1 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_1_position_1 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_1_button_link_1,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_1_position_2 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_1_position_2 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_1_button_link_2,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_1_position_3 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_1_position_3 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_1_button_link_3,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_1_position_4 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_1_position_4 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_1_button_link_4,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

    <?php if ( ! empty( $tab_set_2_title ) ) { ?>
        <div class="qodef-location-set">
            <h3 class="qodef-m-title qodef-location">
                <?php echo marity_core_get_svg_icon( 'location-dot' ); ?>
                <span class="qodef-m-title-text"><?php echo esc_html( $tab_set_2_title ); ?></span>
            </h3>
            <div class="qodef-location-set-inner">
                <?php if ( ! empty( $tab_set_2_position_1 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_2_position_1 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_2_button_link_1,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_2_position_2 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_2_position_2 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_2_button_link_2,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_2_position_3 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_2_position_3 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_2_button_link_3,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_2_position_4 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_2_position_4 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_2_button_link_4,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>

    <?php if ( ! empty( $tab_set_3_title ) ) { ?>
        <div class="qodef-location-set">
            <h3 class="qodef-m-title qodef-location">
                <?php echo marity_core_get_svg_icon( 'location-dot' ); ?>
                <span class="qodef-m-title-text"><?php echo esc_html( $tab_set_3_title ); ?></span>
            </h3>
            <div class="qodef-location-set-inner">
                <?php if ( ! empty( $tab_set_3_position_1 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_3_position_1 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_3_button_link_1,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_3_position_2 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_3_position_2 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_3_button_link_2,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_3_position_3 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_3_position_3 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_3_button_link_3,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>

                <?php if ( ! empty( $tab_set_3_position_4 ) ) { ?>
                    <div class="qodef-location-item">
                        <h5 class="qodef-m-title qodef-position"><?php echo qode_framework_wp_kses_html( 'content', $tab_set_3_position_4 ); ?></h5>

                        <?php
                        $button_params = array(
                            'button_layout' => 'textual',
                            'button_text'   => esc_html__('Apply', 'marity-core'),
                            'button_link'   => $tab_set_3_button_link_4,
                            'button_target' => '_blank',
                        );

                        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
                            <div class="qodef-m-button">
                                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
                            </div>
                        <?php } ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    <?php } ?>
</div>
