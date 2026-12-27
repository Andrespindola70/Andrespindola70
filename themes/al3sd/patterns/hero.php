<?php
/**
 * Title: Destaque principal (hero)
 * Slug: al3sd/hero
 * Categories: al3sd, banner
 * Description: Título, texto, botões, fotografias de peças feitas e a impressora 3D animada.
 *
 * As fotografias ficam no servidor, em wp-content/uploads/al3sd-galeria/; as que faltarem não aparecem.
 *
 * @package al3sd
 */

$al3sd_feitas = array(
	'destaque-porta-chaves' => 'Porta-chaves com o logótipo AL3SD',
	'bola-natal'            => 'Bola de Natal iluminada',
	'coracao-rosa'          => 'Coração com rosa',
	'vaso-pai-natal'        => 'Pote Pai Natal',
);
foreach ( $al3sd_feitas as $al3sd_file => $al3sd_alt ) {
	$al3sd_url = al3sd_photo_url( $al3sd_file );
	if ( $al3sd_url ) {
		$al3sd_feitas[ $al3sd_file ] = array( $al3sd_url, $al3sd_alt );
	} else {
		unset( $al3sd_feitas[ $al3sd_file ] );
	}
}
// Peças verdadeiras em 3D para a impressora (ferramentas/converter_3d.py); sem nenhuma, ficam os desenhos.
$al3sd_uploads = wp_get_upload_dir();
$al3sd_pecas   = array();
foreach ( glob( $al3sd_uploads['basedir'] . '/al3sd-3d/*.json' ) ?: array() as $al3sd_json ) {
	$al3sd_pecas[] = $al3sd_uploads['baseurl'] . '/al3sd-3d/' . rawurlencode( basename( $al3sd_json ) ) . '?v=' . filemtime( $al3sd_json );
}
?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-section al3sd-hero","backgroundColor":"ink","textColor":"white","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull al3sd-section al3sd-hero has-white-color has-ink-background-color has-text-color has-background">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"al3sd-hero__cols"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center al3sd-hero__cols">
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%">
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
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#personalizar">Criar o meu porta-chaves</a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

			<?php if ( $al3sd_feitas ) : ?>
			<!-- wp:html -->
			<div class="al3sd-feitas">
				<span>Peças que já fizemos</span>
				<div class="al3sd-feitas__lista">
					<?php foreach ( $al3sd_feitas as $al3sd_foto ) : ?>
					<img src="<?php echo esc_url( $al3sd_foto[0] ); ?>" alt="<?php echo esc_attr( $al3sd_foto[1] ); ?>" decoding="async">
					<?php endforeach; ?>
				</div>
			</div>
			<!-- /wp:html -->
			<?php endif; ?>
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:html -->
			<div class="al3sd-impressora" data-pecas="<?php echo esc_attr( wp_json_encode( $al3sd_pecas ) ); ?>">
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-printer.svg' ) ); ?>" alt="Ilustração de uma impressora 3D a construir um vaso, camada a camada">
				<canvas role="img" aria-label="Impressora 3D a construir uma peça, camada a camada"></canvas>
				<div class="al3sd-impressora__estado" aria-hidden="true">
					<span class="al3sd-impressora__fase" data-estado="fase">A imprimir</span>
					<span><b data-estado="nome">Vaso torcido</b> <small data-estado="material">PLA azul</small></span>
					<span class="al3sd-impressora__barra"><span data-estado="barra"></span></span>
					<small data-estado="camada">Camada 1 de 44</small>
				</div>
				<span class="al3sd-impressora__dica" aria-hidden="true">Arraste para rodar</span>
			</div>
			<!-- /wp:html -->
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
