<?php
/**
 * Title: Página não encontrada
 * Slug: ales/404
 * Categories: ales
 * Inserter: no
 *
 * @package ales
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-page-hero ales-dark ales-404","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull ales-page-hero ales-dark ales-404 has-white-color has-black-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:paragraph {"className":"ales-eyebrow"} -->
		<p class="ales-eyebrow">Erro 404</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading {"level":1} -->
		<h1 class="wp-block-heading">Página não encontrada</h1>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"ales-lead"} -->
		<p class="ales-lead">O endereço pode ter mudado ou já não existir. Volte ao início ou fale conosco.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"ales-btn-light"} -->
			<div class="wp-block-button ales-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Voltar ao início</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Falar pelo WhatsApp</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
