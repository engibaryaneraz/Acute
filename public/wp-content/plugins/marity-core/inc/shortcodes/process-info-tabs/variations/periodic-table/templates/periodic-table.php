<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<div class="qodef-grid-inner qodef-process-info-tabs-holder">
		<?php $i = 1; ?>
		<?php foreach ( $items as $item ) { ?>
            <?php
                $item['process_items_title_tag'] = $process_items_title_tag;
                $item['process_items_supertitle_tag'] = $process_items_supertitle_tag;
            ?>
			<div class="qodef-grid-item qodef-process-info-tabs-item-holder">
				<div class="qodef-process-info-tabs-item" <?php qode_framework_inline_style( $this_shortcode->get_box_styles( $item ) ); ?>>
                    <?php if ( ! empty( $show_morph_shape ) && 'yes' === $show_morph_shape ) : ?>
                        <div id="<?php echo 'qodef-svg-morph-' . mt_rand(10, 10000) ?>" <?php qode_framework_class_attribute( $this_shortcode->get_morph_holder_classes( $item ) ); ?> <?php qode_framework_inline_style( $this_shortcode->get_morph_holder_styles( $item ) ); ?>>
                            <?php echo qode_framework_wp_kses_html( 'svg', $this_shortcode->generate_morph_shape( $item ) ); ?>
                        </div>
                    <?php endif; ?>
					<div class="qodef-process-info-tabs-content">
                        <?php if ( ! empty( $count_elements ) && 'yes' === $count_elements ) { ?>
                            <span class="qodef-e-count"><?php echo esc_html( sprintf("%02d", $i) ); ?></span>
                        <?php } ?>
                        <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/supertitle', '', $item ); ?>
						<?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/title', '', $item ); ?>
                        <?php
                        if ( ! empty( $appearance ) && 'morph' === $appearance ) {
                            marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/text', '', $item );
                        }
                        ?>
					</div>
					<div class="qodef-process-info-tabs-content-bottom">
						<?php
                        if ( ! empty( $appearance ) && 'glossy' === $appearance ) {
                            marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/text', '', $item );
                        }
                        ?>
                        <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/button-arrow-large', '', $item ); ?>
					</div>

                    <?php marity_core_template_part( 'shortcodes/process-info-tabs', 'templates/parts/overlay-link', '', $item ); ?>
				</div>
			</div>
			<?php
			$i ++;
		}
		?>
	</div>
</div>
