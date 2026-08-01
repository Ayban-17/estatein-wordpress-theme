<?php
/** Client card (About: Our Valued Clients). Args: name, since, url, domain, category, quote. */

$name     = isset( $args['name'] ) ? $args['name'] : '';
$since    = isset( $args['since'] ) ? $args['since'] : '';
$url      = isset( $args['url'] ) ? $args['url'] : '';
$domain   = isset( $args['domain'] ) ? $args['domain'] : '';
$category = isset( $args['category'] ) ? $args['category'] : '';
$quote    = isset( $args['quote'] ) ? $args['quote'] : '';
?>
<article class="ccard">
	<div class="ccard__head">
		<div>
			<span class="ccard__since"><?php echo esc_html( sprintf( /* translators: %s: year. */ __( 'Since %s', 'estatein' ), $since ) ); ?></span>
			<h3 class="ccard__name"><?php echo esc_html( $name ); ?></h3>
		</div>
		<?php if ( $url ) : ?>
			<a class="btn btn--outline btn--sm" href="<?php echo esc_url( $url ); ?>"><?php esc_html_e( 'Visit Website', 'estatein' ); ?></a>
		<?php endif; ?>
	</div>

	<dl class="ccard__meta">
		<div>
			<dt><?php estatein_icon( 'grid' ); ?><?php esc_html_e( 'Domain', 'estatein' ); ?></dt>
			<dd><?php echo esc_html( $domain ); ?></dd>
		</div>
		<div>
			<dt><?php estatein_icon( 'spark' ); ?><?php esc_html_e( 'Category', 'estatein' ); ?></dt>
			<dd><?php echo esc_html( $category ); ?></dd>
		</div>
	</dl>

	<blockquote class="ccard__quote">
		<span class="ccard__quote-label"><?php esc_html_e( 'What They Said', 'estatein' ); ?> &#128522;</span>
		<p><?php echo esc_html( $quote ); ?></p>
	</blockquote>
</article>
