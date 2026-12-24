<?php
/**
 * Title: Rodapé AL3SD
 * Slug: al3sd/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package al3sd
 */

?>
<!-- wp:group {"align":"full","className":"al3sd-footer","backgroundColor":"ink","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull al3sd-footer has-white-color has-ink-background-color has-text-color has-background">
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"44%"} -->
		<div class="wp-block-column" style="flex-basis:44%">
			<!-- wp:group {"className":"al3sd-brand","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group al3sd-brand">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al3sd-brand__mark"} -->
				<figure class="wp-block-image size-full al3sd-brand__mark"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-mark.svg' ) ); ?>" alt="AL3SD — página inicial"/></a></figure>
				<!-- /wp:image -->

				<!-- wp:paragraph {"className":"al3sd-brand__name"} -->
				<p class="al3sd-brand__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">AL<mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">3</mark>SD</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"al3sd-footer__about"} -->
			<p class="al3sd-footer__about">Impressão 3D sob medida: protótipos, peças de reposição, miniaturas, personalizados e modelagem 3D.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"al3sd-footer__title"} -->
			<h2 class="wp-block-heading al3sd-footer__title">Navegação</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"al3sd-footer__list"} -->
			<ul class="wp-block-list al3sd-footer__list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#servicos' ) ); ?>">Serviços</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#como-funciona' ) ); ?>">Como funciona</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#materiais' ) ); ?>">Materiais</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/#duvidas' ) ); ?>">Perguntas frequentes</a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"al3sd-footer__title"} -->
			<h2 class="wp-block-heading al3sd-footer__title">Contato</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"al3sd-footer__list"} -->
			<ul class="wp-block-list al3sd-footer__list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( al3sd_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">WhatsApp: <?php echo esc_html( AL3SD_PHONE_DISPLAY ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( al3sd_mailto_url() ); ?>"><?php echo esc_html( AL3SD_EMAIL ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"al3sd-footer__bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide al3sd-footer__bottom">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"al3sd/copyright"}}}} -->
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> AL3SD. Todos os direitos reservados.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph -->
		<p>Feito camada por camada.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
