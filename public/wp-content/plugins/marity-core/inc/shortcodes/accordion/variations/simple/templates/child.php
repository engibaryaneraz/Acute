<<?php echo marity_core_escape_title_tag( $title_tag ); ?> class="qodef-accordion-title">
	<span class="qodef-tab-title"><?php echo esc_html( $title ); ?></span>
	<span class="qodef-accordion-mark">
		<span class="qodef-icon--plus">
            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" viewBox="0 0 15 15" fill="currentColor" stroke="none">
                <path d="M0 7h15v1H0z"/>
                <path d="M7 15V0h1v15z"/>
            </svg>
        </span>
	</span>
</<?php echo marity_core_escape_title_tag( $title_tag ); ?>>
<div class="qodef-accordion-content">
	<div class="qodef-accordion-content-inner">
		<?php echo do_shortcode( $content ); ?>
	</div>
</div>
