<?php
/**
 * Title: Trabalhos (galeria)
 * Slug: al3sd/gallery
 * Categories: al3sd, gallery
 * Description: Modelos que a AL3SD já faz, em dois grupos, com fotografias reais.
 *
 * As fotografias ficam no servidor, em wp-content/uploads/al3sd-galeria/ (não vão no tema).
 * Cada foto é um ficheiro .webp ou .jpg com o nome indicado abaixo. Para trocar uma foto,
 * envie outra com o mesmo nome. Uma foto que não exista não aparece; sem nenhuma, a secção
 * mostra as ilustrações do tema.
 *
 * @package al3sd
 */

$al3sd_groups = array(
	array(
		'title' => 'Decoração e datas especiais',
		'text'  => 'Natal, aniversários, casamentos e outras ocasiões: peças únicas, prontas a oferecer.',
		'items' => array(
			'luminaria-arvore'  => array( 'Árvore de Natal com luz LED', 'Decoração em forma de árvore de Natal, iluminada, com uma aldeia recortada' ),
			'coroa-natal'       => array( 'Coroa de Natal em relevo', 'Coroa de Natal com casinha e bonecos de gengibre, laço vermelho e bengalas de doce' ),
			'bola-natal'        => array( 'Bola de Natal iluminada', 'Bola iluminada com renas e o trenó do Pai Natal em silhueta' ),
			'anjo'              => array( 'Anjo em efeito tricô', 'Anjo decorativo dourado com textura de tricô, sobre uma base de madeira' ),
			'porta-velas'       => array( 'Porta-velas de Natal', 'Três porta-velas iluminados com o trenó do Pai Natal recortado' ),
			'vaso-pai-natal'    => array( 'Pote Pai Natal para petiscos', 'Pote em forma de calças do Pai Natal, com cinto dourado e botas pretas, cheio de enfeites' ),
			'porta-guardanapos' => array( 'Porta-guardanapos Pai Natal', 'Porta-guardanapos com a cara sorridente do Pai Natal, em vermelho e branco' ),
			'aneis-guardanapo'  => array( 'Anéis de guardanapo de Natal', 'Seis guardanapos com anéis vermelhos de motivos de Natal' ),
			'tigelas-arvore'    => array( 'Tigelas árvore de Natal', 'Três tigelas vermelhas em forma de árvore de Natal, com aperitivos' ),
			'coracao-rosa'      => array( 'Coração com rosa', 'Coração decorativo branco, entrelaçado, com uma rosa vermelha ao centro' ),
			'cruz-pai-nosso'    => array( 'Cruz com a oração Pai Nosso', 'Cruz preta formada pelas palavras da oração Pai Nosso, sobre uma base' ),
		),
	),
	array(
		'title' => 'Brindes e peças para empresas',
		'text'  => 'Moedas para carrinho, porta-chaves e acessórios com o logótipo da sua marca, em pequenas ou grandes quantidades.',
		'items' => array(
			'moedas-amarelas'    => array( 'Moedas para carrinho com logótipo', 'Moedas para carrinho de compras em amarelo e cinzento com o logótipo AL3SD' ),
			'porta-chaves-iman'  => array( 'Porta-chaves com moeda magnética', 'Porta-chaves redondo com moeda magnética removível e o logótipo AL3SD' ),
			'porta-chaves-gota'  => array( 'Porta-chaves com moeda encaixável', 'Porta-chaves em forma de gota com a moeda encaixada e desencaixada' ),
			'porta-chaves-lote'  => array( 'Porta-chaves em série com a sua marca', 'Dezenas de porta-chaves pretos com o logótipo AL3SD, prontos a entregar' ),
			'moeda-frente-verso' => array( 'Moeda personalizada frente e verso', 'Moeda para carrinho com um carrinho de compras na frente e o logótipo no verso' ),
			'moedas-pretas'      => array( 'Moedas pretas com logótipo', 'Moedas para carrinho pretas com o logótipo AL3SD em branco' ),
			'suporte-moeda'      => array( 'Suporte de moeda para porta-chaves', 'Suporte preto em forma de ferradura com a moeda para carrinho ao lado' ),
			'suporte-tablet'     => array( 'Suporte para tablet e portátil', 'Suporte vermelho com três ranhuras para tablet e computador portátil, em cima de uma mesa' ),
		),
	),
);

