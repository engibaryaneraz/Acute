<?php
    $tab_classes = 'qodef-tabs-content';
    if ( ! empty( $tab_image_one ) || ! empty( $tab_image_two ) ) {
        $tab_classes .= ' qodef-tabs-with-images';
    }

    if ( ! empty( $tab_image_one ) ) {
        $tab_classes .= ' qodef-tabs-image-one';
    }

    if ( ! empty( $tab_image_two ) ) {
        $tab_classes .= ' qodef-tabs-image-two';
    }
?>

<div class="<?php echo esc_attr( $tab_classes ); ?>" id="qodef-tab-<?php echo sanitize_title( $tab_title ); ?>">
    <div class="qodef-tabs-content-inner">
        <?php echo do_shortcode( $content ); ?>

        <?php
        $button_params = array(
            'button_layout' => 'outlined',
            'button_text'   => $tab_button_text,
            'button_link'   => $tab_button_link,
            'button_target' => $tab_button_target,
            'size'          => 'small',
        );

        if ( ! empty( $button_params ) && ! empty( $button_params['button_link'] ) && class_exists( 'MarityCore_Button_Shortcode' ) ) { ?>
            <div class="qodef-m-button">
                <?php echo MarityCore_Button_Shortcode::call_shortcode( $button_params ); ?>
            </div>
        <?php } ?>
    </div>
    <?php if ( ! empty( $tab_image_one ) || ! empty( $tab_image_two ) ) : ?>
        <div class="qodef-tabs-content-images-inner">
    <?php endif; ?>

    <?php if ( ! empty( $tab_image_one ) ) {
        $image_one_id = attachment_url_to_postid( $tab_image_one );
    ?>
        <div class="qodef-image-holder qodef-one">
            <?php echo wp_get_attachment_image( $image_one_id, 'full', false, array( 'class'    => 'qodef-tab-image-one' ) ); ?>
        </div>
    <?php } ?>

    <?php if ( ! empty( $tab_image_two ) ) {
        $image_two_id = attachment_url_to_postid( $tab_image_two );
    ?>
        <div class="qodef-image-holder qodef-two">
            <?php echo wp_get_attachment_image( $image_two_id, 'full', false, array( 'class'    => 'qodef-tab-image-two' ) ); ?>
        </div>
    <?php } ?>

    <?php if ( ! empty( $tab_image_one ) || ! empty( $tab_image_two ) ) : ?>
        </div>
    <?php endif; ?>
</div>
