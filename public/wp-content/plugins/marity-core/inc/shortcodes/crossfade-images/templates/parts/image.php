<div class="qodef-m-image">
	<?php
    if ( ! empty( $link ) ) { ?>
        <a class="qodef-e-link" itemprop="url" href="<?php echo esc_url( $link ); ?>" target="<?php echo esc_attr( $target ); ?>"></a>
	<?php } ?>

    <?php
    if ( ! empty( $initial_image ) && ! empty( $hover_image ) ) { ?>
        <div class="qodef-e-images-holder">
            <?php echo wp_get_attachment_image( $initial_image, 'full' ); ?>
            <?php echo wp_get_attachment_image( $hover_image, 'full', false, array( 'class'    => 'qodef-hover-image' ) ); ?>
        </div>
    <?php } ?>
</div>
