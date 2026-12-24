<?php
/**
 * Title: Destaque principal (hero)
 * Slug: al3sd/hero
 * Categories: al3sd, banner
 * Description: Título, texto, botões de orçamento e ilustração da impressora 3D.
 *
 * @package al3sd
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-section al3sd-hero","backgroundColor":"ink","textColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull al3sd-section al3sd-hero has-white-color has-ink-background-color has-text-color has-background">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"al3sd-hero__cols"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center al3sd-hero__cols">
		<!-- wp:column {"verticalAlignment":"center","width":"54%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:54%">
			<!-- wp:paragraph {"className":"al3sd-eyebrow"} -->
			<p class="al3sd-eyebrow">Impressão 3D por medida</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1,"className":"al3sd-hero__title"} -->
			<h1 class="wp-block-heading al3sd-hero__title">Da ideia à peça na sua mão.</h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"al3sd-lead"} -->
			<p class="al3sd-lead">Protótipos, peças de substituição, miniaturas e personalizados impressos em 3D, com acabamento cuidadoso. Envie o seu modelo — ou só a ideia — e receba um orçamento sem compromisso.</p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( al3sd_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Pedir orçamento no WhatsApp</a></div>
				<!-- /wp:button -->

				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#servicos">Ver serviços</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<!-- wp:list {"className":"al3sd-checks"} -->
			<ul class="wp-block-list al3sd-checks">
				<!-- wp:list-item -->
				<li>Orçamento rápido e sem compromisso</li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Modelação a partir de fotografia ou desenho</li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li>Peças únicas ou pequenas séries</li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"46%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:46%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"al3sd-hero__art"} -->
			<figure class="wp-block-image size-full al3sd-hero__art"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-printer.svg' ) ); ?>" alt="Ilustração de uma impressora 3D imprimindo um vaso, camada por camada"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
