<?php
/**
 * Title: Trabalhos (galeria)
 * Slug: al3sd/gallery
 * Categories: al3sd, gallery
 * Description: Grelha de imagens com exemplos de peças. Troque pelas fotografias dos seus trabalhos.
 *
 * @package al3sd
 */

$al3sd_items = array(
	'engrenagem'     => 'Engrenagem de substituição',
	'vaso'           => 'Vaso decorativo',
	'suporte'        => 'Suporte técnico',
	'cavalo-xadrez'  => 'Peça de xadrez',
	'placa'          => 'Placa personalizada',
	'suporte-tablet' => 'Suporte para tablet',
);
?>
<!-- wp:group {"tagName":"section","align":"full","className":"al3sd-section","backgroundColor":"paper","layout":{"type":"constrained"}} -->
<section id="trabalhos" class="wp-block-group alignfull al3sd-section has-paper-background-color has-background">
	<!-- wp:group {"align":"wide","className":"al3sd-section__head","layout":{"type":"constrained","contentSize":"760px","justifyContent":"left"}} -->
	<div class="wp-block-group alignwide al3sd-section__head">
		<!-- wp:paragraph {"className":"al3sd-eyebrow"} -->
		<p class="al3sd-eyebrow">Trabalhos</p>
		<!-- /wp:paragraph -->

		<!-- wp:heading -->
		<h2 class="wp-block-heading">Algumas ideias do que é possível fazer</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"al3sd-lead"} -->
		<p class="al3sd-lead">Peças funcionais, decorativas e personalizadas, em diferentes materiais e cores.</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:group -->

	<!-- wp:group {"align":"wide","className":"al3sd-gallery","layout":{"type":"grid","minimumColumnWidth":"19rem"}} -->
	<div class="wp-block-group alignwide al3sd-gallery">
		<?php foreach ( $al3sd_items as $al3sd_file => $al3sd_label ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/gallery/' . $al3sd_file . '.svg' ) ); ?>" alt="<?php echo esc_attr( $al3sd_label . ' — impressão 3D' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $al3sd_label ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
</section>
<!-- /wp:group -->
