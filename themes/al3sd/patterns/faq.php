<?php
/**
 * Title: Perguntas frequentes
 * Slug: al3sd/faq
 * Categories: al3sd
 * Description: Perguntas e respostas que abrem e fecham.
 *
 * @package al3sd
 */

$al3sd_faq = array(
	'Preciso de ter o modelo 3D pronto?'   => 'Não. Se tiver o modelo (STL, OBJ ou 3MF), ótimo. Se não tiver, fazemos a modelação a partir de uma fotografia, de um desenho ou das medidas da peça.',
	'Quanto custa uma impressão 3D?'       => 'Depende do tamanho, do material, do tempo de impressão e do acabamento. Envie a sua ideia e respondemos com o valor exato, sem compromisso.',
	'Qual é o prazo?'                      => 'Peças pequenas costumam ficar prontas em poucos dias. O prazo exato segue com o orçamento.',
	'É possível imprimir peças grandes?'   => 'Sim. Peças maiores do que a área da impressora são divididas em partes, impressas e montadas com encaixes ou colagem.',
	'Fazem envios?'                        => 'Sim. Enviamos pelos CTT para todo o país, bem embalado, e também é possível combinar a entrega em mão.',
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-section","backgroundColor":"white","layout":{"type":"constrained"}} -->
<section id="duvidas" class="wp-block-group alignfull al3sd-section has-white-background-color has-background">
	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<!-- wp:column {"width":"38%"} -->
		<div class="wp-block-column" style="flex-basis:38%">
			<!-- wp:paragraph {"className":"al3sd-eyebrow"} -->
			<p class="al3sd-eyebrow">Dúvidas</p>
			<!-- /wp:paragraph -->

			<!-- wp:heading -->
			<h2 class="wp-block-heading">Perguntas frequentes</h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"className":"al3sd-lead"} -->
			<p class="al3sd-lead">Não encontrou a resposta? Fale connosco pelo WhatsApp.</p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"width":"62%","className":"al3sd-faq"} -->
		<div class="wp-block-column al3sd-faq" style="flex-basis:62%">
			<?php foreach ( $al3sd_faq as $al3sd_q => $al3sd_a ) : ?>
			<!-- wp:details -->
			<details class="wp-block-details"><summary><?php echo esc_html( $al3sd_q ); ?></summary>
				<!-- wp:paragraph -->
				<p><?php echo esc_html( $al3sd_a ); ?></p>
				<!-- /wp:paragraph -->
			</details>
			<!-- /wp:details -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:column -->
	</div>
	<!-- /wp:columns -->
</section>
<!-- /wp:group -->
