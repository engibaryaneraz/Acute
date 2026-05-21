<?php if ( ! empty( $price ) ) { ?>
	<div class="qodef-m-price">
		<div class="qodef-m-price-wrapper qodef-h2" <?php qode_framework_inline_style( $price_styles ); ?>>
            <svg xmlns="http://www.w3.org/2000/svg" width="18.8398" height="19.8403" viewBox="0 0 18.8398 19.8403"><defs><style>.price-star{fill:#0e202a;}</style></defs><path class="price-star" d="M10.84,0l-.68,7.48L6.8,9.4,0,6.24,1.8008,3.16,6.4,6.52,7.88,5.68,7.24.04ZM0,13.6l6.8-3.16,3.36,1.92.68,7.48-3.6-.04.64-5.64L6.4,13.32l-4.6,3.36Zm17.04,2.56-6.12-4.32V8l6.12-4.32,1.8,3.12L13.6,9.08v1.68l5.24,2.28Z"/></svg>
            <?php if ( ! empty( $currency ) ) { ?>
                <span class="qodef-m-price-currency" <?php qode_framework_inline_style( $currency_styles ); ?>><?php echo esc_html( $currency ); ?></span>
            <?php } ?>
            <span class="qodef-m-price-value"><?php echo esc_html( $price ); ?></span>
		</div>
        <?php if ( ! empty( $period ) ) { ?>
            <span class="qodef-m-price-period" <?php qode_framework_inline_style( $price_styles ); ?>><?php echo esc_html( $period ); ?></span>
        <?php } ?>
	</div>
<?php } ?>
