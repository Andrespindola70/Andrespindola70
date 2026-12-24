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
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:group {"className":"al3sd-brand","style":{"spacing":{"blockGap":"0.6rem"}},"layout":{"type":"flex","flexWrap":"nowrap"}} -->
			<div class="wp-block-group al3sd-brand">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"al3sd-brand__mark"} -->
				<figure class="wp-block-image size-full al3sd-brand__mark"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/al3sd-marca.svg' ) ); ?>" alt="AL3SD — página inicial"/></a></figure>
				<!-- /wp:image -->

				<!-- wp:paragraph {"className":"al3sd-brand__name"} -->
				<p class="al3sd-brand__name"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">AL3SD</a></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"className":"al3sd-footer__about"} -->
			<p class="al3sd-footer__about">Impressão 3D por medida: protótipos, peças de substituição, miniaturas, personalizados e modelação 3D.</p>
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
			<h2 class="wp-block-heading al3sd-footer__title">Contacto</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"al3sd-footer__list"} -->
			<ul class="wp-block-list al3sd-footer__list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( al3sd_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">WhatsApp: <span class="al3sd-nowrap"><?php echo esc_html( AL3SD_PHONE_DISPLAY ); ?></span></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( al3sd_mailto_url() ); ?>"><?php echo esc_html( AL3SD_EMAIL ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"al3sd-footer__title"} -->
			<h2 class="wp-block-heading al3sd-footer__title">Siga-nos</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"al3sd-footer__list"} -->
			<ul class="wp-block-list al3sd-footer__list">
				<!-- wp:list-item -->
				<li><a href="https://www.instagram.com/al3sd_of/" target="_blank" rel="noreferrer noopener">Instagram</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="https://www.tiktok.com/@a.l.3.s.d" target="_blank" rel="noreferrer noopener">TikTok</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="https://www.facebook.com/share/19taHfMgdL/" target="_blank" rel="noreferrer noopener">Facebook</a></li>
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
		<p>NIF 516592998 · <a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
