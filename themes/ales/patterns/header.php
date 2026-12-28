<?php
/**
 * Title: Cabeçalho ALES
 * Slug: ales/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package ales
 */

?>
<!-- wp:group {"align":"full","className":"ales-header","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull ales-header has-white-color has-black-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"custom","className":"ales-logo"} -->
		<figure class="wp-block-image size-full ales-logo"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/logo-ales.png' ) ); ?>" alt="ALES Personal Service — página inicial"/></a></figure>
		<!-- /wp:image -->

		<!-- wp:group {"className":"ales-header__right","layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group ales-header__right">
			<!-- wp:navigation {"overlayBackgroundColor":"black","overlayTextColor":"white","className":"ales-nav","layout":{"type":"flex","justifyContent":"right"}} -->
			<!-- wp:navigation-link {"label":"Início","url":"<?php echo esc_url( home_url( '/transfer/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Trajetos","url":"<?php echo esc_url( home_url( '/transfer/#trajetos' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Serviços","url":"<?php echo esc_url( home_url( '/servicos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Sobre nós","url":"<?php echo esc_url( home_url( '/sobre-nos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Contato","url":"<?php echo esc_url( home_url( '/contatos/' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->

			<!-- wp:buttons {"className":"ales-header__cta"} -->
			<div class="wp-block-buttons ales-header__cta">
				<!-- wp:button {"className":"ales-btn-light"} -->
				<div class="wp-block-button ales-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Reservar</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
