<?php
/** Property search field plus the filter row. Submits to the properties archive. */

$action = get_post_type_archive_link( 'property' );
if ( ! $action ) {
	$action = estatein_url( 'properties' );
}

$filters = array(
	array(
		'name'    => 'location',
		'icon'    => 'pin',
		'label'   => __( 'Location', 'estatein' ),
		'options' => array( 'New York', 'California', 'Florida', 'Texas' ),
	),
	array(
		'name'    => 'property_type',
		'icon'    => 'villa',
		'label'   => __( 'Property Type', 'estatein' ),
		'options' => array( 'Villa', 'Apartment', 'Cottage', 'Penthouse' ),
	),
	array(
		'name'    => 'pricing_range',
		'icon'    => 'wallet',
		'label'   => __( 'Pricing Range', 'estatein' ),
		'options' => array( 'Under $500,000', '$500,000 - $1M', '$1M - $2M', 'Over $2M' ),
	),
	array(
		'name'    => 'property_size',
		'icon'    => 'box',
		'label'   => __( 'Property Size', 'estatein' ),
		'options' => array( 'Under 1,000 sqft', '1,000 - 2,500 sqft', '2,500 - 5,000 sqft', 'Over 5,000 sqft' ),
	),
	array(
		'name'    => 'build_year',
		'icon'    => 'calendar',
		'label'   => __( 'Build Year', 'estatein' ),
		'options' => array( '2020 or newer', '2010 - 2019', '2000 - 2009', 'Before 2000' ),
	),
);
?>
<form class="psearch" action="<?php echo esc_url( $action ); ?>" method="get" role="search">
	<div class="psearch__bar">
		<label for="property-search" class="screen-reader-text"><?php esc_html_e( 'Search for a property', 'estatein' ); ?></label>
		<input type="search" id="property-search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search For A Property', 'estatein' ); ?>">
		<button type="submit" class="btn btn--primary psearch__submit">
			<?php estatein_icon( 'search' ); ?>
			<span class="psearch__submit-label"><?php esc_html_e( 'Find Property', 'estatein' ); ?></span>
		</button>
	</div>

	<div class="psearch__filters">
		<?php foreach ( $filters as $filter ) : ?>
			<div class="psearch__filter">
				<span class="psearch__filter-icon" aria-hidden="true"><?php estatein_icon( $filter['icon'] ); ?></span>
				<label for="filter-<?php echo esc_attr( $filter['name'] ); ?>" class="screen-reader-text"><?php echo esc_html( $filter['label'] ); ?></label>
				<select id="filter-<?php echo esc_attr( $filter['name'] ); ?>" name="<?php echo esc_attr( $filter['name'] ); ?>">
					<option value=""><?php echo esc_html( $filter['label'] ); ?></option>
					<?php foreach ( $filter['options'] as $option ) : ?>
						<option value="<?php echo esc_attr( sanitize_title( $option ) ); ?>" <?php selected( isset( $_GET[ $filter['name'] ] ) ? sanitize_text_field( wp_unslash( $_GET[ $filter['name'] ] ) ) : '', sanitize_title( $option ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- public read-only filter. ?>>
							<?php echo esc_html( $option ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>
		<?php endforeach; ?>
	</div>
</form>
