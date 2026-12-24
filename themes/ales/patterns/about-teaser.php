<?php
/**
 * Title: Sobre nós (resumo)
 * Slug: ales/about-teaser
 * Categories: ales
 *
 * @package ales
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull ales-section">
	<!-- wp:columns {"align":"wide","className":"ales-statement"} -->
	<div class="wp-block-columns alignwide ales-statement">
		<!-- wp:column {"width":"55%"} -->
		<div class="wp-block-column" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"ales-eyebrow"} -->
			<p class="ales-eyebrow">Sobre nós</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Desde 2021, tornando as viagens em Portugal uma experiência sem igual.</h2>
			<!-- /wp:heading -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"45%"} -->
		<div class="wp-block-column" style="flex-basis:45%">
			<!-- wp:paragraph {"className":"ales-lead"} -->
			<p class="ales-lead">Queremos ser mais do que uma empresa de transporte: oferecemos uma experiência completa, com conforto, segurança e conveniência, seja numa simples recolha no aeroporto ou num passeio pelos encantos de Portugal.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"ales-link"} -->
			<p class="ales-link"><a href="<?php echo esc_url( home_url( '/sobre-nos/' ) ); ?>">Conheça a nossa história</a></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
