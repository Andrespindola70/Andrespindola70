<?php
/**
 * Title: Cabeçalho AL3SD
 * Slug: al3sd/header
 * Categories: header
 * Block Types: core/template-part/header
 * Inserter: no
 *
 * @package al3sd
 */

?>
<!-- wp:group {"align":"full","className":"al3sd-header","backgroundColor":"ink","textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull al3sd-header has-white-color has-ink-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"space-between"}} -->
	<div class="wp-block-group alignwide">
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

		<!-- wp:group {"className":"al3sd-header__right","layout":{"type":"flex","flexWrap":"nowrap"}} -->
		<div class="wp-block-group al3sd-header__right">
			<!-- wp:navigation {"overlayBackgroundColor":"ink","overlayTextColor":"white","className":"al3sd-nav","layout":{"type":"flex","justifyContent":"right"}} -->
			<!-- wp:navigation-link {"label":"Serviços","url":"<?php echo esc_url( home_url( '/#servicos' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Personalizar","url":"<?php echo esc_url( home_url( '/#personalizar' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Como funciona","url":"<?php echo esc_url( home_url( '/#como-funciona' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Materiais","url":"<?php echo esc_url( home_url( '/#materiais' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Trabalhos","url":"<?php echo esc_url( home_url( '/#trabalhos' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- wp:navigation-link {"label":"Dúvidas","url":"<?php echo esc_url( home_url( '/#duvidas' ) ); ?>","kind":"custom","isTopLevelLink":true} /-->
			<!-- /wp:navigation -->

			<!-- wp:buttons {"className":"al3sd-header__cta"} -->
			<div class="wp-block-buttons al3sd-header__cta">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( al3sd_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Orçamento</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
