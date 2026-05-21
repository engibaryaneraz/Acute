<?php
    $spinner_text  = marity_core_get_post_value_through_levels( 'qodef_page_spinner_text' );
?>
<canvas id="qodef-spinner-canvas"></canvas>
<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100">
    <defs>
        <filter id="qodef-goo">
            <feGaussianBlur in="SourceGraphic" stdDeviation="10" result="blur" />
            <feColorMatrix in="blur" mode="matrix" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 60 -9"/>
    </defs>
</svg>
<span class="qodef-m-spinner-text">
    <span class="qodef-m-spinner-welcome-note">
        <?php esc_html_e( $spinner_text, 'marity-core' ); ?>
    </span>
    <span class="qodef-m-spinner-number">
        <span class="qodef-m-spinner-number-inner">
            <?php echo marity_get_svg_icon( 'menu-star', 'qodef-menu-item-star' ); ?>
            <span class="qodef-m-spinner-number-label">00</span>
            <span class="qodef-m-spinner-number-mark">%</span>
        </span>
    </span>
</span>
<span class="qodef-m-spinner-line">
    <span class="qodef-m-spinner-line-inner"></span>
</span>

