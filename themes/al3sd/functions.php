<?php
/**
 * AL3SD — funções do tema.
 *
 * Os contatos usados no site inteiro ficam aqui, num lugar só.
 * Para trocar o WhatsApp ou o e-mail, altere as constantes abaixo.
 *
 * @package al3sd
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Número do WhatsApp só com dígitos, com o código do país (ex.: 351...). */
if ( ! defined( 'AL3SD_WHATSAPP' ) ) {
	define( 'AL3SD_WHATSAPP', '351924786464' );
}

/** Número do WhatsApp como aparece no site. */
if ( ! defined( 'AL3SD_PHONE_DISPLAY' ) ) {
	define( 'AL3SD_PHONE_DISPLAY', '+351 924 786 464' );
}

/** E-mail de contato. */
if ( ! defined( 'AL3SD_EMAIL' ) ) {
	define( 'AL3SD_EMAIL', 'geral@espindola.biz' );
}

/**
 * Link do WhatsApp com mensagem pronta.
 *
 * @param string $message Mensagem inicial.
 * @return string
 */
function al3sd_whatsapp_url( $message = '' ) {
	if ( '' === $message ) {
		$message = 'Olá! Gostaria de um orçamento de impressão 3D.';
	}
	return 'https://wa.me/' . AL3SD_WHATSAPP . '?text=' . rawurlencode( $message );
}

/**
 * Link de e-mail com assunto pronto.
 *
 * @return string
 */
function al3sd_mailto_url() {
	return 'mailto:' . AL3SD_EMAIL . '?subject=' . rawurlencode( 'Orçamento de impressão 3D' );
}

/**
 * Texto curto usado como descrição do site no Google e nas prévias do WhatsApp.
 *
 * @return string
 */
function al3sd_meta_description() {
	return apply_filters(
		'al3sd_meta_description',
		'Impressão 3D por medida em Portugal: protótipos, peças de substituição, miniaturas, personalizados e modelação 3D. Peça um orçamento sem compromisso pelo WhatsApp.'
	);
}

/**
 * Endereço de uma fotografia da pasta wp-content/uploads/al3sd-galeria/.
 *
 * As fotografias dos trabalhos ficam no servidor, não dentro do tema. Se o ficheiro não
 * existir devolve '' e quem chama não mostra a imagem: o site nunca fica com fotos partidas.
 *
 * @param string $file Nome da foto (ex.: moedas-amarelas).
 * @return string
 */
function al3sd_photo_url( $file ) {
	$path = al3sd_photo_path( $file );
	if ( '' === $path ) {
		return '';
	}
	$up = wp_get_upload_dir();
	return trailingslashit( $up['baseurl'] ) . 'al3sd-galeria/' . rawurlencode( basename( $path ) ) . '?v=' . filemtime( $path );
}

/**
 * Caminho no disco de uma fotografia da galeria ('' se não existir).
 *
 * @param string $file Nome da foto, com ou sem extensão. Sem ficheiro com o nome exato,
 *                     procura o mesmo nome em .webp e depois em .jpg.
 * @return string
 */
function al3sd_photo_path( $file ) {
	$up   = wp_get_upload_dir();
	$dir  = trailingslashit( $up['basedir'] ) . 'al3sd-galeria/';
	$file = basename( $file );
	$name = pathinfo( $file, PATHINFO_FILENAME );
	foreach ( array( $file, $name . '.webp', $name . '.jpg' ) as $candidate ) {
		if ( preg_match( '/\.(webp|jpg)$/', $candidate ) && is_file( $dir . $candidate ) ) {
			return $dir . $candidate;
		}
	}
	return '';
}

/**
 * Fotografias da galeria: largura e altura reais e carregamento só quando aparecem no ecrã.
 * O bloco de imagem fica igual no editor.
 */