// Só os grupos com fotografias no servidor.
$al3sd_ready = array();
foreach ( $al3sd_groups as $al3sd_group ) {
	$al3sd_photos = array();
	foreach ( $al3sd_group['items'] as $al3sd_file => $al3sd_item ) {
		$al3sd_url = al3sd_photo_url( $al3sd_file );
		if ( '' !== $al3sd_url ) {
			$al3sd_photos[] = array( $al3sd_url, $al3sd_item[0], $al3sd_item[1] );
		}
	}
	if ( $al3sd_photos ) {
		$al3sd_group['photos'] = $al3sd_photos;
		$al3sd_ready[]         = $al3sd_group;
	}
}

// Sem fotografias (por exemplo, numa instalação nova): ilustrações do tema.
$al3sd_drawings = array(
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

		<?php if ( $al3sd_ready ) : ?>
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Modelos que fazemos</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"al3sd-lead"} -->
		<p class="al3sd-lead">Alguns dos modelos que fazemos. Qualquer um pode ser feito à sua medida: noutra cor, noutro tamanho ou com o seu nome ou logótipo.</p>
		<!-- /wp:paragraph -->
		<?php else : ?>
		<!-- wp:heading -->
		<h2 class="wp-block-heading">Algumas ideias do que é possível fazer</h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"al3sd-lead"} -->
		<p class="al3sd-lead">Peças funcionais, decorativas e personalizadas, em diferentes materiais e cores.</p>
		<!-- /wp:paragraph -->
		<?php endif; ?>
	</div>
	<!-- /wp:group -->

	<?php if ( $al3sd_ready ) : ?>
		<?php foreach ( $al3sd_ready as $al3sd_group ) : ?>
	<!-- wp:group {"align":"wide","className":"al3sd-gallery-group","layout":{"type":"default"}} -->
	<div class="wp-block-group alignwide al3sd-gallery-group">
		<!-- wp:heading {"level":3,"className":"al3sd-gallery-group__title"} -->
		<h3 class="wp-block-heading al3sd-gallery-group__title"><?php echo esc_html( $al3sd_group['title'] ); ?></h3>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"className":"al3sd-gallery-group__text"} -->
		<p class="al3sd-gallery-group__text"><?php echo esc_html( $al3sd_group['text'] ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:group {"className":"al3sd-gallery al3sd-gallery--photos","layout":{"type":"grid","minimumColumnWidth":"12rem"}} -->
		<div class="wp-block-group al3sd-gallery al3sd-gallery--photos">
			<?php foreach ( $al3sd_group['photos'] as $al3sd_photo ) : ?>
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image size-full"><img src="<?php echo esc_url( $al3sd_photo[0] ); ?>" alt="<?php echo esc_attr( $al3sd_photo[2] ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $al3sd_photo[1] ); ?></figcaption></figure>
			<!-- /wp:image -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:group -->
		<?php endforeach; ?>

	<!-- wp:group {"align":"wide","className":"al3sd-gallery-cta","layout":{"type":"flex","flexWrap":"wrap","verticalAlignment":"center"}} -->
	<div class="wp-block-group alignwide al3sd-gallery-cta">
		<!-- wp:paragraph -->
		<p>Gostou de algum modelo ou tem outra ideia? Mostre-nos uma foto e fazemos à sua medida.</p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons -->
		<div class="wp-block-buttons">
			<!-- wp:button -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( al3sd_whatsapp_url( 'Olá! Vi os modelos no site da AL3SD e gostaria de um orçamento.' ) ); ?>" target="_blank" rel="noreferrer noopener">Pedir orçamento no WhatsApp</a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->
	</div>
	<!-- /wp:group -->
	<?php else : ?>
	<!-- wp:group {"align":"wide","className":"al3sd-gallery","layout":{"type":"grid","minimumColumnWidth":"19rem"}} -->
	<div class="wp-block-group alignwide al3sd-gallery">
		<?php foreach ( $al3sd_drawings as $al3sd_file => $al3sd_label ) : ?>
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
		<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/gallery/' . $al3sd_file . '.svg' ) ); ?>" alt="<?php echo esc_attr( $al3sd_label . ' — impressão 3D' ); ?>"/><figcaption class="wp-element-caption"><?php echo esc_html( $al3sd_label ); ?></figcaption></figure>
		<!-- /wp:image -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:group -->
	<?php endif; ?>
</section>
<!-- /wp:group -->
