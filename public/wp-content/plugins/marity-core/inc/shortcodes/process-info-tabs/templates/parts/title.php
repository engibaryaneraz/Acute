<?php if ( ! empty( $title ) ) { ?>
    <<?php echo marity_core_escape_title_tag( $process_items_title_tag ); ?> itemprop="name" class="qodef-e-title entry-title">
        <?php echo esc_html( $title ); ?>
    </<?php echo marity_core_escape_title_tag( $process_items_title_tag ); ?>>
<?php } ?>
