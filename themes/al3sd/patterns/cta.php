<?php
/**
 * Title: Chamada para orçamento
 * Slug: al3sd/cta
 * Categories: al3sd, call-to-action
 * Description: Faixa azul com botões de WhatsApp e e-mail.
 *
 * @package al3sd
 */

?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-cta","backgroundColor":"accent","textColor":"white","layout":{"type":"constrained"}} -->
<section id="orcamento" class="wp-block-group alignfull al3sd-cta has-white-color has-accent-background-color has-text-color has-background">
	<!-- wp:heading {"textAlign":"center"} -->
	<h2 class="wp-block-heading has-text-align-center">Tem uma ideia? Vamos tirar do papel.</h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center">Envie-nos uma mensagem com o que precisa — uma foto ou um desenho já ajudam. Respondemos com orçamento e prazo.</p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"al3sd-btn-dark"} -->
		<div class="wp-block-button al3sd-btn-dark"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( al3sd_whatsapp_url() ); ?>" target="_blank" rel="noreferrer noopener">Pedir orçamento no WhatsApp</a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( al3sd_mailto_url() ); ?>">Enviar e-mail</a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</section>
<!-- /wp:group -->
