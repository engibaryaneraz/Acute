<form action="<?php echo esc_url( home_url( '/' ) ); ?>" class="qodef-search-standard-form" method="get">
	<div class="qodef-m-inner">
		<input type="text" placeholder="<?php esc_attr_e( 'Search', 'marity-core' ); ?>" name="s" class="qodef-m-form-field" autocomplete="off" required/>
        <?php
        marity_core_get_opener_icon_html(
            array(
                'html_tag'     => 'button',
                'option_name'  => 'search',
                'custom_icon'  => 'search',
                'custom_class' => 'qodef-m-form-submit',
            )
        );
        ?>
        <div class="qodef-m-form-line"></div>
	</div>
</form>