add_filter(
	'render_block_core/image',
	function ( $html ) {
		if ( false === strpos( $html, '/al3sd-galeria/' ) || ! class_exists( 'WP_HTML_Tag_Processor' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( ! $tags->next_tag( 'img' ) ) {
			return $html;
		}
		$src  = (string) $tags->get_attribute( 'src' );
		$path = al3sd_photo_path( (string) wp_parse_url( $src, PHP_URL_PATH ) );
		$size = $path ? wp_getimagesize( $path ) : false;
		if ( $size && null === $tags->get_attribute( 'width' ) ) {
			$tags->set_attribute( 'width', (string) $size[0] );
			$tags->set_attribute( 'height', (string) $size[1] );
		}
		$tags->set_attribute( 'loading', 'lazy' );
		$tags->set_attribute( 'decoding', 'async' );
		return $tags->get_updated_html();
	}
);

add_action(
	'after_setup_theme',
	function () {
		add_editor_style( 'style.css' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$versao = wp_get_theme()->get( 'Version' );
		wp_enqueue_style( 'al3sd-style', get_stylesheet_uri(), array(), $versao );
		if ( is_front_page() ) {
			$adiar = array( 'in_footer' => true, 'strategy' => 'defer' );
			wp_enqueue_script( 'al3sd-three', get_theme_file_uri( 'assets/js/three.min.js' ), array(), '147', $adiar );
			wp_enqueue_script( 'al3sd-cenas3d', get_theme_file_uri( 'assets/js/cenas3d.js' ), array( 'al3sd-three' ), $versao, $adiar );
			wp_enqueue_script( 'al3sd-inicio', get_theme_file_uri( 'assets/js/inicio.js' ), array( 'al3sd-cenas3d' ), $versao, $adiar );
		}
	}
);

add_action(
	'init',
	function () {
		register_block_pattern_category( 'al3sd', array( 'label' => 'AL3SD' ) );

		// Ano do copyright sempre atualizado (o rodapé usa esta fonte de dados).
		if ( function_exists( 'register_block_bindings_source' ) ) {
			register_block_bindings_source(
				'al3sd/copyright',
				array(
					'label'              => 'Copyright com o ano atual',
					'get_value_callback' => function () {
						return sprintf( '© %s %s. Todos os direitos reservados.', wp_date( 'Y' ), get_bloginfo( 'name' ) );
					},
				)
			);
		}
	}
);

/**
 * Ícone do site, descrição e prévia para redes sociais/WhatsApp.
 * Fica de fora se um plugin de SEO (Yoast, Rank Math, SEOPress, AIOSEO) estiver ativo.
 */
add_action(
	'wp_head',
	function () {
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/images/favicon.svg' ) ) );
		}

		$seo_plugin = defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'AIOSEO_VERSION' );
		if ( $seo_plugin || ! is_front_page() ) {
			return;
		}

		$description = al3sd_meta_description();
		$title       = get_bloginfo( 'name' );
		$tagline     = get_bloginfo( 'description' );
		if ( '' !== trim( $tagline ) ) {
			$title .= ' — ' . $tagline;
		}
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:type" content="website">' . "\n" );
		printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $description ) );
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( home_url( '/' ) ) );
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/images/og-image.png' ) ) );
		printf( '<meta name="twitter:card" content="summary_large_image">' . "\n" );
	},
	1
);

/**
 * Botão flutuante do WhatsApp em todas as páginas.
 * Para remover: add_filter( 'al3sd_show_whatsapp_button', '__return_false' );
 */
add_action(
	'wp_footer',
	function () {
		if ( ! apply_filters( 'al3sd_show_whatsapp_button', true ) ) {
			return;
		}
		printf(
			'<a class="al3sd-wa-float" href="%s" target="_blank" rel="noreferrer noopener" aria-label="%s"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="%s"/></svg></a>' . "\n",
			esc_url( al3sd_whatsapp_url() ),
			esc_attr__( 'Pedir orçamento pelo WhatsApp', 'al3sd' ),
			'M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z'
		);
	}
);
