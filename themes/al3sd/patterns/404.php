<?php
/**
 * Title: Página não encontrada
 * Slug: al3sd/404
 * Categories: al3sd
 * Inserter: no
 *
 * @package al3sd
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-404","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull al3sd-404">
	<!-- wp:paragraph {"align":"center","className":"al3sd-eyebrow"} -->
	<p class="has-text-align-center al3sd-eyebrow">Erro 404</p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"textAlign":"center","level":1} -->
	<h1 class="wp-block-heading has-text-align-center">Esta página não existe.</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","className":"al3sd-lead"} -->
	<p class="has-text-align-center al3sd-lead">O endereço pode ter mudado ou ter sido escrito com um erro.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/' ) ); ?>">Voltar ao início</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
