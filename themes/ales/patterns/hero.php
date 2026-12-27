<?php
/**
 * Title: Abertura com o Tesla
 * Slug: ales/hero
 * Categories: ales, banner
 *
 * @package ales
 */

$ales_carro = ales_foto_carro();
?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-hero ales-dark","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull ales-hero ales-dark has-white-color has-black-background-color has-text-color has-background">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"ales-hero__cols"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center ales-hero__cols">
		<!-- wp:column {"verticalAlignment":"center","width":"46%","className":"ales-hero__text"} -->
		<div class="wp-block-column is-vertically-aligned-center ales-hero__text" style="flex-basis:46%">
			<!-- wp:paragraph {"className":"ales-eyebrow"} -->
			<p class="ales-eyebrow">Transfers · City Tour · Private Driver</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading">Descubra uma experiência única em Portugal</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"ales-lead"} -->
			<p class="ales-lead">Transfers nos aeroportos, passeios turísticos e motorista particular, com conforto, segurança e atendimento personalizado do início ao fim.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"ales-btn-light"} -->
				<div class="wp-block-button ales-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Reservar pelo WhatsApp</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#trajetos">Escolher trajeto</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:list {"className":"ales-trust"} -->
			<ul class="wp-block-list ales-trust">
				<!-- wp:list-item -->
				<li>Desde 2021</li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Aeroportos de Portugal</li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Atendimento personalizado</li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"54%","className":"ales-hero__visual"} -->
		<div class="wp-block-column is-vertically-aligned-center ales-hero__visual" style="flex-basis:54%">
			<!-- wp:html -->
			<div class="ales-palco">
				<div class="ales-palco__base" aria-hidden="true"><div class="ales-palco__chao"></div></div>
				<div class="ales-palco__camadas">
					<div class="ales-palco__nome" aria-hidden="true">ALES</div>
					<figure class="ales-car"><img src="<?php echo esc_url( $ales_carro['url'] ); ?>" width="<?php echo (int) $ales_carro['width']; ?>" height="<?php echo (int) $ales_carro['height']; ?>" alt="Tesla Model Y branco" fetchpriority="high" decoding="async"></figure>
					<span class="ales-chip ales-chip--aero" aria-hidden="true">Aeroportos</span>
					<span class="ales-chip ales-chip--tour" aria-hidden="true">City Tour</span>
					<span class="ales-chip ales-chip--driver" aria-hidden="true">Private Driver</span>
				</div>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
