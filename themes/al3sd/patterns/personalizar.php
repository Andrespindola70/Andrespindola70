<?php
/**
 * Title: Porta-chaves personalizável em 3D
 * Slug: al3sd/personalizar
 * Categories: al3sd
 *
 * Cores e formatos: para tirar uma cor das que se oferecem, apague a linha.
 *
 * @package al3sd
 */

$al3sd_cores    = array(
	'preto'    => array( 'Preto', '#17181c' ),
	'branco'   => array( 'Branco', '#f2f3f5' ),
	'azul'     => array( 'Azul', '#2f5bff' ),
	'vermelho' => array( 'Vermelho', '#d81f32' ),
	'verde'    => array( 'Verde', '#1e8f55' ),
	'amarelo'  => array( 'Amarelo', '#f5c21b' ),
	'rosa'     => array( 'Rosa', '#ee6aa7' ),
	'cinzento' => array( 'Cinzento', '#8a909c' ),
);
$al3sd_letras   = array( 'branco', 'preto', 'azul', 'vermelho', 'amarelo' );
$al3sd_formatos = array(
	'moeda' => 'Moeda',
	'gota'  => 'Gota',
	'placa' => 'Placa',
);
$al3sd_pedido   = "Olá! Gostaria de um orçamento para um porta-chaves personalizado.\nTexto: Maria\nFormato: Moeda\nCor da peça: Preto\nCor das letras: Branco";
?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-section al3sd-personalizar","backgroundColor":"paper","textColor":"ink","layout":{"type":"constrained"}} -->
<section id="personalizar" class="wp-block-group alignfull al3sd-section al3sd-personalizar has-ink-color has-paper-background-color has-text-color has-background">
	<!-- wp:group {"align":"wide","className":"al3sd-section__head","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide al3sd-section__head">
		<!-- wp:paragraph {"className":"al3sd-eyebrow"} -->
		<p class="al3sd-eyebrow">Personalize</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading">Veja o seu porta-chaves antes de o imprimirmos</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"al3sd-lead"} -->
		<p class="al3sd-lead">Escreva o nome, escolha o formato e as cores. Arraste a peça para a rodar.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:html -->
	<div class="alignwide al3sd-atelier" data-whatsapp="<?php echo esc_attr( AL3SD_WHATSAPP ); ?>">
		<div class="al3sd-atelier__peca">
			<canvas role="img" aria-label="O seu porta-chaves em 3D"></canvas>
		</div>
		<div class="al3sd-atelier__painel">
			<div>
				<label class="al3sd-atelier__rotulo" for="al3sd-texto">Nome ou texto (até 12 letras)</label>
				<input id="al3sd-texto" type="text" maxlength="12" autocomplete="off" value="Maria">
			</div>
			<div role="group" aria-labelledby="al3sd-formato">
				<span class="al3sd-atelier__rotulo" id="al3sd-formato">Formato</span>
				<div class="al3sd-atelier__formatos">
					<?php foreach ( $al3sd_formatos as $al3sd_id => $al3sd_nome ) : ?>
					<button type="button" data-formato="<?php echo esc_attr( $al3sd_id ); ?>" aria-pressed="<?php echo 'moeda' === $al3sd_id ? 'true' : 'false'; ?>"><?php echo esc_html( $al3sd_nome ); ?></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div role="group" aria-labelledby="al3sd-cor">
				<span class="al3sd-atelier__rotulo" id="al3sd-cor">Cor da peça: <span data-nome="cor">Preto</span></span>
				<div class="al3sd-atelier__cores">
					<?php foreach ( $al3sd_cores as $al3sd_id => $al3sd_cor ) : ?>
					<button type="button" data-cor="<?php echo esc_attr( $al3sd_id ); ?>" data-hex="<?php echo esc_attr( $al3sd_cor[1] ); ?>" style="--cor:<?php echo esc_attr( $al3sd_cor[1] ); ?>" aria-label="<?php echo esc_attr( $al3sd_cor[0] ); ?>" aria-pressed="<?php echo 'preto' === $al3sd_id ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div role="group" aria-labelledby="al3sd-letras">
				<span class="al3sd-atelier__rotulo" id="al3sd-letras">Cor das letras: <span data-nome="letras">Branco</span></span>
				<div class="al3sd-atelier__cores">
					<?php
					foreach ( $al3sd_letras as $al3sd_id ) :
						$al3sd_hex = 'branco' === $al3sd_id ? '#ffffff' : $al3sd_cores[ $al3sd_id ][1];
						?>
					<button type="button" data-letras="<?php echo esc_attr( $al3sd_id ); ?>" data-hex="<?php echo esc_attr( $al3sd_hex ); ?>" style="--cor:<?php echo esc_attr( $al3sd_hex ); ?>" aria-label="<?php echo esc_attr( $al3sd_cores[ $al3sd_id ][0] ); ?>" aria-pressed="<?php echo 'branco' === $al3sd_id ? 'true' : 'false'; ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
			<div class="al3sd-atelier__pedido">
				<a class="al3sd-atelier__pedir" href="<?php echo esc_url( al3sd_whatsapp_url( $al3sd_pedido ) ); ?>" target="_blank" rel="noreferrer noopener">Pedir este porta-chaves no WhatsApp</a>
				<small>Respondemos com o preço e o prazo, sem compromisso. As cores no ecrã são aproximadas.</small>
			</div>
		</div>
	</div>
	<!-- /wp:html -->
</section>
<!-- /wp:group -->
