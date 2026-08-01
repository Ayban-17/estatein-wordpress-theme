<?php
/**
 * Custom search form.
 *
 * @package Estatein
 */
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="search-field" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'estatein' ); ?></label>
	<input type="search" id="search-field" class="search-form__input" placeholder="<?php esc_attr_e( 'Search…', 'estatein' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="btn btn--primary btn--sm"><?php esc_html_e( 'Search', 'estatein' ); ?></button>
</form>
