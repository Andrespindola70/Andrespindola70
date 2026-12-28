<?php
/**
 * Title: Rodapé ALES
 * Slug: ales/footer
 * Categories: footer
 * Block Types: core/template-part/footer
 * Inserter: no
 *
 * @package ales
 */

?>
<!-- wp:group {"align":"full","className":"ales-footer","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ales-footer has-white-color has-black-background-color has-text-color has-background">
	<!-- wp:columns {"align":"wide","className":"ales-footer__cols"} -->
	<div class="wp-block-columns alignwide ales-footer__cols">
		<!-- wp:column {"width":"34%"} -->
		<div class="wp-block-column" style="flex-basis:34%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"ales-logo ales-logo--footer"} -->
			<figure class="wp-block-image size-full ales-logo ales-logo--footer"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-ales.png' ) ); ?>" alt="ALES Personal Service"/></a></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"className":"ales-footer__tagline"} -->
			<p class="ales-footer__tagline">Facilitando sua vida.</p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"className":"ales-footer__text"} -->
			<p class="ales-footer__text">Transfers nos aeroportos, city tours e motorista particular em Portugal, com conforto e segurança.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"ales-footer__title"} -->
			<h2 class="wp-block-heading ales-footer__title">Navegação</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"ales-footer__list"} -->
			<ul class="wp-block-list ales-footer__list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/transfer/' ) ); ?>">Início</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/servicos/' ) ); ?>">Serviços</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/sobre-nos/' ) ); ?>">Sobre nós</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( home_url( '/contatos/' ) ); ?>">Contato</a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"ales-footer__title"} -->
			<h2 class="wp-block-heading ales-footer__title">Contato</h2>
			<!-- /wp:heading -->

			<!-- wp:list {"className":"ales-footer__list"} -->
			<ul class="wp-block-list ales-footer__list">
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">WhatsApp</a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( ales_tel_url() ); ?>"><?php echo esc_html( ALES_PHONE_DISPLAY ); ?></a></li>
				<!-- /wp:list-item -->
				<!-- wp:list-item -->
				<li><a href="<?php echo esc_url( ales_mailto_url() ); ?>"><?php echo esc_html( ALES_EMAIL ); ?></a></li>
				<!-- /wp:list-item -->
			</ul>
			<!-- /wp:list -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"className":"ales-footer__title"} -->
			<h2 class="wp-block-heading ales-footer__title">Siga a ALES</h2>
			<!-- /wp:heading -->

			<!-- wp:social-links {"className":"ales-social"} -->
			<ul class="wp-block-social-links ales-social"><!-- wp:social-link {"url":"<?php echo esc_url( ALES_INSTAGRAM ); ?>","service":"instagram","label":"Instagram"} /-->

			<!-- wp:social-link {"url":"<?php echo esc_url( ALES_FACEBOOK ); ?>","service":"facebook","label":"Facebook"} /-->

			<!-- wp:social-link {"url":"<?php echo esc_url( 'https://wa.me/' . ALES_WHATSAPP ); ?>","service":"whatsapp","label":"WhatsApp"} /--></ul>
			<!-- /wp:social-links -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->

	<!-- wp:group {"align":"wide","className":"ales-footer__bottom","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide ales-footer__bottom">
		<!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"ales/copyright"}}}} -->
		<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> ALES Personal Service. Todos os direitos reservados.</p>
		<!-- /wp:paragraph -->

		<!-- wp:paragraph {"className":"ales-footer__legal"} -->
		<p class="ales-footer__legal"><a href="<?php echo esc_url( home_url( '/termo-de-uso/' ) ); ?>">Termos de Uso</a> · <a href="<?php echo esc_url( home_url( '/politica-de-privacidade/' ) ); ?>">Política de Privacidade</a> · <a href="https://www.livroreclamacoes.pt/" target="_blank" rel="noreferrer noopener">Livro de Reclamações</a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
