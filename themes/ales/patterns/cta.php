<?php
/**
 * Title: Chamada para reservar
 * Slug: ales/cta
 * Categories: ales, call-to-action
 *
 * @package ales
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"ales-cta","layout":{"type":"constrained"}} -->
<section id="reservar" class="wp-block-group alignfull ales-cta">
	<!-- wp:group {"align":"wide","className":"ales-cta__card ales-dark","backgroundColor":"black","textColor":"white","layout":{"type":"constrained"}} -->
	<div class="wp-block-group alignwide ales-cta__card ales-dark has-white-color has-black-background-color has-text-color has-background">
		<!-- wp:heading {"textAlign":"center"} -->
		<h2 class="wp-block-heading has-text-align-center">Pronto para a sua próxima viagem?</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","className":"ales-lead"} -->
		<p class="has-text-align-center ales-lead">Fale conosco pelo WhatsApp e receba um orçamento sem compromisso.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"className":"ales-btn-light"} -->
			<div class="wp-block-button ales-btn-light"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ales_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Reservar pelo WhatsApp</a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline"} -->
			<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( ales_mailto_url() ); ?>">Enviar e-mail</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

		<!-- wp:paragraph {"align":"center","className":"ales-cta__contacts"} -->
		<p class="has-text-align-center ales-cta__contacts">Telefone <a href="<?php echo esc_url( ales_tel_url() ); ?>"><?php echo esc_html( ALES_PHONE_DISPLAY ); ?></a> · E-mail <a href="<?php echo esc_url( ales_mailto_url() ); ?>"><?php echo esc_html( ALES_EMAIL ); ?></a></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
