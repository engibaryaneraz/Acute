<div class="qodef-m-canvas-holder">
    <div class="qodef-m-canvas">
        <canvas id="qodef-charts-canvas-<?php echo rand(); ?>"></canvas>
    </div>
    <?php if ( ! empty( $custom_legend ) && 'yes' === $custom_legend ) { ?>
        <div class="qodef-m-custom-legend">

            <?php
            $no_of_points = 12;

            for ( $i = 1; $i <= $no_of_points; $i ++ ) {
                if ( ! empty ( ${'custom_'.$i.'_legend'} ) && ! empty ( ${'point_'.$i.'_color'} ) ) { ?>

                    <span class="qodef-custom-label">
                        <span class="qodef-custom-label-line">
                            <span class="qodef-custom-label-color" style="color: <?php echo esc_attr( ${'point_'.$i.'_color'} ) ?>;"></span>
                        </span>
                        <span class="qodef-custom-label-text"><?php echo esc_html( ${'custom_'.$i.'_legend'} ); ?></span>
                    </span>
            <?php
                }
            }
            ?>
        </div>
    <?php } ?>
</div>
