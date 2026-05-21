<div <?php qode_framework_class_attribute( $holder_classes ); ?>>
	<ul class="qodef-tabs-navigation">
		<?php
        $i = 1;
        foreach ( $tabs_titles as $title ) { ?>
			<li>
				<a href="#qodef-tab-<?php echo sanitize_title( $title ); ?>">
                    <span class="qodef-tabs-anchor-count"><?php echo esc_html( sprintf("%02d", $i) ); ?></span>
                    <span class="qodef-tabs-anchor-text"><?php echo esc_html( $title ); ?></span>
                </a>
			</li>
		<?php
            $i++;
        }
        ?>
	</ul>
	<?php echo do_shortcode( $content ); ?>
</div>
